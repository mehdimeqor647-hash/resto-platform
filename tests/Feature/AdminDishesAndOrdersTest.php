<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminDishesAndOrdersTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_from_admin_routes(): void
    {
        foreach ([
            route('admin.dashboard'),
            route('admin.dishes.index'),
            route('admin.orders.index'),
        ] as $url) {
            $this->get($url)->assertRedirect(route('login'));
        }
    }
}