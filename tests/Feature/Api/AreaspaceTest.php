<?php

namespace Tests\Feature\Api;

use App\Models\User;
use App\Models\Areaspace;

use Tests\TestCase;
use Laravel\Sanctum\Sanctum;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Foundation\Testing\RefreshDatabase;

class AreaspaceTest extends TestCase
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
    public function it_gets_areaspaces_list(): void
    {
        $areaspaces = Areaspace::factory()
            ->count(5)
            ->create();

        $response = $this->getJson(route('api.areaspaces.index'));

        $response->assertOk()->assertSee($areaspaces[0]->id);
    }

    /**
     * @test
     */
    public function it_stores_the_areaspace(): void
    {
        $data = Areaspace::factory()
            ->make()
            ->toArray();

        $response = $this->postJson(route('api.areaspaces.store'), $data);

        $this->assertDatabaseHas('areaspaces', $data);

        $response->assertStatus(201)->assertJsonFragment($data);
    }

    /**
     * @test
     */
    public function it_updates_the_areaspace(): void
    {
        $areaspace = Areaspace::factory()->create();

        $data = [
            'size' => $this->faker->randomFloat(2, 0, 9999),
            'price' => $this->faker->randomFloat(2, 0, 9999),
        ];

        $response = $this->putJson(
            route('api.areaspaces.update', $areaspace),
            $data
        );

        $data['id'] = $areaspace->id;

        $this->assertDatabaseHas('areaspaces', $data);

        $response->assertOk()->assertJsonFragment($data);
    }

    /**
     * @test
     */
    public function it_deletes_the_areaspace(): void
    {
        $areaspace = Areaspace::factory()->create();

        $response = $this->deleteJson(
            route('api.areaspaces.destroy', $areaspace)
        );

        $this->assertModelMissing($areaspace);

        $response->assertNoContent();
    }
}
