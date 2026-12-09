<?php

namespace Tests\Feature;

use App\Models\ServiceOrder;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BuyerDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_buyer_sees_only_their_payment_statuses_on_the_dashboard(): void
    {
        $buyer = User::factory()->create(['role' => 'buyer']);
        $otherBuyer = User::factory()->create(['role' => 'buyer']);
        $pendingOrder = ServiceOrder::factory()->for($buyer, 'buyer')->create(['service_name' => 'Menunggu Dibayar']);
        ServiceOrder::factory()->for($buyer, 'buyer')->failed()->create(['service_name' => 'Pembayaran Kedaluwarsa']);
        ServiceOrder::factory()->for($buyer, 'buyer')->paid()->create(['service_name' => 'Brand Kit Sukses']);
        ServiceOrder::factory()->for($otherBuyer, 'buyer')->paid()->create(['service_name' => 'Pesanan Buyer Lain']);

        $this->actingAs($buyer)
            ->get(route('buyer.dashboard'))
            ->assertOk()
            ->assertViewIs('buyer.dashboard')
            ->assertViewHasAll([
                'totalOrders' => 3,
                'pendingOrders' => 1,
                'failedOrders' => 1,
                'paidOrders' => 1,
            ])
            ->assertSeeText('Menunggu Dibayar')
            ->assertSee(route('orders.show', $pendingOrder))
            ->assertSeeText('Pembayaran Kedaluwarsa')
            ->assertSeeText('Brand Kit Sukses')
            ->assertDontSeeText('Pesanan Buyer Lain');
    }
}
