<?php

return [
    'enabled' => (bool) env('GEOIP_ENABLED', true),
    'endpoint' => env('GEOIP_ENDPOINT', 'https://ipwho.is'),
    'trusted_proxies' => array_values(array_filter(array_map(
        'trim',
        explode(',', (string) env('TRUSTED_PROXIES', '')),
    ))),
];
