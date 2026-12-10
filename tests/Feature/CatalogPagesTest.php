<?php

namespace Tests\Feature;

use App\Models\Listing;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CatalogPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_products_index_displays_catalog_entries(): void
    {
        $this->seed();

        $response = $this->get(route('products.index'));

        $response->assertOk();
        $response->assertSee('Modern Brand Identity Design');
        $response->assertSee('Instagram Growth Strategy');
        $response->assertSee('Studio Aksara');
        $response->assertSeeText('Pesan layanan');
        $response->assertSee(route('checkout.show', Listing::query()->where('title', 'Modern Brand Identity Design')->firstOrFail()));
    }

    public function test_product_show_displays_a_catalog_entry(): void
    {
        $listing = Listing::factory()->create(['title' => 'Modern Brand Identity Design']);
        $response = $this->get(route('products.show', $listing));

        $response->assertOk();
        $response->assertSee('Modern Brand Identity Design');
        $response->assertSee('Rp150.000');
        $response->assertSee(route('checkout.show', $listing));
        $response->assertDontSee('<<<<<<<');
    }

    public function test_unknown_product_returns_not_found(): void
    {
        $this->get(route('products.show', ['product' => 999]))->assertNotFound();
    }
}
