<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Factories\Factory;

class UserFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = User::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => $this->faker->name(),
            'image' => $this->faker->optional()->imageUrl(),
            'email' => $this->faker->unique()->safeEmail(),
            'phone' => $this->faker->unique()->phoneNumber(),
            'email_verified_at' => now(),
            'password' => bcrypt('password'), // Use a hashed default password
            'device_key' => $this->faker->optional()->uuid(),
            'delay' => $this->faker->optional()->numberBetween(1, 60),
            'remember_token' => Str::random(10),
            'role' => $this->faker->randomElement(['user', 'admin']),
            'api_token' => $this->faker->boolean(80) ? $this->faker->regexify('[A-Za-z0-9]{80}') : null,
            'fcm_token' => $this->faker->optional()->uuid(),
            'phone_verified_at' => $this->faker->optional()->dateTime(),
        ];
    }

    /**
     * Indicate that the model's email address should be unverified.
     */
    public function unverified(): Factory
    {
        return $this->state(function (array $attributes) {
            return [
                'email_verified_at' => null,
            ];
        });
    }
}

