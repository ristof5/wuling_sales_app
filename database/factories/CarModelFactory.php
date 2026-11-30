<?php

namespace Database\Factories;

use App\Models\CarModel;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<CarModel>
 */
class CarModelFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = 'Wuling '.fake()->unique()->words(2, true);

        return [
            'name' => $name,
            'slug' => Str::slug($name),
            'category' => fake()->randomElement(array_keys(CarModel::CATEGORIES)),
            'tagline' => fake()->sentence(5),
            'description' => fake()->paragraph(),
            'starting_price' => fake()->numberBetween(180_000_000, 480_000_000),
            'is_published' => true,
            'created_by' => null,
            'updated_by' => null,
        ];
    }

    public function draft(): static
    {
        return $this->state(fn (): array => [
            'is_published' => false,
        ]);
    }
}
