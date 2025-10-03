<?php

namespace Database\Factories;

use App\Models\Areaspace;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Factories\Factory;

class AreaspaceFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Areaspace::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'size' => $this->faker->randomFloat(2, 0, 9999),
            'price' => $this->faker->randomFloat(2, 0, 9999),
        ];
    }
}
