<?php

namespace Database\Factories;

use App\Models\Equipment;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Equipment>
 */
class EquipmentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->words(2, true),
            'category' => fake()->randomElement(['gitar', 'drum', 'mic']),
            'stock' => fake()->numberBetween(1, 10),
            'rental_price' => fake()->numberBetween(1, 10) * 5000,
        ];
    }
}