<?php

namespace Tests\Feature;

use App\Models\ServiceOrder;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class CheckoutTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_buyer_is_redirected_to_midtrans_snap_after_checkout(): void
    {
        config()->set('services.midtrans.server_key', 'SB-Mid-server-test');

        Http::fake([
            'app.sandbox.midtrans.com/snap/v1/transactions' => Http::response([
                'token' => 'snap-token',
                'redirect_url' => 'https://app.sandbox.midtrans.com/snap/v2/vtweb/snap-token',
            ], 201),
        ]);

        $buyer = User::factory()->create(['role' => 'buyer']);

        $this->actingAs($buyer)
            ->post(route('checkout.store', 1))
            ->assertRedirect('https://app.sandbox.midtrans.com/snap/v2/vtweb/snap-token');

        $order = ServiceOrder::query()->firstOrFail();

        $this->assertSame($buyer->id, $order->buyer_id);
        $this->assertSame(150000, $order->gross_amount);
        $this->assertSame(15000, $order->platform_fee);
        $this->assertSame(135000, $order->creator_amount);
        $this->assertSame('snap-token', $order->snap_token);
    }

    public function test_a_valid_midtrans_settlement_marks_an_order_as_paid(): void
    {
        config()->set('services.midtrans.server_key', 'SB-Mid-server-test');

        $order = ServiceOrder::create([
            'buyer_id' => User::factory()->create(['role' => 'buyer'])->id,
            'catalog_product_id' => 1,
            'order_number' => 'KH-TEST-ORDER-1',
            'service_name' => 'Modern Brand Identity Design',
            'gross_amount' => 150000,
            'platform_fee' => 15000,
            'creator_amount' => 135000,
        ]);

        $payload = [
            'order_id' => $order->order_number,
            'status_code' => '200',
            'gross_amount' => '150000.00',
            'transaction_status' => 'settlement',
            'transaction_id' => 'midtrans-transaction-1',
            'payment_type' => 'qris',
        ];
        $payload['signature_key'] = hash('sha512', implode('', [
            $payload['order_id'],
            $payload['status_code'],
            $payload['gross_amount'],
            config('services.midtrans.server_key'),
        ]));

        $this->postJson(route('midtrans.notifications'), $payload)->assertOk();

        $order->refresh();

        $this->assertSame('paid', $order->payment_status);
        $this->assertSame('qris', $order->payment_type);
        $this->assertSame('midtrans-transaction-1', $order->midtrans_transaction_id);
        $this->assertNotNull($order->paid_at);
    }

    public function test_an_invalid_midtrans_signature_is_rejected(): void
    {
        config()->set('services.midtrans.server_key', 'SB-Mid-server-test');

        $this->postJson(route('midtrans.notifications'), [
            'order_id' => 'KH-UNKNOWN',
            'status_code' => '200',
            'gross_amount' => '150000.00',
            'transaction_status' => 'settlement',
            'signature_key' => 'invalid',
        ])->assertForbidden();
    }
}
