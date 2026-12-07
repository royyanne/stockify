<?php

namespace Database\Factories;

use App\Models\Item;
use App\Models\StockOpname;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<StockOpname>
 */
class StockOpnameFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $systemStock = fake()->numberBetween(5, 50);
        $physicalStock = fake()->numberBetween(0, 60);

        return [
            'item_id' => Item::factory(),
            'user_id' => User::factory()->staff(),
            'system_stock' => $systemStock,
            'physical_stock' => $physicalStock,
            'difference' => $physicalStock - $systemStock,
            'reason_code' => fake()->randomElement(['damaged', 'lost', 'return', 'miscount', 'other']),
            'notes' => fake()->sentence(),
            'status' => 'pending',
            'adjustment_type' => 'approval',
            'approved_by' => null,
        ];
    }
}
