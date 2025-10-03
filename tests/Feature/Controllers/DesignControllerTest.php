<?php

namespace Tests\Feature\Controllers;

use App\Models\User;
use App\Models\Design;

use Tests\TestCase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Foundation\Testing\RefreshDatabase;

class DesignControllerTest extends TestCase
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
    public function it_displays_index_view_with_designs(): void
    {
        $designs = Design::factory()
            ->count(5)
            ->create();

        $response = $this->get(route('designs.index'));

        $response
            ->assertOk()
            ->assertViewIs('app.designs.index')
            ->assertViewHas('designs');
    }

    /**
     * @test
     */
    public function it_displays_create_view_for_design(): void
    {
        $response = $this->get(route('designs.create'));

        $response->assertOk()->assertViewIs('app.designs.create');
    }

    /**
     * @test
     */
    public function it_stores_the_design(): void
    {
        $data = Design::factory()
            ->make()
            ->toArray();

        $response = $this->post(route('designs.store'), $data);

        $this->assertDatabaseHas('designs', $data);

        $design = Design::latest('id')->first();

        $response->assertRedirect(route('designs.edit', $design));
    }

    /**
     * @test
     */
    public function it_displays_show_view_for_design(): void
    {
        $design = Design::factory()->create();

        $response = $this->get(route('designs.show', $design));

        $response
            ->assertOk()
            ->assertViewIs('app.designs.show')
            ->assertViewHas('design');
    }

    /**
     * @test
     */
    public function it_displays_edit_view_for_design(): void
    {
        $design = Design::factory()->create();

        $response = $this->get(route('designs.edit', $design));

        $response
            ->assertOk()
            ->assertViewIs('app.designs.edit')
            ->assertViewHas('design');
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

        $response = $this->put(route('designs.update', $design), $data);

        $data['id'] = $design->id;

        $this->assertDatabaseHas('designs', $data);

        $response->assertRedirect(route('designs.edit', $design));
    }

    /**
     * @test
     */
    public function it_deletes_the_design(): void
    {
        $design = Design::factory()->create();

        $response = $this->delete(route('designs.destroy', $design));

        $response->assertRedirect(route('designs.index'));

        $this->assertModelMissing($design);
    }
}
