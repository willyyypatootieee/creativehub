<?php

namespace Database\Factories;

use App\Models\Listing;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Listing>
 */
class ListingFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'freelancer_id' => User::factory()->state(['role' => 'freelancer']),
            'title' => fake()->sentence(4),
            'description' => fake()->paragraph(),
            'category' => 'Image Editing',
            'specialty' => 'Edit Foto Produk',
            'price' => 150000,
            'delivery_days' => 3,
            'status' => 'published',
        ];
    }
}
