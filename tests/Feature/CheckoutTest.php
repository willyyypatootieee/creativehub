<?php

namespace Tests\Feature;

use App\Models\Listing;
use App\Models\ServiceOrder;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class CheckoutTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_buyer_is_redirected_to_midtrans_snap_after_checkout(): void
    {
        config()->set('services.midtrans.server_key', 'SB-Mid-server-test');

        Http::preventStrayRequests()->fake([
            'app.sandbox.midtrans.com/snap/v1/transactions' => Http::response([
                'token' => 'snap-token',
                'redirect_url' => 'https://app.sandbox.midtrans.com/snap/v2/vtweb/snap-token',
            ], 201),
        ]);

        $buyer = User::factory()->create(['role' => 'buyer']);
        $listing = Listing::factory()->create();

        $this->actingAs($buyer)
            ->get(route('checkout.show', $listing))
            ->assertOk()
            ->assertSeeText($buyer->email)
            ->assertSeeText('Rp150.000');

        $this->post(route('checkout.store', $listing), ['buyer_notes' => 'Saya perlu desain logo.'])
            ->assertRedirect('https://app.sandbox.midtrans.com/snap/v2/vtweb/snap-token');

        $order = ServiceOrder::query()->firstOrFail();

        $this->assertSame($buyer->id, $order->buyer_id);
        $this->assertSame($listing->id, $order->listing_id);
        $this->assertSame($listing->freelancer_id, $order->freelancer_id);
        $listing->update(['title' => 'Judul baru', 'price' => 200000, 'delivery_days' => 7]);
        $this->assertSame(3, $order->refresh()->delivery_days);
        $this->assertNotSame($listing->title, $order->service_name);
        $this->assertSame(150000, $order->gross_amount);
        $this->assertSame(15000, $order->platform_fee);
        $this->assertSame(135000, $order->creator_amount);
        $this->assertSame('snap-token', $order->snap_token);
        $this->assertSame('Saya perlu desain logo.', $order->buyer_notes);
        Http::assertSent(fn (Request $request): bool => $request['customer_details']['email'] === $buyer->email
            && $request['transaction_details']['gross_amount'] === $order->gross_amount);

        $this->get(route('checkout.finish', $order))
            ->assertOk()
            ->assertSeeText($order->buyer_notes)
            ->assertSee($order->snap_redirect_url);
    }

    public function test_a_guest_returns_to_checkout_after_signing_in_as_a_buyer(): void
    {
        $buyer = User::factory()->create(['role' => 'buyer']);
        $checkoutUrl = route('checkout.show', 1);

        $this->get($checkoutUrl)->assertRedirect(route('login'));

        $this->post(route('login.store'), ['email' => $buyer->email, 'password' => 'password'])
            ->assertRedirect($checkoutUrl);
    }

    public function test_checkout_requires_a_buyer_account(): void
    {
        $listing = Listing::factory()->create();
        $this->post(route('checkout.store', $listing))->assertRedirect(route('login'));

        $this->actingAs(User::factory()->create(['role' => 'freelancer']))
            ->get(route('checkout.show', $listing))
            ->assertForbidden();

        $this->post(route('checkout.store', $listing))->assertForbidden();
        $this->assertDatabaseCount('service_orders', 0);
    }

    public function test_a_buyer_cannot_open_another_buyers_order_details(): void
    {
        $order = ServiceOrder::factory()->create();

        $this->actingAs(User::factory()->create(['role' => 'buyer']))
            ->get(route('checkout.finish', $order))
            ->assertForbidden();
    }

    public function test_an_order_cannot_be_created_for_an_unknown_listing_or_with_notes_that_are_too_long(): void
    {
        $listing = Listing::factory()->create();
        $this->actingAs(User::factory()->create(['role' => 'buyer']));

        $this->get(route('checkout.show', 999))->assertNotFound();
        $this->post(route('checkout.store', 999))->assertNotFound();

        $this->from(route('checkout.show', $listing))
            ->post(route('checkout.store', $listing), ['buyer_notes' => str_repeat('a', 1001)])
            ->assertRedirect(route('checkout.show', $listing))
            ->assertSessionHasErrors('buyer_notes');

        $this->assertDatabaseCount('service_orders', 0);
    }

    public function test_checkout_preserves_buyer_notes_if_midtrans_rejects_the_request(): void
    {
        $listing = Listing::factory()->create();
        config()->set('services.midtrans.server_key', 'SB-Mid-server-test');
        Http::preventStrayRequests()->fake([
            'app.sandbox.midtrans.com/snap/v1/transactions' => Http::response(['error_messages' => ['Transaction rejected.']], 400),
        ]);

        $this->actingAs(User::factory()->create(['role' => 'buyer']))
            ->post(route('checkout.store', $listing), ['buyer_notes' => 'Saya perlu desain logo.'])
            ->assertRedirect(route('checkout.show', $listing))
            ->assertSessionHasErrors('payment')
            ->assertSessionHasInput('buyer_notes', 'Saya perlu desain logo.');

        $this->assertDatabaseCount('service_orders', 0);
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

        $statusUrl = 'https://api.sandbox.midtrans.com/v2/midtrans-transaction-1/status';
        Http::preventStrayRequests()->fake([
            $statusUrl => Http::sequence()
                ->pushStatus(503)
                ->push([...$payload, 'transaction_status' => 'capture', 'fraud_status' => 'challenge'])
                ->push($payload)
                ->push([...$payload, 'transaction_status' => 'pending']),
        ]);

        $this->postJson(route('midtrans.notifications'), $payload)->assertStatus(503);
        $this->assertSame('pending', $order->refresh()->payment_status);

        $this->postJson(route('midtrans.notifications'), $payload)->assertOk();
        $this->assertSame('pending', $order->refresh()->payment_status);

        $this->postJson(route('midtrans.notifications'), $payload)->assertOk();

        $order->refresh();

        $this->assertSame('paid', $order->payment_status);
        $this->assertSame('qris', $order->payment_type);
        $this->assertSame('midtrans-transaction-1', $order->midtrans_transaction_id);
        $this->assertNotNull($order->paid_at);

        $payload['transaction_status'] = 'pending';
        $this->postJson(route('midtrans.notifications'), $payload)->assertOk();
        $this->assertSame('paid', $order->refresh()->payment_status);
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

    public function test_an_uncertain_snap_response_keeps_the_order_and_does_not_redirect_to_an_untrusted_url(): void
    {
        config()->set('services.midtrans.server_key', 'SB-Mid-server-test');
        Http::preventStrayRequests()->fake([
            'app.sandbox.midtrans.com/snap/v1/transactions' => Http::response([
                'token' => 'unexpected-token',
                'redirect_url' => 'https://example.org/payment',
            ], 201),
        ]);

        $response = $this->actingAs(User::factory()->create(['role' => 'buyer']))
            ->post(route('checkout.store', Listing::factory()->create()));

        $order = ServiceOrder::query()->sole();
        $response->assertRedirect(route('orders.show', $order));
        $this->assertSame('pending', $order->payment_status);
        $this->assertNull($order->snap_redirect_url);
    }
}
