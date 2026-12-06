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

    'postmark' => [
        'key' => env('POSTMARK_API_KEY'),
    ],

    'resend' => [
        'key' => env('RESEND_API_KEY'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Intranet links
    |--------------------------------------------------------------------------
    |
    | Internal resources of the CEFIRE that are shown on the welcome page.
    | They used to be hard-coded in the Blade template; keeping them here
    | makes them configurable per deployment.
    |
    */

    'intranet' => [
        'reserva_url' => env('INTRANET_RESERVA_URL', 'http://10.227.228.101/reserva.php'),
        'gesform_url' => env('INTRANET_GESFORM_URL', 'http://10.227.228.101/gesform/'),
        'proxmox_url' => env('INTRANET_PROXMOX_URL', 'https://10.227.228.104:8006'),
    ],

];
