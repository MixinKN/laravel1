<?php

return [
    'name'            => env('APP_NAME', 'Flowers Ukraine'),
    'env'             => env('APP_ENV', 'production'),
    'debug'           => (bool) env('APP_DEBUG', false),
    'url'             => env('APP_URL', 'http://localhost'),
    'timezone'        => 'Europe/Kyiv',
    'locale'          => 'uk',
    'fallback_locale' => 'en',
    'faker_locale'    => 'uk_UA',
    'cipher'          => 'AES-256-CBC',
    'key'             => env('APP_KEY'),
    'maintenance'     => ['driver' => 'file'],
];
