<?php

namespace Database\Factories;

use App\Models\Order;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Factories\Factory;

class OrderFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Order::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'cost' => $this->faker->randomNumber(1),
            'lat' => $this->faker->randomNumber(1),
            'long' => $this->faker->randomNumber(1),
            'location' => $this->faker->text(255),
            'status' => 'pending',
            'agreement' => 'pending',
            'number' => $this->faker->text(255),
            'areaspace_id' => \App\Models\Areaspace::factory(),
            'build_id' => \App\Models\Build::factory(),
            'design_id' => \App\Models\Design::factory(),
            'user_id' => \App\Models\User::factory(),
            'sketch_id' => \App\Models\Sketch::factory(),
            'preferable_id' => \App\Models\Preferable::factory(),
            'receipt_id' => \App\Models\Receipt::factory(),
            'buildtype_id' => \App\Models\Buildtype::factory(),
        ];
    }
}
