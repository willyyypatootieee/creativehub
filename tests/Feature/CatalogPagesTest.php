<?php

namespace Tests\Feature;

use Tests\TestCase;

class CatalogPagesTest extends TestCase
{
    public function test_products_index_displays_catalog_entries(): void
    {
        $response = $this->get(route('products.index'));

        $response->assertOk();
        $response->assertSee('Modern Brand Identity Design');
        $response->assertSee('Instagram Growth Strategy');
        $response->assertSee('Studio Aksara');
    }

    public function test_product_show_displays_a_catalog_entry(): void
    {
        $response = $this->get(route('products.show', ['product' => 1]));

        $response->assertOk();
        $response->assertSee('Modern Brand Identity Design');
        $response->assertSee('Rp150.000');
    }

    public function test_unknown_product_returns_not_found(): void
    {
        $this->get(route('products.show', ['product' => 999]))->assertNotFound();
    }
}
