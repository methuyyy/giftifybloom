<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Midtrans Configuration
    |--------------------------------------------------------------------------
    | Isi MIDTRANS_SERVER_KEY dan MIDTRANS_CLIENT_KEY di file .env Anda.
    | Dapatkan key dari: https://dashboard.midtrans.com/settings/config_info
    |
    | Sandbox : MIDTRANS_IS_PRODUCTION=false
    | Production : MIDTRANS_IS_PRODUCTION=true
    */

    'server_key'    => env('MIDTRANS_SERVER_KEY', ''),
    'client_key'    => env('MIDTRANS_CLIENT_KEY', ''),
    'is_production' => env('MIDTRANS_IS_PRODUCTION', false),
    'is_sanitized'  => env('MIDTRANS_IS_SANITIZED', true),
    'is_3ds'        => env('MIDTRANS_IS_3DS', true),

    /*
    | URL Midtrans Snap JS
    */
    'snap_url' => env('MIDTRANS_IS_PRODUCTION', false) == true
        ? 'https://app.midtrans.com/snap/snap.js'
        : 'https://app.sandbox.midtrans.com/snap/snap.js',
];
