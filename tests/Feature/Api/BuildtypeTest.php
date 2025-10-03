<?php

namespace Tests\Feature\Api;

use App\Models\User;
use App\Models\Buildtype;

use Tests\TestCase;
use Laravel\Sanctum\Sanctum;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Foundation\Testing\RefreshDatabase;

class BuildtypeTest extends TestCase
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
    public function it_gets_buildtypes_list(): void
    {
        $buildtypes = Buildtype::factory()
            ->count(5)
            ->create();

        $response = $this->getJson(route('api.buildtypes.index'));

        $response->assertOk()->assertSee($buildtypes[0]->name);
    }

    /**
     * @test
     */
    public function it_stores_the_buildtype(): void
    {
        $data = Buildtype::factory()
            ->make()
            ->toArray();

        $response = $this->postJson(route('api.buildtypes.store'), $data);

        $this->assertDatabaseHas('buildtypes', $data);

        $response->assertStatus(201)->assertJsonFragment($data);
    }

    /**
     * @test
     */
    public function it_updates_the_buildtype(): void
    {
        $buildtype = Buildtype::factory()->create();

        $data = [
            'name' => $this->faker->name(),
            'price' => $this->faker->randomFloat(2, 0, 9999),
        ];

        $response = $this->putJson(
            route('api.buildtypes.update', $buildtype),
            $data
        );

        $data['id'] = $buildtype->id;

        $this->assertDatabaseHas('buildtypes', $data);

        $response->assertOk()->assertJsonFragment($data);
    }

    /**
     * @test
     */
    public function it_deletes_the_buildtype(): void
    {
        $buildtype = Buildtype::factory()->create();

        $response = $this->deleteJson(
            route('api.buildtypes.destroy', $buildtype)
        );

        $this->assertModelMissing($buildtype);

        $response->assertNoContent();
    }
}
