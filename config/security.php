<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Require Verified Email
    |--------------------------------------------------------------------------
    |
    | When enabled, customers must verify their email before making a
    | reservation or checking out. Keep it disabled until SMTP delivery is
    | confirmed on the production server, otherwise new customers cannot
    | order anything.
    |
    */

    'require_verified_email' => env('REQUIRE_VERIFIED_EMAIL', false),

];
