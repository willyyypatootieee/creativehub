<?php

namespace Tests\Feature;

use App\Models\BuyerProfile;
use App\Models\SellerProfile;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProfileRegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_buyer_registration_creates_a_buyer_profile(): void
    {
        $this->post(route('register.store'), [
            'name' => 'Buyer User',
            'email' => 'buyer-profile@example.com',
            'role' => 'buyer',
            'password' => 'password',
            'password_confirmation' => 'password',
        ])->assertRedirect(route('buyer.dashboard'));

        $this->assertDatabaseCount(BuyerProfile::class, 1);
        $this->assertDatabaseCount(SellerProfile::class, 0);
    }

    public function test_seller_registration_creates_a_seller_profile(): void
    {
        $this->post(route('register.store'), [
            'name' => 'Seller User',
            'email' => 'seller-profile@example.com',
            'role' => 'freelancer',
            'password' => 'password',
            'password_confirmation' => 'password',
        ])->assertRedirect(route('freelancer.dashboard'));

        $this->assertDatabaseCount(BuyerProfile::class, 0);
        $this->assertDatabaseCount(SellerProfile::class, 1);
    }
}
