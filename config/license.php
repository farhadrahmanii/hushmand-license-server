<?php

return [
    'issuer' => rtrim((string) env('LICENSE_ISSUER', env('APP_URL', 'http://localhost:8000')), '/'),
    'key_id' => env('LICENSE_SIGNING_KEY_ID', '2026-08'),
    'signing_secret' => env('LICENSE_SIGNING_SECRET', ''),
    'token_ttl' => (int) env('LICENSE_TOKEN_TTL', 8 * 86400),
];
