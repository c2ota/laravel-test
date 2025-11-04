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

        's3_client' => [
                "region" => env('AWS_DEFAULT_REGION'),
                "version" => env('AWS_VERSION'),
                "credentials" => [
                        "key" => env('AWS_ACCESS_KEY_ID'),
                        "secret" => env('AWS_SECRET_ACCESS_KEY')
                ]
        ],
        'stepmail_bucket' => env('AWS_BUCKET'),
        'exsit_stepmail_bucket' => env('AWS_EXIST_BUCKET'),
        'member_info_bucket' => env('MEMBER_INFO_BUCKET'),
        'ezine_bucket' => env('AWS_EZINE_BUCKET'),

];
