<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class RouteSecurityTest extends TestCase
{
    private function middlewareFor(string $name): array
    {
        $route = collect(Route::getRoutes()->getRoutes())
            ->first(fn ($route) => $route->getName() === $name);

        $this->assertNotNull($route, "Route {$name} tidak ditemukan.");

        return $route->gatherMiddleware();
    }

    public function test_payment_routes_are_throttled(): void
    {
        foreach ([
            'frontend.reservation.pay_dp',
            'frontend.reservation.confirm_payment',
            'frontend.reservation.pay_remaining',
            'frontend.cart.checkout',
            'frontend.register.submit',
        ] as $name) {
            $this->assertContains('throttle:10,1', $this->middlewareFor($name), $name);
        }
    }

    public function test_webhooks_are_throttled(): void
    {
        foreach ([
            'frontend.reservation.notification',
            'frontend.cart.notification',
        ] as $name) {
            $this->assertContains('throttle:60,1', $this->middlewareFor($name), $name);
        }
    }

    public function test_admin_and_kasir_routes_require_a_role(): void
    {
        $this->assertContains('auth', $this->middlewareFor('admin.dashboard'));
        $this->assertContains('role:admin', $this->middlewareFor('admin.dashboard'));

        $this->assertContains('auth', $this->middlewareFor('kasir.menu'));
        $this->assertContains('role:kasir', $this->middlewareFor('kasir.menu'));
    }

    public function test_checkout_and_reservation_check_email_verification(): void
    {
        foreach ([
            'frontend.cart.checkout',
            'frontend.reservation.store',
            'frontend.reservation.cancel',
            'frontend.reservation.pay_dp',
            'frontend.reservation.confirm_payment',
            'frontend.reservation.pay_remaining',
        ] as $name) {
            $this->assertContains('verified.required', $this->middlewareFor($name), $name);
        }
    }
}
