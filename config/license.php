<?php

return [
    'issuer' => rtrim((string) env('LICENSE_ISSUER', env('APP_URL', 'http://localhost:8000')), '/'),
    'key_id' => env('LICENSE_SIGNING_KEY_ID', App\Support\LicenseDefaults::SIGNING_KEY_ID),
    'signing_secret' => env('LICENSE_SIGNING_SECRET', ''),
    'token_ttl' => (int) env('LICENSE_TOKEN_TTL', 8 * 86400),
    'admin_email' => env('LICENSE_ADMIN_EMAIL') ?: App\Support\LicenseDefaults::ADMIN_EMAIL,
    'admin_password' => env('LICENSE_ADMIN_PASSWORD') ?: App\Support\LicenseDefaults::ADMIN_PASSWORD,
];
