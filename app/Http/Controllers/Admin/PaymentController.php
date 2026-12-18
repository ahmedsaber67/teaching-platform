<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Services\Subscriptions\SubscriptionActivator;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PaymentController extends Controller
{
    public function index(): View
    {
        return view('admin.payments.index', [
            'payments' => Payment::with(['user', 'plan.course'])->latest()->paginate(25),
        ]);
    }

    /**
     * Manual activation: a student paid by InstaPay or wallet transfer and the
     * admin confirms it here. Access is granted through the same activator the
     * gateway callback uses.
     */
    public function markPaid(Payment $payment, SubscriptionActivator $activator): RedirectResponse
    {
        if ($payment->isPaid()) {
            return back()->with('status', 'الدفعة متأكدة بالفعل.');
        }

        if (! $payment->plan) {
            return back()->with('status', 'الدفعة دي مش مربوطة بباقة، فمش هتفتح كورس. اربطها بباقة الأول.');
        }

        $activator->activate($payment);

        return back()->with('status', 'تم تأكيد الدفع وتفعيل الاشتراك.');
    }
}
