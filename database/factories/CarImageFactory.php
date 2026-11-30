<?php

namespace Database\Factories;

use App\Models\CarImage;
use App\Models\CarModel;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<CarImage>
 */
class CarImageFactory extends Factory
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
            'car_color_id' => null,
            'image_path' => 'car-images/sample-'.fake()->numberBetween(1, 5).'.jpg',
            'image_type' => fake()->randomElement(array_keys(CarImage::TYPES)),
            'caption' => fake()->sentence(3),
            'is_primary' => false,
            'sort_order' => 0,
        ];
    }
}
