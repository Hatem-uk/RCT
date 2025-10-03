<?php

namespace Tests\Feature\Api;

use App\Models\User;
use App\Models\Build;

use Tests\TestCase;
use Laravel\Sanctum\Sanctum;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Foundation\Testing\RefreshDatabase;

class BuildTest extends TestCase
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
    public function it_gets_builds_list(): void
    {
        $builds = Build::factory()
            ->count(5)
            ->create();

        $response = $this->getJson(route('api.builds.index'));

        $response->assertOk()->assertSee($builds[0]->name);
    }

    /**
     * @test
     */
    public function it_stores_the_build(): void
    {
        $data = Build::factory()
            ->make()
            ->toArray();

        $response = $this->postJson(route('api.builds.store'), $data);

        $this->assertDatabaseHas('builds', $data);

        $response->assertStatus(201)->assertJsonFragment($data);
    }

    /**
     * @test
     */
    public function it_updates_the_build(): void
    {
        $build = Build::factory()->create();

        $data = [
            'name' => $this->faker->name(),
            'price' => $this->faker->randomFloat(2, 0, 9999),
        ];

        $response = $this->putJson(route('api.builds.update', $build), $data);

        $data['id'] = $build->id;

        $this->assertDatabaseHas('builds', $data);

        $response->assertOk()->assertJsonFragment($data);
    }

    /**
     * @test
     */
    public function it_deletes_the_build(): void
    {
        $build = Build::factory()->create();

        $response = $this->deleteJson(route('api.builds.destroy', $build));

        $this->assertModelMissing($build);

        $response->assertNoContent();
    }
}
