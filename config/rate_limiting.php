<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Authentication Rate Limiting (Strict + Exponential Backoff)
    |--------------------------------------------------------------------------
    |
    | Stricter rate limiting applied to sensitive authentication endpoints
    | (login, registration, password recovery). Uses a dual-key mechanism
    | combining per-IP and per-account limits with progressive exponential
    | backoff rather than rigid, permanent lockouts.
    |
    */
    'auth' => [
        // Number of attempts allowed from a single IP before IP backoff triggers
        'ip_max_attempts' => (int) env('RATE_LIMIT_AUTH_IP_MAX_ATTEMPTS', 10),

        // Number of attempts allowed against a single account before account backoff triggers
        'account_max_attempts' => (int) env('RATE_LIMIT_AUTH_ACCOUNT_MAX_ATTEMPTS', 5),

        // Base cooldown delay in seconds upon first threshold breach (e.g. 15s)
        'base_delay_seconds' => (int) env('RATE_LIMIT_AUTH_BASE_DELAY_SECONDS', 15),

        // Maximum cooldown ceiling in seconds (e.g. 900s = 15 minutes)
        'max_delay_seconds' => (int) env('RATE_LIMIT_AUTH_MAX_DELAY_SECONDS', 900),

        // Window in minutes before inactive strike counts decay
        'decay_minutes' => (int) env('RATE_LIMIT_AUTH_DECAY_MINUTES', 30),

        // Exponential multiplier for subsequent failures (delay = base * factor^(strikes - threshold - 1))
        'exponential_factor' => (float) env('RATE_LIMIT_AUTH_EXPONENTIAL_FACTOR', 2.0),
    ],

    /*
    |--------------------------------------------------------------------------
    | Public Endpoints Rate Limiting (Moderate)
    |--------------------------------------------------------------------------
    |
    | Moderate rate limits for unauthenticated visitors browsing properties,
    | static pages, and submitting public inquiry/contact forms.
    |
    */
    'public' => [
        // General page browsing and catalog browsing per minute per IP
        'per_minute' => (int) env('RATE_LIMIT_PUBLIC_PER_MINUTE', 60),

        // Public form submissions (contact, newsletter, property inquiries) per minute per IP
        'forms_per_minute' => (int) env('RATE_LIMIT_PUBLIC_FORMS_PER_MINUTE', 15),
    ],

    /*
    |--------------------------------------------------------------------------
    | Authenticated User & Admin Actions Rate Limiting (Loose)
    |--------------------------------------------------------------------------
    |
    | Generous rate limits for authenticated sessions (admin management,
    | resident portal, financial entries, and report generation).
    |
    */
    'authenticated' => [
        'per_minute' => (int) env('RATE_LIMIT_AUTHENTICATED_PER_MINUTE', 180),
    ],

    /*
    |--------------------------------------------------------------------------
    | API Endpoints Rate Limiting
    |--------------------------------------------------------------------------
    |
    | Rate limiting for stateless REST API clients.
    |
    */
    'api' => [
        'public_per_minute' => (int) env('RATE_LIMIT_API_PUBLIC_PER_MINUTE', 60),
        'authenticated_per_minute' => (int) env('RATE_LIMIT_API_AUTHENTICATED_PER_MINUTE', 180),
    ],

];
