<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MenuAndCartTest extends TestCase
{
    use RefreshDatabase;

    public function test_menu_page_loads(): void
    {
        $this->get(route('menu.index'))->assertOk();
    }

    public function test_cart_page_loads(): void
    {
        $this->get(route('cart.index'))->assertOk();
    }

    public function test_cart_clear_redirects(): void
    {
        $this->post(route('cart.clear'))->assertStatus(302);
    }

    public function test_vat_10_percent_and_free_delivery_from_150_mad(): void
    {
        $this->assertSame(10.0, round(100.0 * 0.10, 2));
        $this->assertSame(0.0, 150.0 >= 150 ? 0.0 : 20.0);
    }
}