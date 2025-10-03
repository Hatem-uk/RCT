<?php

namespace Tests\Feature\Controllers;

use App\Models\User;
use App\Models\AppData;

use Tests\TestCase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Foundation\Testing\RefreshDatabase;

class AppDataControllerTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    protected function setUp(): void
    {
        parent::setUp();

        $this->actingAs(
            User::factory()->create(['email' => 'admin@admin.com'])
        );

        $this->seed(\Database\Seeders\PermissionsSeeder::class);

        $this->withoutExceptionHandling();
    }

    /**
     * @test
     */
    public function it_displays_index_view_with_all_app_data(): void
    {
        $allAppData = AppData::factory()
            ->count(5)
            ->create();

        $response = $this->get(route('all-app-data.index'));

        $response
            ->assertOk()
            ->assertViewIs('app.all_app_data.index')
            ->assertViewHas('allAppData');
    }

    /**
     * @test
     */
    public function it_displays_create_view_for_app_data(): void
    {
        $response = $this->get(route('all-app-data.create'));

        $response->assertOk()->assertViewIs('app.all_app_data.create');
    }

    /**
     * @test
     */
    public function it_stores_the_app_data(): void
    {
        $data = AppData::factory()
            ->make()
            ->toArray();

        $response = $this->post(route('all-app-data.store'), $data);

        $this->assertDatabaseHas('app_data', $data);

        $appData = AppData::latest('id')->first();

        $response->assertRedirect(route('all-app-data.edit', $appData));
    }

    /**
     * @test
     */
    public function it_displays_show_view_for_app_data(): void
    {
        $appData = AppData::factory()->create();

        $response = $this->get(route('all-app-data.show', $appData));

        $response
            ->assertOk()
            ->assertViewIs('app.all_app_data.show')
            ->assertViewHas('appData');
    }

    /**
     * @test
     */
    public function it_displays_edit_view_for_app_data(): void
    {
        $appData = AppData::factory()->create();

        $response = $this->get(route('all-app-data.edit', $appData));

        $response
            ->assertOk()
            ->assertViewIs('app.all_app_data.edit')
            ->assertViewHas('appData');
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

        $response = $this->put(route('all-app-data.update', $appData), $data);

        $data['id'] = $appData->id;

        $this->assertDatabaseHas('app_data', $data);

        $response->assertRedirect(route('all-app-data.edit', $appData));
    }

    /**
     * @test
     */
    public function it_deletes_the_app_data(): void
    {
        $appData = AppData::factory()->create();

        $response = $this->delete(route('all-app-data.destroy', $appData));

        $response->assertRedirect(route('all-app-data.index'));

        $this->assertModelMissing($appData);
    }
}
