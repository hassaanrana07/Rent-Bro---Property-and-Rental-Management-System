<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Super Admin Credentials
    |--------------------------------------------------------------------------
    |
    | These credentials are used by the AdminSeeder to ensure a single
    | Super Admin exists in the system.
    |
    */
    'email' => env('ADMIN_EMAIL', 'admin@rentbro.com'),
    'password' => env('ADMIN_PASSWORD', 'password'),
    'default_seeder_password' => env('SEEDER_DEFAULT_PASSWORD', 'password'),
];
