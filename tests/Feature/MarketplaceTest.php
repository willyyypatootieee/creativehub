<?php

namespace Tests\Feature;

use App\Models\Listing;
use App\Models\ServiceOrder;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class MarketplaceTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_freelancer_can_publish_and_pause_their_own_listing(): void
    {
        $seller = User::factory()->create(['role' => 'freelancer']);
        $fields = [
            'title' => 'Retouch Studio', 'description' => 'Portrait photo editing.', 'price' => 150000,
            'category' => 'Image Editing', 'specialty' => 'Retouch Potret', 'status' => 'draft', 'delivery_days' => 3,
        ];

        $this->actingAs($seller)->get(route('freelancer.listings.create'))->assertOk();
        $this->post(route('freelancer.listings.store'), $fields)->assertRedirect(route('freelancer.listings'));
        $listing = Listing::query()->firstOrFail();
        $this->assertSame($seller->id, $listing->freelancer_id);
        $this->get(route('products.show', $listing))->assertNotFound();

        $otherSeller = User::factory()->create(['role' => 'freelancer']);
        $this->actingAs($otherSeller)->put(route('freelancer.listings.update', $listing), [...$fields, 'status' => 'published'])->assertNotFound();
        $this->actingAs($seller)->put(route('freelancer.listings.update', $listing), [...$fields, 'status' => 'published'])->assertRedirect();
        $this->get(route('products.show', $listing))->assertOk()->assertSeeText('Retouch Studio');

        $this->put(route('freelancer.listings.update', $listing), [...$fields, 'status' => 'paused'])->assertRedirect();
        $this->get(route('products.show', $listing))->assertNotFound();
        $this->actingAs(User::factory()->create(['role' => 'buyer']))->post(route('checkout.store', $listing))->assertNotFound();
    }

    public function test_category_filters_show_only_published_listings_that_match(): void
    {
        Listing::factory()->create(['title' => 'Portrait Basic', 'specialty' => 'Retouch Potret', 'price' => 120000]);
        Listing::factory()->create(['title' => 'Portrait Starter', 'specialty' => 'Retouch Potret', 'price' => 80000]);
        Listing::factory()->create(['title' => 'Portrait Premium', 'specialty' => 'Retouch Potret', 'price' => 500000]);
        Listing::factory()->create(['title' => 'Portrait Draft', 'specialty' => 'Retouch Potret', 'status' => 'draft']);
        Listing::factory()->create(['title' => 'Portrait in a Mockup', 'specialty' => 'Mockup']);

        $this->get(route('products.index', ['category' => 'Image Editing', 'search' => 'Portrait', 'specialty' => 'Retouch Potret', 'budget' => 150000, 'sort' => 'low']))
            ->assertOk()
            ->assertSeeInOrder(['Portrait Starter', 'Portrait Basic'])
            ->assertDontSee('Portrait Premium')
            ->assertDontSee('Portrait Draft')
            ->assertDontSee('Portrait in a Mockup');
    }

    public function test_a_buyer_can_save_and_remove_a_listing(): void
    {
        $listing = Listing::factory()->create();
        $buyer = User::factory()->create(['role' => 'buyer']);

        $this->actingAs($buyer)->post(route('buyer.listings.store', $listing))->assertRedirect();
        $this->post(route('buyer.listings.store', $listing))->assertRedirect();
        $this->assertDatabaseCount('listing_user', 1);
        $this->get(route('buyer.listings'))->assertOk()->assertSeeText($listing->title);
        $this->get(route('products.index'))->assertOk()->assertSee('aria-pressed="true"', false);
        $this->delete(route('buyer.listings.destroy', $listing))->assertRedirect();
        $this->get(route('buyer.listings'))->assertOk()->assertDontSeeText($listing->title);
    }

    public function test_a_paid_order_supports_private_delivery_revision_and_a_verified_review(): void
    {
        Storage::fake('local');
        $listing = Listing::factory()->create();
        $order = ServiceOrder::factory()->paid()->create(['listing_id' => $listing->id, 'freelancer_id' => $listing->freelancer_id]);
        $workspace = route('orders.show', $order);

        $this->actingAs($listing->freelancer)->get(route('orders.index'))->assertOk()->assertSee($workspace);
        $this->get($workspace)->assertOk()->assertSeeText('Kirim hasil');
        $this->actingAs($order->buyer)->post(route('orders.update', [$order, 'review']), ['body' => 'Too early', 'rating' => 4])->assertForbidden();
        $this->post(route('orders.update', [$order, 'message']), ['body' => 'Brief tambahan untuk kreator.'])->assertRedirect($workspace);
        $this->get(route('buyer.messages'))->assertOk()->assertSeeText('Brief tambahan untuk kreator.');

        $this->actingAs($listing->freelancer)->post(route('orders.update', [$order, 'deliver']), [
            'delivery' => UploadedFile::fake()->create('design.pdf', 10, 'application/pdf'),
        ])->assertRedirect($workspace);
        $delivery = $order->activities()->where('type', 'deliver')->firstOrFail();
        Storage::disk('local')->assertExists($delivery->file_path);

        $this->actingAs(User::factory()->create(['role' => 'buyer']))->get(route('orders.download', [$order, $delivery]))->assertNotFound();
        $this->actingAs($order->buyer)->get(route('orders.download', [$order, $delivery]))->assertDownload('design.pdf');
        $this->post(route('orders.update', [$order, 'revise']), ['body' => 'Tolong gunakan warna ungu.'])->assertRedirect($workspace);
        $this->assertSame('revision_requested', $order->refresh()->work_status);
        $this->actingAs($listing->freelancer)->post(route('orders.update', [$order, 'deliver']), [
            'delivery' => UploadedFile::fake()->create('design-v2.pdf', 10, 'application/pdf'),
        ])->assertRedirect($workspace);

        $this->actingAs($order->buyer)->post(route('orders.update', [$order, 'accept']))->assertRedirect($workspace);
        $this->assertSame('completed', $order->refresh()->work_status);
        $this->post(route('orders.update', [$order, 'review']), ['rating' => 5, 'body' => 'Hasil akhir sesuai brief.'])->assertRedirect($workspace);
        $this->post(route('orders.update', [$order, 'review']), ['rating' => 1, 'body' => 'Ulasan kedua'])->assertForbidden();
        $this->get(route('products.show', $listing))->assertOk()->assertSeeText('Hasil akhir sesuai brief.');
        $this->get(route('users.show', $listing->freelancer))->assertOk()->assertSeeText('Hasil akhir sesuai brief.');
        $this->get(route('buyer.reviews'))->assertOk()->assertSeeText('Hasil akhir sesuai brief.');
        $this->actingAs($listing->freelancer)->get(route('freelancer.reviews'))->assertOk()->assertSeeText('Hasil akhir sesuai brief.');
    }

    public function test_admin_can_record_refunds_and_payouts_after_external_confirmation(): void
    {
        $listing = Listing::factory()->create();
        $order = ServiceOrder::factory()->paid()->create(['listing_id' => $listing->id, 'freelancer_id' => $listing->freelancer_id]);
        $completed = ServiceOrder::factory()->paid()->create(['listing_id' => $listing->id, 'freelancer_id' => $listing->freelancer_id, 'work_status' => 'completed']);
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($order->buyer)->post(route('orders.update', [$order, 'dispute']), ['body' => 'Mohon batalkan pesanan.'])->assertRedirect();
        $this->post(route('orders.update', [$order, 'refund']), ['body' => 'Invalid'])->assertForbidden();
        $this->actingAs($admin)->get(route('admin.dashboard', ['filter' => 'disputed']))->assertOk()->assertSeeText($order->order_number);
        $this->post(route('orders.update', [$order, 'refund']), ['body' => 'Konfirmasi Midtrans #123'])->assertRedirect();
        $this->assertSame('refunded', $order->refresh()->payment_status);
        $this->assertSame('cancelled', $order->work_status);
        $this->post(route('orders.update', [$completed, 'payout']), ['body' => 'Transfer #456'])->assertRedirect();
        $this->post(route('orders.update', [$completed, 'payout']), ['body' => 'Duplicate'])->assertForbidden();
        $this->assertSame('recorded', $completed->refresh()->payout_status);
    }
}
