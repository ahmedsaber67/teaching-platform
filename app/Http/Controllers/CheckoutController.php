<?php

namespace App\Http\Controllers;

use App\Exceptions\PaymentGatewayException;
use App\Models\Coupon;
use App\Models\Payment;
use App\Models\Plan;
use App\Models\Subscription;
use App\Services\Payments\PaymentGateway;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    public function show(Request $request, Plan $plan): View
    {
        abort_unless($plan->is_active, 404);

        $coupon = Coupon::findUsable($request->query('coupon'));
        $amount = $plan->price_cents - ($coupon?->discountFor($plan->price_cents) ?? 0);

        return view('checkout.show', [
            'plan' => $plan->load('course'),
            'coupon' => $coupon,
            'amountCents' => $amount,
            'gateway' => app(PaymentGateway::class),
        ]);
    }

    public function store(Request $request, Plan $plan, PaymentGateway $gateway): RedirectResponse
    {
        abort_unless($plan->is_active, 404);

        $request->validate([
            'coupon' => ['nullable', 'string', 'max:40'],
        ]);

        $coupon = Coupon::findUsable($request->input('coupon'));

        if ($request->filled('coupon') && ! $coupon) {
            return back()->withErrors(['coupon' => 'الكوبون مش صالح أو خلص.']);
        }

        $amount = $plan->price_cents - ($coupon?->discountFor($plan->price_cents) ?? 0);

        [$payment, $subscription] = DB::transaction(function () use ($request, $plan, $coupon, $amount, $gateway) {
            $subscription = Subscription::create([
                'user_id' => $request->user()->id,
                'course_id' => $plan->course_id,
                'plan_id' => $plan->id,
                'status' => Subscription::STATUS_PENDING,
                'starts_at' => now(),
            ]);

            $payment = Payment::create([
                'user_id' => $request->user()->id,
                'subscription_id' => $subscription->id,
                'plan_id' => $plan->id,
                'coupon_id' => $coupon?->id,
                'gateway' => $gateway->name(),
                'amount_cents' => $amount,
                'currency' => $plan->currency,
                'status' => Payment::STATUS_PENDING,
            ]);

            return [$payment, $subscription];
        });

        try {
            $url = $gateway->createCheckout($payment);
        } catch (PaymentGatewayException $e) {
            return redirect()
                ->route('checkout.show', $plan)
                ->with('payment_error', $e->getMessage());
        }

        return redirect()->away($url);
    }
}
