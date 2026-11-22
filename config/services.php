<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Mailgun, Postmark, AWS and more. This file provides the de facto
    | location for this type of information, allowing packages to have
    | a conventional file to locate the various service credentials.
    |
    */

    'mailgun' => [
        'domain' => env('MAILGUN_DOMAIN'),
        'secret' => env('MAILGUN_SECRET'),
        'endpoint' => env('MAILGUN_ENDPOINT', 'api.mailgun.net'),
    ],

    'postmark' => [
        'token' => env('POSTMARK_TOKEN'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],


    'openweather' => [
        'key' => env('OPENWEATHER_API_KEY'),
    ],

    'groq' => [
        'key' => env('GROQ_API_KEY'),
    ],

    'gemini' => [
        'key' => env('GEMINI_API_KEY'),
    ],

    'google' => [
        'client_id' => env('GOOGLE_CLIENT_ID'),
        'client_secret' => env('GOOGLE_CLIENT_SECRET'),
        'redirect' => env('GOOGLE_REDIRECT_URI', env('APP_URL', 'http://localhost') . '/auth/google/callback'),
    ],

    'vietqr' => [
        'username' => env('VIETQR_USERNAME') ?: 'customer-wandertest-user26723',
        'password' => env('VIETQR_PASSWORD') ?: 'Y3VzdG9tZXItd2FuZGVydGVzdC11c2VyMjY3MjM=',
        'bank_id' => env('VIETQR_BANK_ID') ?: 'MB',
        'account_no' => env('VIETQR_ACCOUNT_NO') ?: '151515112004',
        'account_name' => env('VIETQR_ACCOUNT_NAME') ?: 'CONG TY DU LICH WANDERLUST',
        'allow_test_pay' => env('VIETQR_ALLOW_TEST_PAY', false),
    ],
];
