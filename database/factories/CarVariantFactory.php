<?php

namespace Database\Factories;

use App\Models\CarModel;
use App\Models\CarVariant;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<CarVariant>
 */
class CarVariantFactory extends Factory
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
            'name' => fake()->randomElement(['Lite', 'Standard Range', 'Long Range', 'Exclusive']),
            'price_otr' => fake()->numberBetween(190_000_000, 490_000_000),
            'transmission' => fake()->randomElement(['Single Reduction Gear', 'CVT', 'DHT']),
            'powertrain_detail' => fake()->randomElement(['26.7 kWh LFP', '31.9 kWh LFP', '1.5L Turbo']),
            'power_output' => fake()->randomElement(['30 kW / 110 Nm', '50 kW / 150 Nm', '140 HP / 250 Nm']),
            'range_or_efficiency' => fake()->randomElement(['200 km', '300 km', '410 km', '1:16 km/L']),
            'seat_capacity' => fake()->randomElement([4, 5, 7]),
            'is_active' => true,
            'sort_order' => 0,
        ];
    }
}
