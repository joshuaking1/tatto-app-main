<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Arkesel Configuration
    |--------------------------------------------------------------------------
    |
    | Configuration for Arkesel SMS service
    |
    */

    'api_key' => env('ARKESEL_API_KEY'),
    'sender_id' => env('ARKESEL_SENDER_ID', 'Sjinkand'),
    'base_url' => env('ARKESEL_BASE_URL', 'https://sms.arkesel.com'),
];

