<?php

namespace Database\Factories;

use App\Models\CarModel;
use App\Models\CarSpecification;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<CarSpecification>
 */
class CarSpecificationFactory extends Factory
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
            'group_name' => fake()->randomElement(array_keys(CarSpecification::GROUPS)),
            'spec_label' => fake()->words(2, true),
            'spec_value' => fake()->words(3, true),
            'sort_order' => 0,
        ];
    }
}
