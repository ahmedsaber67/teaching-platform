<?php

namespace App\Services\Payments;

use App\Exceptions\PaymentGatewayException;
use App\Models\Payment;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Paymob Accept integration.
 *
 * Flow (three API calls, then a redirect to the iframe):
 *   1. POST /auth/tokens             -> auth token
 *   2. POST /ecommerce/orders        -> order id
 *   3. POST /acceptance/payment_keys -> payment token
 *   4. redirect to /acceptance/iframes/{iframe_id}?payment_token={token}
 *
 * Callbacks are signed with an HMAC-SHA512 over a fixed list of fields; see
 * verifyCallback(). Nothing here runs until the PAYMOB_* values are in .env.
 */
class PaymobGateway implements PaymentGateway
{
    /** Fields concatenated, in this order, to build the callback HMAC. */
    private const HMAC_FIELDS = [
        'amount_cents',
        'created_at',
        'currency',
        'error_occured',
        'has_parent_transaction',
        'id',
        'integration_id',
        'is_3d_secure',
        'is_auth',
        'is_capture',
        'is_refunded',
        'is_standalone_payment',
        'is_voided',
        'order.id',
        'owner',
        'pending',
        'source_data.pan',
        'source_data.sub_type',
        'source_data.type',
        'success',
    ];

    /**
     * @param  array<string, mixed>  $config
     */
    public function __construct(private array $config)
    {
    }

    public function name(): string
    {
        return Payment::GATEWAY_PAYMOB;
    }

    public function isConfigured(): bool
    {
        return filled($this->config['api_key'] ?? null)
            && filled($this->config['integration_id'] ?? null)
            && filled($this->config['iframe_id'] ?? null);
    }

    public function createCheckout(Payment $payment): string
    {
        if (! $this->isConfigured()) {
            throw new PaymentGatewayException(
                'Paymob is not configured yet. Add PAYMOB_API_KEY, PAYMOB_INTEGRATION_ID and PAYMOB_IFRAME_ID to .env.'
            );
        }

        $base = rtrim($this->config['base_url'], '/');

        $auth = $this->post($base.'/auth/tokens', [
            'api_key' => $this->config['api_key'],
        ]);

        $order = $this->post($base.'/ecommerce/orders', [
            'auth_token' => $auth['token'],
            'delivery_needed' => false,
            'amount_cents' => $payment->amount_cents,
            'currency' => $payment->currency,
            'merchant_order_id' => (string) $payment->id,
            'items' => [],
        ]);

        $key = $this->post($base.'/acceptance/payment_keys', [
            'auth_token' => $auth['token'],
            'amount_cents' => $payment->amount_cents,
            'expiration' => 3600,
            'order_id' => $order['id'],
            'currency' => $payment->currency,
            'integration_id' => (int) $this->config['integration_id'],
            'billing_data' => [
                'first_name' => $payment->user->name ?: 'Student',
                'last_name' => 'Student',
                'email' => $payment->user->email,
                'phone_number' => $payment->user->phone ?: '0000000000',
                'country' => 'EG',
                'city' => 'NA',
                'street' => 'NA',
                'building' => 'NA',
                'floor' => 'NA',
                'apartment' => 'NA',
                'state' => 'NA',
                'postal_code' => 'NA',
                'shipping_method' => 'NA',
            ],
        ]);

        $payment->update([
            'reference' => (string) $order['id'],
            'payload' => ['paymob_order_id' => $order['id']],
        ]);

        return sprintf(
            '%s/acceptance/iframes/%s?payment_token=%s',
            $base,
            $this->config['iframe_id'],
            $key['token']
        );
    }

    public function verifyCallback(array $payload): bool
    {
        $secret = $this->config['hmac_secret'] ?? null;

        if (blank($secret)) {
            // No secret configured: refuse rather than accept unsigned callbacks.
            Log::warning('Paymob callback rejected: PAYMOB_HMAC_SECRET is empty.');

            return false;
        }

        $received = $payload['hmac'] ?? data_get($payload, 'obj.hmac');

        if (blank($received)) {
            return false;
        }

        $parts = [];

        foreach (self::HMAC_FIELDS as $field) {
            $value = data_get($payload, $field, data_get($payload, 'obj.'.$field));
            $parts[] = is_bool($value) ? ($value ? 'true' : 'false') : (string) $value;
        }

        return hash_equals(hash_hmac('sha512', implode('', $parts), $secret), (string) $received);
    }

    public function callbackIsSuccessful(array $payload): bool
    {
        $success = data_get($payload, 'success', data_get($payload, 'obj.success'));

        return filter_var($success, FILTER_VALIDATE_BOOLEAN);
    }

    public function callbackReference(array $payload): ?string
    {
        $orderId = data_get($payload, 'order.id', data_get($payload, 'obj.order.id'));

        return $orderId === null ? null : (string) $orderId;
    }

    /**
     * @param  array<string, mixed>  $body
     * @return array<string, mixed>
     */
    private function post(string $url, array $body): array
    {
        $response = Http::acceptJson()->asJson()->post($url, $body);

        if ($response->failed()) {
            throw new PaymentGatewayException(
                'Paymob request failed ('.$response->status().'): '.$response->body()
            );
        }

        return $response->json() ?? [];
    }
}
