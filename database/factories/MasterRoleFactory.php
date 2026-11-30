<?php

namespace Database\Factories;

use App\Models\MasterRole;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<MasterRole>
 */
class MasterRoleFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'role_name' => 'Sales',
            'role_slug' => fake()->unique()->slug(2),
            'description' => fake()->sentence(),
        ];
    }

    public function superAdmin(): static
    {
        return $this->state(fn (): array => [
            'role_name' => 'Super Admin',
            'role_slug' => MasterRole::ROLE_SUPER_ADMIN,
            'description' => 'Full access to user management and vehicle catalog.',
        ]);
    }

    public function sales(): static
    {
        return $this->state(fn (): array => [
            'role_name' => 'Sales',
            'role_slug' => MasterRole::ROLE_SALES,
            'description' => 'Manage vehicle catalog without access to user administration.',
        ]);
    }
}
