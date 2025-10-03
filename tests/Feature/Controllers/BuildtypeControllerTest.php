<?php

namespace Tests\Feature\Controllers;

use App\Models\User;
use App\Models\Buildtype;

use Tests\TestCase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Foundation\Testing\RefreshDatabase;

class BuildtypeControllerTest extends TestCase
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
    public function it_displays_index_view_with_buildtypes(): void
    {
        $buildtypes = Buildtype::factory()
            ->count(5)
            ->create();

        $response = $this->get(route('buildtypes.index'));

        $response
            ->assertOk()
            ->assertViewIs('app.buildtypes.index')
            ->assertViewHas('buildtypes');
    }

    /**
     * @test
     */
    public function it_displays_create_view_for_buildtype(): void
    {
        $response = $this->get(route('buildtypes.create'));

        $response->assertOk()->assertViewIs('app.buildtypes.create');
    }

    /**
     * @test
     */
    public function it_stores_the_buildtype(): void
    {
        $data = Buildtype::factory()
            ->make()
            ->toArray();

        $response = $this->post(route('buildtypes.store'), $data);

        $this->assertDatabaseHas('buildtypes', $data);

        $buildtype = Buildtype::latest('id')->first();

        $response->assertRedirect(route('buildtypes.edit', $buildtype));
    }

    /**
     * @test
     */
    public function it_displays_show_view_for_buildtype(): void
    {
        $buildtype = Buildtype::factory()->create();

        $response = $this->get(route('buildtypes.show', $buildtype));

        $response
            ->assertOk()
            ->assertViewIs('app.buildtypes.show')
            ->assertViewHas('buildtype');
    }

    /**
     * @test
     */
    public function it_displays_edit_view_for_buildtype(): void
    {
        $buildtype = Buildtype::factory()->create();

        $response = $this->get(route('buildtypes.edit', $buildtype));

        $response
            ->assertOk()
            ->assertViewIs('app.buildtypes.edit')
            ->assertViewHas('buildtype');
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

        $response = $this->put(route('buildtypes.update', $buildtype), $data);

        $data['id'] = $buildtype->id;

        $this->assertDatabaseHas('buildtypes', $data);

        $response->assertRedirect(route('buildtypes.edit', $buildtype));
    }

    /**
     * @test
     */
    public function it_deletes_the_buildtype(): void
    {
        $buildtype = Buildtype::factory()->create();

        $response = $this->delete(route('buildtypes.destroy', $buildtype));

        $response->assertRedirect(route('buildtypes.index'));

        $this->assertModelMissing($buildtype);
    }
}
