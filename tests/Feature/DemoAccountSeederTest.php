<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\DemoAccountSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class DemoAccountSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_seeds_buyer_and_seller_accounts_with_profiles(): void
    {
        $this->seed(DemoAccountSeeder::class);

        $this->assertDatabaseHas('users', [
            'email' => 'buyer@kreatifhub.test',
            'role' => 'buyer',
        ]);
        $this->assertDatabaseHas('buyer_profiles', [
            'location' => 'Jakarta, Indonesia',
        ]);
        $this->assertDatabaseHas('users', [
            'email' => 'seller@kreatifhub.test',
            'role' => 'freelancer',
        ]);
        $this->assertDatabaseHas('seller_profiles', [
            'studio_name' => 'Aksara Studio',
        ]);

        $seller = User::query()->where('email', 'seller@kreatifhub.test')->firstOrFail();

        $this->assertTrue(Hash::check('password', $seller->password));
    }
}
