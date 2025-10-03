<?php

namespace Tests\Feature\Controllers;

use App\Models\User;
use App\Models\Build;

use Tests\TestCase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Foundation\Testing\RefreshDatabase;

class BuildControllerTest extends TestCase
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
    public function it_displays_index_view_with_builds(): void
    {
        $builds = Build::factory()
            ->count(5)
            ->create();

        $response = $this->get(route('builds.index'));

        $response
            ->assertOk()
            ->assertViewIs('app.builds.index')
            ->assertViewHas('builds');
    }

    /**
     * @test
     */
    public function it_displays_create_view_for_build(): void
    {
        $response = $this->get(route('builds.create'));

        $response->assertOk()->assertViewIs('app.builds.create');
    }

    /**
     * @test
     */
    public function it_stores_the_build(): void
    {
        $data = Build::factory()
            ->make()
            ->toArray();

        $response = $this->post(route('builds.store'), $data);

        $this->assertDatabaseHas('builds', $data);

        $build = Build::latest('id')->first();

        $response->assertRedirect(route('builds.edit', $build));
    }

    /**
     * @test
     */
    public function it_displays_show_view_for_build(): void
    {
        $build = Build::factory()->create();

        $response = $this->get(route('builds.show', $build));

        $response
            ->assertOk()
            ->assertViewIs('app.builds.show')
            ->assertViewHas('build');
    }

    /**
     * @test
     */
    public function it_displays_edit_view_for_build(): void
    {
        $build = Build::factory()->create();

        $response = $this->get(route('builds.edit', $build));

        $response
            ->assertOk()
            ->assertViewIs('app.builds.edit')
            ->assertViewHas('build');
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

        $response = $this->put(route('builds.update', $build), $data);

        $data['id'] = $build->id;

        $this->assertDatabaseHas('builds', $data);

        $response->assertRedirect(route('builds.edit', $build));
    }

    /**
     * @test
     */
    public function it_deletes_the_build(): void
    {
        $build = Build::factory()->create();

        $response = $this->delete(route('builds.destroy', $build));

        $response->assertRedirect(route('builds.index'));

        $this->assertModelMissing($build);
    }
}
