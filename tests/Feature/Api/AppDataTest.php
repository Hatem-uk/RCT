<?php

namespace Tests\Feature\Api;

use App\Models\User;
use App\Models\AppData;

use Tests\TestCase;
use Laravel\Sanctum\Sanctum;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Foundation\Testing\RefreshDatabase;

class AppDataTest extends TestCase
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
    public function it_gets_all_app_data_list(): void
    {
        $allAppData = AppData::factory()
            ->count(5)
            ->create();

        $response = $this->getJson(route('api.all-app-data.index'));

        $response->assertOk()->assertSee($allAppData[0]->name);
    }

    /**
     * @test
     */
    public function it_stores_the_app_data(): void
    {
        $data = AppData::factory()
            ->make()
            ->toArray();

        $response = $this->postJson(route('api.all-app-data.store'), $data);

        $this->assertDatabaseHas('app_data', $data);

        $response->assertStatus(201)->assertJsonFragment($data);
    }

    /**
     * @test
     */
    public function it_updates_the_app_data(): void
    {
        $appData = AppData::factory()->create();

        $data = [
            'name' => $this->faker->name(),
            'terms' => $this->faker->text(),
        ];

        $response = $this->putJson(
            route('api.all-app-data.update', $appData),
            $data
        );

        $data['id'] = $appData->id;

        $this->assertDatabaseHas('app_data', $data);

        $response->assertOk()->assertJsonFragment($data);
    }

    /**
     * @test
     */
    public function it_deletes_the_app_data(): void
    {
        $appData = AppData::factory()->create();

        $response = $this->deleteJson(
            route('api.all-app-data.destroy', $appData)
        );

        $this->assertModelMissing($appData);

        $response->assertNoContent();
    }
}
