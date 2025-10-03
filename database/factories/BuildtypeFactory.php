<?php

namespace Database\Factories;

use App\Models\Buildtype;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Factories\Factory;

class BuildtypeFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Buildtype::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => $this->faker->name(),
            'price' => $this->faker->randomFloat(2, 0, 9999),
        ];
    }
}
