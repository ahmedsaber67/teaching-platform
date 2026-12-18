<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Payment gateways
    |--------------------------------------------------------------------------
    |
    | No credentials are stored in this repository. Fill them in .env once the
    | merchant account is approved. Until then checkout reports a clear
    | "gateway not configured" message instead of pretending to charge.
    |
    */

    'payment' => [
        'default' => env('PAYMENT_GATEWAY', 'paymob'),
        'currency' => env('PAYMENT_CURRENCY', 'EGP'),

        'paymob' => [
            'api_key' => env('PAYMOB_API_KEY'),
            'integration_id' => env('PAYMOB_INTEGRATION_ID'),
            'iframe_id' => env('PAYMOB_IFRAME_ID'),
            'hmac_secret' => env('PAYMOB_HMAC_SECRET'),
            'base_url' => env('PAYMOB_BASE_URL', 'https://accept.paymob.com/api'),
        ],

        'fawry' => [
            'merchant_code' => env('FAWRY_MERCHANT_CODE'),
            'security_key' => env('FAWRY_SECURITY_KEY'),
            'base_url' => env('FAWRY_BASE_URL', 'https://atfawry.fawrystaging.com'),
        ],
    ],

];
