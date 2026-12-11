<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RequireVerifiedEmail
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! config('security.require_verified_email')) {
            return $next($request);
        }

        $user = $request->user();

        if ($user && ! $user->hasVerifiedEmail()) {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Verifikasi email diperlukan sebelum melanjutkan.',
                ], 403);
            }

            return redirect()->route('verification.notice')
                ->with('info', 'Verifikasi email Anda terlebih dahulu.');
        }

        return $next($request);
    }
}
