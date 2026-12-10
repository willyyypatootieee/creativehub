<?php

namespace Tests\Feature;

use App\Models\Listing;
use App\Models\ServiceOrder;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FreelancerDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_freelancer_dashboard_shows_performance_orders_and_filterable_listings(): void
    {
        $freelancer = User::factory()->create(['role' => 'freelancer', 'name' => 'Ruang Kreatif']);
        $otherFreelancer = User::factory()->create(['role' => 'freelancer']);
        $listing = Listing::factory()->for($freelancer, 'freelancer')->create([
            'title' => 'Identitas visual baru',
            'status' => 'published',
        ]);
        ServiceOrder::factory()->for($freelancer, 'freelancer')->paid()->create([
            'service_name' => 'Paket identitas brand',
            'work_status' => 'revision_requested',
        ]);
        ServiceOrder::factory()->for($otherFreelancer, 'freelancer')->paid()->create([
            'service_name' => 'Pesanan kreator lain',
        ]);

        $this->actingAs($freelancer)
            ->get(route('freelancer.dashboard'))
            ->assertOk()
            ->assertViewIs('freelancer.dashboard')
            ->assertSeeText('Halo, Ruang.')
            ->assertSeeText('Pesanan aktif')
            ->assertSeeText('Paket identitas brand')
            ->assertSeeText('Perlu revisi')
            ->assertSeeText('Identitas visual baru')
            ->assertSee('data-category="revision_requested"', false)
            ->assertSee('data-category="published"', false)
            ->assertDontSeeText('Pesanan kreator lain')
            ->assertSee(route('freelancer.listings.edit', $listing));
    }
}
