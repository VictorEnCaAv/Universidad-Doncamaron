<?php

return [
    'mode'      => env('PAYPAL_MODE', 'sandbox'), 

    'http'      => [
        'timeout'           => 30,
        'retries'           => 1,
        'debug'             => false,
        'log_enabled'       => true,
        'log_level'         => 'FINE', 
        'log_filename'      => storage_path('/logs/paypal.log'), 
    ],


    'accounts' => [
        'sandbox' => [ 
            'client_id'     => env('PAYPAL_SANDBOX_CLIENT_ID', ''), 
            'secret'        => env('PAYPAL_SANDBOX_SECRET', ''), 
            'certificate'   => env('PAYPAL_CERTIFICATE', ''),
            'app_id'        => env('PAYPAL_APP_ID', ''), 
        ],
       
        'live' => [
            'client_id'     => env('PAYPAL_LIVE_CLIENT_ID', ''), 
            'secret'        => env('PAYPAL_LIVE_SECRET', ''), 
            'certificate'   => env('PAYPAL_CERTIFICATE', ''),
            'app_id'        => env('PAYPAL_APP_ID', ''), 
        ],
    ],
    
   
    'services' => [
        'express_checkout' => [
            'driver'   => 'classic', 
            'provider' => \Srmklive\PayPal\Services\ExpressCheckout::class, 
            'account'  => env('PAYPAL_MODE', 'sandbox'), 
            'currency' => env('PAYPAL_CURRENCY', 'MXN'), 
        ],
    ],

    
    'payment_action' => env('PAYPAL_PAYMENT_ACTION', 'Sale'),
    'currency'       => env('PAYPAL_CURRENCY', 'MXN'), 
    'notify_url'     => env('PAYPAL_NOTIFY_URL', ''), 
    'locale'         => env('PAYPAL_LOCALE', 'es_MX'), 
    'validate_ssl'   => env('PAYPAL_VALIDATE_SSL', true), 
];