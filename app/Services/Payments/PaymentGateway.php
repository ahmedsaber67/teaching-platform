<?php

namespace App\Services\Payments;

use App\Models\Payment;

interface PaymentGateway
{
    /**
     * Machine name stored on the payment row (paymob, fawry, ...).
     */
    public function name(): string;

    /**
     * True when every credential the gateway needs is present in config.
     */
    public function isConfigured(): bool;

    /**
     * Create the remote checkout and return the URL the browser should be sent to.
     *
     * @throws \App\Exceptions\PaymentGatewayException
     */
    public function createCheckout(Payment $payment): string;

    /**
     * Verify the gateway's callback signature.
     *
     * @param  array<string, mixed>  $payload
     */
    public function verifyCallback(array $payload): bool;

    /**
     * Did the verified callback say the payment succeeded?
     *
     * @param  array<string, mixed>  $payload
     */
    public function callbackIsSuccessful(array $payload): bool;

    /**
     * The merchant reference we sent, echoed back by the gateway.
     *
     * @param  array<string, mixed>  $payload
     */
    public function callbackReference(array $payload): ?string;
}
