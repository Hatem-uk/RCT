<?php

namespace Database\Factories;

use App\Models\Complex;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Factories\Factory;

class ComplexFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Complex::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'floorcount' => $this->faker->randomNumber(0),
            'departmentcount' => $this->faker->randomNumber(0),
            'build_id' => \App\Models\Build::factory(),
        ];
    }
}
