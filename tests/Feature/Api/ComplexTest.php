<?php

namespace Tests\Feature\Api;

use App\Models\User;
use App\Models\Complex;

use App\Models\Build;

use Tests\TestCase;
use Laravel\Sanctum\Sanctum;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Foundation\Testing\RefreshDatabase;

class ComplexTest extends TestCase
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
    public function it_gets_complexes_list(): void
    {
        $complexes = Complex::factory()
            ->count(5)
            ->create();

        $response = $this->getJson(route('api.complexes.index'));

        $response->assertOk()->assertSee($complexes[0]->id);
    }

    /**
     * @test
     */
    public function it_stores_the_complex(): void
    {
        $data = Complex::factory()
            ->make()
            ->toArray();

        $response = $this->postJson(route('api.complexes.store'), $data);

        $this->assertDatabaseHas('complexes', $data);

        $response->assertStatus(201)->assertJsonFragment($data);
    }

    /**
     * @test
     */
    public function it_updates_the_complex(): void
    {
        $complex = Complex::factory()->create();

        $build = Build::factory()->create();

        $data = [
            'floorcount' => $this->faker->randomNumber(0),
            'departmentcount' => $this->faker->randomNumber(0),
            'build_id' => $build->id,
        ];

        $response = $this->putJson(
            route('api.complexes.update', $complex),
            $data
        );

        $data['id'] = $complex->id;

        $this->assertDatabaseHas('complexes', $data);

        $response->assertOk()->assertJsonFragment($data);
    }

    /**
     * @test
     */
    public function it_deletes_the_complex(): void
    {
        $complex = Complex::factory()->create();

        $response = $this->deleteJson(route('api.complexes.destroy', $complex));

        $this->assertModelMissing($complex);

        $response->assertNoContent();
    }
}
