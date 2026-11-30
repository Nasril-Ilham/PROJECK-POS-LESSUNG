<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_database_seeder_creates_two_users_orders_and_order_items_idempotently(): void
    {
        $this->seed();
        $this->seed();

        $this->assertDatabaseCount('users', 2);
        $this->assertDatabaseHas('users', [
            'username_or_email' => 'admin',
            'role' => 'Admin',
        ]);
        $this->assertDatabaseHas('users', [
            'username_or_email' => 'kasir',
            'role' => 'Kasir',
        ]);

        $this->assertDatabaseCount('orders', 2);
        $this->assertDatabaseCount('order_items', 2);
        $this->assertDatabaseHas('orders', [
            'kode_order' => 'LSG-SEED-ORDER-001',
            'subtotal' => 12_000,
            'total_bayar' => 12_000,
            'uang_bayar' => 20_000,
            'kembalian' => 8_000,
        ]);
        $this->assertDatabaseHas('orders', [
            'kode_order' => 'LSG-SEED-ORDER-002',
            'subtotal' => 15_000,
            'total_bayar' => 15_000,
            'uang_bayar' => 15_000,
            'kembalian' => 0,
        ]);
    }
}
