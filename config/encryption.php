<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Encryption Configuration
    |--------------------------------------------------------------------------
    |
    | This file contains the configuration for custom encryption service
    | used for encrypting sensitive data like email passwords.
    |
    */

    'algorithm' => env('ENCRYPTION_ALGORITHM', 'AES-256-CBC'),
    'key' => env('ENCRYPTION_KEY'),
    'iv' => env('ENCRYPTION_IV'),

];
