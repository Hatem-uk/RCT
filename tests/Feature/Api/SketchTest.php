<?php

namespace Tests\Feature\Api;

use App\Models\User;
use App\Models\Sketch;

use Tests\TestCase;
use Laravel\Sanctum\Sanctum;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Foundation\Testing\RefreshDatabase;

class SketchTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    protected function setUp(): void
    {
        parent::setUp();

        $user = User::factory()->create(['email' => 'admin@admin.com']);

        Sanctum::actingAs($user, [], 'web');

        $this->seed(\Database\Seeders\PermissionsSeeder::class);

        $this->withoutExceptionHandling();
    }

    /**
     * @test
     */
    public function it_gets_sketches_list(): void
    {
        $sketches = Sketch::factory()
            ->count(5)
            ->create();

        $response = $this->getJson(route('api.sketches.index'));

        $response->assertOk()->assertSee($sketches[0]->name);
    }

    /**
     * @test
     */
    public function it_stores_the_sketch(): void
    {
        $data = Sketch::factory()
            ->make()
            ->toArray();

        $response = $this->postJson(route('api.sketches.store'), $data);

        $this->assertDatabaseHas('sketches', $data);

        $response->assertStatus(201)->assertJsonFragment($data);
    }

    /**
     * @test
     */
    public function it_updates_the_sketch(): void
    {
        $sketch = Sketch::factory()->create();

        $data = [
            'name' => $this->faker->name(),
            'description' => $this->faker->sentence(15),
            'price' => $this->faker->randomFloat(2, 0, 9999),
        ];

        $response = $this->putJson(
            route('api.sketches.update', $sketch),
            $data
        );

        $data['id'] = $sketch->id;

        $this->assertDatabaseHas('sketches', $data);

        $response->assertOk()->assertJsonFragment($data);
    }

    /**
     * @test
     */
    public function it_deletes_the_sketch(): void
    {
        $sketch = Sketch::factory()->create();

        $response = $this->deleteJson(route('api.sketches.destroy', $sketch));

        $this->assertModelMissing($sketch);

        $response->assertNoContent();
    }
}
