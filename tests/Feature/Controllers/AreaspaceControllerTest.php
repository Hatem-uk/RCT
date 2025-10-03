<?php

namespace Tests\Feature\Controllers;

use App\Models\User;
use App\Models\Areaspace;

use Tests\TestCase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Foundation\Testing\RefreshDatabase;

class AreaspaceControllerTest extends TestCase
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
    public function it_displays_index_view_with_areaspaces(): void
    {
        $areaspaces = Areaspace::factory()
            ->count(5)
            ->create();

        $response = $this->get(route('areaspaces.index'));

        $response
            ->assertOk()
            ->assertViewIs('app.areaspaces.index')
            ->assertViewHas('areaspaces');
    }

    /**
     * @test
     */
    public function it_displays_create_view_for_areaspace(): void
    {
        $response = $this->get(route('areaspaces.create'));

        $response->assertOk()->assertViewIs('app.areaspaces.create');
    }

    /**
     * @test
     */
    public function it_stores_the_areaspace(): void
    {
        $data = Areaspace::factory()
            ->make()
            ->toArray();

        $response = $this->post(route('areaspaces.store'), $data);

        $this->assertDatabaseHas('areaspaces', $data);

        $areaspace = Areaspace::latest('id')->first();

        $response->assertRedirect(route('areaspaces.edit', $areaspace));
    }

    /**
     * @test
     */
    public function it_displays_show_view_for_areaspace(): void
    {
        $areaspace = Areaspace::factory()->create();

        $response = $this->get(route('areaspaces.show', $areaspace));

        $response
            ->assertOk()
            ->assertViewIs('app.areaspaces.show')
            ->assertViewHas('areaspace');
    }

    /**
     * @test
     */
    public function it_displays_edit_view_for_areaspace(): void
    {
        $areaspace = Areaspace::factory()->create();

        $response = $this->get(route('areaspaces.edit', $areaspace));

        $response
            ->assertOk()
            ->assertViewIs('app.areaspaces.edit')
            ->assertViewHas('areaspace');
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

        $response = $this->put(route('areaspaces.update', $areaspace), $data);

        $data['id'] = $areaspace->id;

        $this->assertDatabaseHas('areaspaces', $data);

        $response->assertRedirect(route('areaspaces.edit', $areaspace));
    }

    /**
     * @test
     */
    public function it_deletes_the_areaspace(): void
    {
        $areaspace = Areaspace::factory()->create();

        $response = $this->delete(route('areaspaces.destroy', $areaspace));

        $response->assertRedirect(route('areaspaces.index'));

        $this->assertModelMissing($areaspace);
    }
}
