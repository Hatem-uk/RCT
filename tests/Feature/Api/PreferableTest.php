<?php

namespace Tests\Feature\Api;

use App\Models\User;
use App\Models\Preferable;

use Tests\TestCase;
use Laravel\Sanctum\Sanctum;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Foundation\Testing\RefreshDatabase;

class PreferableTest extends TestCase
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
    public function it_gets_preferables_list(): void
    {
        $preferables = Preferable::factory()
            ->count(5)
            ->create();

        $response = $this->getJson(route('api.preferables.index'));

        $response->assertOk()->assertSee($preferables[0]->file);
    }

    /**
     * @test
     */
    public function it_stores_the_preferable(): void
    {
        $data = Preferable::factory()
            ->make()
            ->toArray();

        $response = $this->postJson(route('api.preferables.store'), $data);

        $this->assertDatabaseHas('preferables', $data);

        $response->assertStatus(201)->assertJsonFragment($data);
    }

    /**
     * @test
     */
    public function it_updates_the_preferable(): void
    {
        $preferable = Preferable::factory()->create();

        $data = [
            'description' => $this->faker->sentence(15),
        ];

        $response = $this->putJson(
            route('api.preferables.update', $preferable),
            $data
        );

        $data['id'] = $preferable->id;

        $this->assertDatabaseHas('preferables', $data);

        $response->assertOk()->assertJsonFragment($data);
    }

    /**
     * @test
     */
    public function it_deletes_the_preferable(): void
    {
        $preferable = Preferable::factory()->create();

        $response = $this->deleteJson(
            route('api.preferables.destroy', $preferable)
        );

        $this->assertModelMissing($preferable);

        $response->assertNoContent();
    }
}
