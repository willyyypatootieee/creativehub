<?php

namespace Database\Factories;

use App\Models\ServiceOrder;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ServiceOrder>
 */
class ServiceOrderFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $grossAmount = fake()->randomElement([150000, 250000, 350000]);

        return [
            'buyer_id' => User::factory()->state(['role' => 'buyer']),
            'catalog_product_id' => fake()->numberBetween(1, 3),
            'order_number' => 'KH-'.fake()->unique()->bothify('????????????'),
            'service_name' => fake()->sentence(3),
            'gross_amount' => $grossAmount,
            'platform_fee' => (int) round($grossAmount * 0.1),
            'creator_amount' => (int) round($grossAmount * 0.9),
        ];
    }

    public function paid(): static
    {
        return $this->state(fn (): array => [
            'payment_status' => 'paid',
            'payment_type' => 'qris',
            'paid_at' => now(),
        ]);
    }

    public function failed(): static
    {
        return $this->state(fn (): array => [
            'payment_status' => 'failed',
            'cancelled_at' => now(),
        ]);
    }
}
