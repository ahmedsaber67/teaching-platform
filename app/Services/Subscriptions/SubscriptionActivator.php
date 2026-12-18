<?php

namespace App\Services\Subscriptions;

use App\Models\Coupon;
use App\Models\Payment;
use App\Models\Subscription;
use Illuminate\Support\Facades\DB;

/**
 * The one place that turns a paid payment into access.
 *
 * Both the gateway callback and the admin "mark as paid" action go through
 * here, so access always follows a paid payment row and never a browser
 * redirect on its own.
 */
class SubscriptionActivator
{
    public function activate(Payment $payment): Subscription
    {
        return DB::transaction(function () use ($payment) {
            $payment->refresh();

            if ($payment->isPaid()) {
                return $payment->subscription;
            }

            $plan = $payment->plan;

            if (! $plan) {
                throw new \RuntimeException('Payment '.$payment->id.' has no plan, so it cannot grant access.');
            }

            $subscription = $payment->subscription;

            // A payment recorded by hand (transfer confirmed by the admin) may
            // not have a subscription row yet. Create the one it implies.
            if (! $subscription) {
                $subscription = Subscription::create([
                    'user_id' => $payment->user_id,
                    'course_id' => $plan->course_id,
                    'plan_id' => $plan->id,
                    'status' => Subscription::STATUS_PENDING,
                    'starts_at' => now(),
                ]);

                $payment->update(['subscription_id' => $subscription->id]);
            }

            $payment->update([
                'status' => Payment::STATUS_PAID,
                'paid_at' => now(),
            ]);

            $subscription->update([
                'status' => Subscription::STATUS_ACTIVE,
                'starts_at' => $subscription->starts_at ?? now(),
                'ends_at' => $plan->isLifetime()
                    ? null
                    : now()->addDays($plan->duration_days ?? 30),
            ]);

            if ($payment->coupon_id) {
                Coupon::whereKey($payment->coupon_id)->increment('uses');
            }

            return $subscription->fresh('plan');
        });
    }

    public function fail(Payment $payment): void
    {
        DB::transaction(function () use ($payment) {
            if ($payment->isPaid()) {
                return;
            }

            $payment->update(['status' => Payment::STATUS_FAILED]);

            $payment->subscription?->update(['status' => Subscription::STATUS_CANCELLED]);
        });
    }
}
