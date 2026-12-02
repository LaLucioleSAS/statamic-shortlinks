<?php

return [
    'domain' => env('SHORTLINK_DOMAIN', 'shortlinks.mydomain.com'),
    'scheme' => env('SHORTLINK_SCHEME', 'https'),
    'length' => 7,
    'alphabet' => 'abcdefghijkmnpqrstuvwxyz23456789',
    'collections' => [],
    'file' => 'content/short-links.yaml',
    'logo' => env('SHORTLINK_LOGO', ''),
    'logo_size' => 0.22,
];
