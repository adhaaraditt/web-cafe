<?php

$onRailway = env('RAILWAY_ENVIRONMENT') !== null
    || env('RAILWAY_PUBLIC_DOMAIN') !== null
    || env('RAILWAY_STATIC_URL') !== null;

return [

    /*
    |--------------------------------------------------------------------------
    | Trusted Proxies
    |--------------------------------------------------------------------------
    |
    | Comma separated list of proxy IPs or CIDR ranges whose forwarding
    | headers are trusted. Trusting a whole private range lets anyone able to
    | reach the app from that range forge X-Forwarded-For, which breaks IP
    | based rate limiting and audit logging.
    |
    | On Railway the container is only reachable through the platform edge
    | proxy, so the calling address is trusted there. Anywhere else the
    | default is loopback only; set TRUSTED_PROXIES to the edge addresses if
    | the app sits behind another load balancer.
    |
    */

    'proxies' => env('TRUSTED_PROXIES', $onRailway ? '*' : '127.0.0.1,::1'),

];
