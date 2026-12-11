<?php

namespace App\Support;

use Illuminate\Support\Facades\Log;

class Audit
{
    public static function log(string $event, array $context = []): void
    {
        $request = request();

        Log::channel('audit')->info($event, $context + [
            'user_id' => optional($request->user())->getKey(),
            'ip' => $request->ip(),
            'user_agent' => mb_substr((string) $request->userAgent(), 0, 255),
        ]);
    }
}
