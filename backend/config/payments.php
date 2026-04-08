<?php

return [
    'esewa' => [
        'environment' => env('ESEWA_ENV', 'sandbox'),
        'product_code' => env('ESEWA_PRODUCT_CODE', 'EPAYTEST'),
        'secret_key' => env('ESEWA_SECRET_KEY', '8gBm/:&EnhH.1/q'),
        'sandbox_form_url' => 'https://rc-epay.esewa.com.np/api/epay/main/v2/form',
        'production_form_url' => 'https://epay.esewa.com.np/api/epay/main/v2/form',
        'sandbox_status_url' => 'https://rc.esewa.com.np/api/epay/transaction/status/',
        'production_status_url' => 'https://epay.esewa.com.np/api/epay/transaction/status/',
    ],
    'khalti' => [
        'environment' => env('KHALTI_ENV', 'sandbox'),
        'website_url' => env('KHALTI_WEBSITE_URL', env('APP_URL', 'http://localhost')),
        'secret_key' => env('KHALTI_SECRET_KEY', ''),
        'sandbox_base_url' => 'https://dev.khalti.com/api/v2',
        'production_base_url' => 'https://khalti.com/api/v2',
    ],
];
