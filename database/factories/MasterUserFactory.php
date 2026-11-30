<?php

namespace Database\Factories;

use App\Models\MasterRole;
use App\Models\MasterUser;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends Factory<MasterUser>
 */
class MasterUserFactory extends Factory
{
    protected static ?string $password = null;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'r_userID' => 'WLG-'.fake()->unique()->numerify('####'),
            'email' => fake()->unique()->safeEmail(),
            'firstName' => fake()->firstName(),
            'lastName' => fake()->lastName(),
            'site' => 'Jakarta',
            'departement' => 'Sales',
            'position' => 'Sales Executive',
            'roleID' => MasterRole::factory(),
            'status' => MasterUser::STATUS_PENDING,
            'requestDate' => now(),
            'approveDate' => null,
            'modifyDate' => now(),
            'modifyBy' => 'system',
            'password' => static::$password ??= Hash::make('password'),
            'flagInitialChangePassword' => 'NO',
            'dateLastChangePassword' => now(),
            'remember_token' => Str::random(10),
        ];
    }

    public function active(): static
    {
        return $this->state(fn (): array => [
            'status' => MasterUser::STATUS_ACTIVE,
            'approveDate' => now(),
        ]);
    }

    public function pending(): static
    {
        return $this->state(fn (): array => [
            'status' => MasterUser::STATUS_PENDING,
            'approveDate' => null,
        ]);
    }

    public function inactive(): static
    {
        return $this->state(fn (): array => [
            'status' => MasterUser::STATUS_INACTIVE,
        ]);
    }

    public function mustChangePassword(): static
    {
        return $this->state(fn (): array => [
            'flagInitialChangePassword' => 'YES',
        ]);
    }
}
