<?php

namespace App\Services\Payments;

use App\Exceptions\PaymentGatewayException;
use App\Models\Payment;

/**
 * Fawry integration point.
 *
 * Fawry does not use a hosted iframe the way Paymob does: you call their
 * charge API with a merchant code and a SHA-256 signature over a fixed field
 * order, then send the user to the returned payment URL (or let them pay a
 * Fawry reference at a kiosk). The signature layout differs between the
 * "charge" and "kiosk" products, so it has to be written against the exact
 * product on the approved merchant account rather than guessed here.
 *
 * What is real in this class: the configuration check, the payment row
 * contract and the failure mode. What is missing: the signed request itself.
 */
class FawryGateway implements PaymentGateway
{
    /**
     * @param  array<string, mixed>  $config
     */
    public function __construct(private array $config)
    {
    }

    public function name(): string
    {
        return Payment::GATEWAY_FAWRY;
    }

    public function isConfigured(): bool
    {
        return filled($this->config['merchant_code'] ?? null)
            && filled($this->config['security_key'] ?? null);
    }

    public function createCheckout(Payment $payment): string
    {
        if (! $this->isConfigured()) {
            throw new PaymentGatewayException(
                'Fawry is not configured yet. Add FAWRY_MERCHANT_CODE and FAWRY_SECURITY_KEY to .env.'
            );
        }

        throw new PaymentGatewayException(
            'Fawry checkout is an integration point that is not implemented yet: the signed charge request depends on the product on your Fawry merchant account. Use manual payment until it is wired.'
        );
    }

    public function verifyCallback(array $payload): bool
    {
        // TODO: verify Fawry's SHA-256 signature once the product is known.
        return false;
    }

    public function callbackIsSuccessful(array $payload): bool
    {
        return ($payload['paymentStatus'] ?? null) === 'PAID';
    }

    public function callbackReference(array $payload): ?string
    {
        return isset($payload['merchantRefNumber']) ? (string) $payload['merchantRefNumber'] : null;
    }
}
