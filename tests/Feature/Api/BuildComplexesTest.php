<?php

namespace Tests\Feature\Api;

use App\Models\User;
use App\Models\Build;
use App\Models\Complex;

use Tests\TestCase;
use Laravel\Sanctum\Sanctum;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Foundation\Testing\RefreshDatabase;

class BuildComplexesTest extends TestCase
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
    public function it_gets_build_complexes(): void
    {
        $build = Build::factory()->create();
        $complexes = Complex::factory()
            ->count(2)
            ->create([
                'build_id' => $build->id,
            ]);

        $response = $this->getJson(route('api.builds.complexes.index', $build));

        $response->assertOk()->assertSee($complexes[0]->id);
    }

    /**
     * @test
     */
    public function it_stores_the_build_complexes(): void
    {
        $build = Build::factory()->create();
        $data = Complex::factory()
            ->make([
                'build_id' => $build->id,
            ])
            ->toArray();

        $response = $this->postJson(
            route('api.builds.complexes.store', $build),
            $data
        );

        $this->assertDatabaseHas('complexes', $data);

        $response->assertStatus(201)->assertJsonFragment($data);

        $complex = Complex::latest('id')->first();

        $this->assertEquals($build->id, $complex->build_id);
    }
}
