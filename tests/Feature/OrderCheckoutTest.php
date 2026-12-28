<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrderCheckoutTest extends TestCase
{
    use RefreshDatabase;

    public function test_orders_index_redirects_when_empty_or_guest(): void
    {
        $response = $this->get(route('orders.index'));

        $response->assertStatus(302);
        // Optionnel : si tu veux vérifier la cible exacte :
        // $this->assertContains($response->headers->get('Location'), [route('menu.index'), route('login')]);
    }

    public function test_order_store_rejects_empty_payload(): void
    {
        $this->post(route('orders.store'), [])->assertStatus(302);
    }
}