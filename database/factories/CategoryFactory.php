<?php

namespace Database\Factories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Category>
 */
class CategoryFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->unique()->randomElement([
                'Elektronik',
                'Alat Tulis Kantor (ATK)',
                'Makanan & Minuman',
                'Peralatan & Perkakas',
                'Perlengkapan Rumah Tangga',
                'Aksesoris Komputer',
            ]),
            'description' => fake()->sentence(),
        ];
    }
}
