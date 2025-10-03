<?php

namespace Tests\Feature\Api;

use App\Models\User;
use App\Models\Design;

use Tests\TestCase;
use Laravel\Sanctum\Sanctum;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Foundation\Testing\RefreshDatabase;

class DesignTest extends TestCase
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
    public function it_gets_designs_list(): void
    {
        $designs = Design::factory()
            ->count(5)
            ->create();

        $response = $this->getJson(route('api.designs.index'));

        $response->assertOk()->assertSee($designs[0]->name);
    }

    /**
     * @test
     */
    public function it_stores_the_design(): void
    {
        $data = Design::factory()
            ->make()
            ->toArray();

        $response = $this->postJson(route('api.designs.store'), $data);

        $this->assertDatabaseHas('designs', $data);

        $response->assertStatus(201)->assertJsonFragment($data);
    }

    /**
     * @test
     */
    public function it_updates_the_design(): void
    {
        $design = Design::factory()->create();

        $data = [
            'name' => $this->faker->name(),
            'description' => $this->faker->sentence(15),
            'price' => $this->faker->randomFloat(2, 0, 9999),
        ];

        $response = $this->putJson(route('api.designs.update', $design), $data);

        $data['id'] = $design->id;

        $this->assertDatabaseHas('designs', $data);

        $response->assertOk()->assertJsonFragment($data);
    }

    /**
     * @test
     */
    public function it_deletes_the_design(): void
    {
        $design = Design::factory()->create();

        $response = $this->deleteJson(route('api.designs.destroy', $design));

        $this->assertModelMissing($design);

        $response->assertNoContent();
    }
}
