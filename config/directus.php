<?php

return [
    'url' => env('DIRECTUS_URL', 'http://localhost:8055'),
    'token' => env('DIRECTUS_TOKEN'),
    'cache_ttl' => env('DIRECTUS_CACHE_TTL', 300),
    'error_cache_ttl' => env('DIRECTUS_ERROR_CACHE_TTL', 30),
];
