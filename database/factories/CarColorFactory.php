<?php

namespace Database\Factories;

use App\Models\CarColor;
use App\Models\CarModel;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<CarColor>
 */
class CarColorFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'car_model_id' => CarModel::factory(),
            'color_name' => fake()->safeColorName(),
            'hex_code' => fake()->hexColor(),
            'sort_order' => 0,
        ];
    }
}
