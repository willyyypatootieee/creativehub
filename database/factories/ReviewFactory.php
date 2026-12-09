<?php

namespace Database\Factories;

use App\Models\Listing;
use App\Models\Review;
use App\Models\ServiceOrder;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Review>
 */
class ReviewFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'service_order_id' => ServiceOrder::factory()->paid()->state(function (): array {
                $listing = Listing::factory()->create();

                return ['listing_id' => $listing->id, 'freelancer_id' => $listing->freelancer_id, 'work_status' => 'completed'];
            }),
            'listing_id' => fn (array $attributes): int => ServiceOrder::findOrFail($attributes['service_order_id'])->listing_id,
            'rating' => 5,
            'body' => fake()->sentence(),
        ];
    }
}
