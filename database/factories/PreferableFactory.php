<?php

namespace Database\Factories;

use App\Models\Preferable;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Factories\Factory;

class PreferableFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Preferable::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'description' => $this->faker->sentence(15),
        ];
    }
}
