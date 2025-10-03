<?php

namespace Database\Factories;

use App\Models\Terms;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Factories\Factory;

class TermsFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Terms::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'terms' => $this->faker->text(),
        ];
    }
}
