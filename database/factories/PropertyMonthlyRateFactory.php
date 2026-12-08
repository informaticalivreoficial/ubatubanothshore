<?php

namespace Database\Factories;

use App\Models\PropertyMonthlyRate;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<PropertyMonthlyRate>
 */
class PropertyMonthlyRateFactory extends Factory
{
    public function definition(): array
    {
        return [
            'month' => fake()->numberBetween(1, 12),
            'rental_value_couple' => fake()->numberBetween(800, 4000),
            'value_aditional' => fake()->numberBetween(100, 400),
        ];
    }
}
