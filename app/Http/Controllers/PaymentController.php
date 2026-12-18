<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Services\Payments\PaymentGateway;
use App\Services\Subscriptions\SubscriptionActivator;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class PaymentController extends Controller
{
    /**
     * Server-to-server callback from the gateway. This is the only place a
     * browser-independent payment confirmation can come from, and access is
     * only granted after the signature checks out.
     */
    public function callback(Request $request, PaymentGateway $gateway, SubscriptionActivator $activator): JsonResponse
    {
        $payload = $request->all();

        if (! $gateway->verifyCallback($payload)) {
            Log::warning('Payment callback rejected: bad signature.', ['gateway' => $gateway->name()]);

            return response()->json(['message' => 'invalid signature'], 401);
        }

        $reference = $gateway->callbackReference($payload);
        $payment = $reference
            ? Payment::where('reference', $reference)->where('gateway', $gateway->name())->first()
            : null;

        if (! $payment) {
            Log::warning('Payment callback for unknown reference.', ['reference' => $reference]);

            return response()->json(['message' => 'unknown payment'], 404);
        }

        if ($gateway->callbackIsSuccessful($payload)) {
            $activator->activate($payment);
        } else {
            $activator->fail($payment);
        }

        return response()->json(['message' => 'ok']);
    }

    /**
     * Where the browser lands after the gateway. It never grants access: it
     * only tells the student the confirmation is on its way.
     */
    public function return(Request $request): RedirectResponse
    {
        return redirect()
            ->route('dashboard')
            ->with('status', 'استلمنا رجوعك من بوابة الدفع. التفعيل بيتم بعد تأكيد الدفع من البوابة، ولو اتأخر دقيقة ابعتلنا على واتساب.');
    }
}
