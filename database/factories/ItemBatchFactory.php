<?php

namespace Database\Factories;

use App\Models\Item;
use App\Models\ItemBatch;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ItemBatch>
 */
class ItemBatchFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'item_id' => Item::factory(),
            'batch_number' => 'LOT-'.strtoupper(fake()->bothify('??-####')),
            'quantity' => fake()->numberBetween(5, 30),
            'expired_at' => now()->addMonths(6)->toDateString(),
            'notes' => null,
        ];
    }
}
