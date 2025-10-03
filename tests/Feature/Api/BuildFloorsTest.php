<?php

namespace Tests\Feature\Api;

use App\Models\User;
use App\Models\Build;
use App\Models\Floor;

use Tests\TestCase;
use Laravel\Sanctum\Sanctum;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Foundation\Testing\RefreshDatabase;

class BuildFloorsTest extends TestCase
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
    public function it_gets_build_floors(): void
    {
        $build = Build::factory()->create();
        $floors = Floor::factory()
            ->count(2)
            ->create([
                'build_id' => $build->id,
            ]);

        $response = $this->getJson(route('api.builds.floors.index', $build));

        $response->assertOk()->assertSee($floors[0]->name);
    }

    /**
     * @test
     */
    public function it_stores_the_build_floors(): void
    {
        $build = Build::factory()->create();
        $data = Floor::factory()
            ->make([
                'build_id' => $build->id,
            ])
            ->toArray();

        $response = $this->postJson(
            route('api.builds.floors.store', $build),
            $data
        );

        $this->assertDatabaseHas('floors', $data);

        $response->assertStatus(201)->assertJsonFragment($data);

        $floor = Floor::latest('id')->first();

        $this->assertEquals($build->id, $floor->build_id);
    }
}
