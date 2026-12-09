<?php

namespace Database\Factories;

use App\Models\OrderActivity;
use App\Models\ServiceOrder;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<OrderActivity>
 */
class OrderActivityFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'service_order_id' => ServiceOrder::factory()->paid(),
            'author_id' => fn (array $attributes): int => ServiceOrder::findOrFail($attributes['service_order_id'])->buyer_id,
            'type' => 'message',
            'body' => fake()->sentence(),
        ];
    }
}
