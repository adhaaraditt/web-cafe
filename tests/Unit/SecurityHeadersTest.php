<?php

namespace Tests\Unit;

use App\Http\Middleware\SecurityHeaders;
use Illuminate\Http\Request;
use PHPUnit\Framework\TestCase;
use Symfony\Component\HttpFoundation\Response;

class SecurityHeadersTest extends TestCase
{
    public function test_it_adds_security_headers(): void
    {
        $middleware = new SecurityHeaders();
        $request = Request::create('http://example.com/menu');
        $response = $middleware->handle($request, fn () => new Response('ok'));

        $this->assertSame('nosniff', $response->headers->get('X-Content-Type-Options'));
        $this->assertSame('DENY', $response->headers->get('X-Frame-Options'));
        $this->assertSame('strict-origin-when-cross-origin', $response->headers->get('Referrer-Policy'));
        $this->assertNotNull($response->headers->get('Permissions-Policy'));
    }

    public function test_it_only_sends_hsts_over_https(): void
    {
        $middleware = new SecurityHeaders();

        $plain = $middleware->handle(
            Request::create('http://example.com/menu'),
            fn () => new Response('ok')
        );
        $this->assertFalse($plain->headers->has('Strict-Transport-Security'));

        $secure = $middleware->handle(
            Request::create('https://example.com/menu'),
            fn () => new Response('ok')
        );
        $this->assertStringContainsString('max-age=31536000', (string) $secure->headers->get('Strict-Transport-Security'));
    }
}
