<?php

namespace Tests\Feature\Controllers;

use App\Models\User;
use App\Models\Complex;

use App\Models\Build;

use Tests\TestCase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Foundation\Testing\RefreshDatabase;

class ComplexControllerTest extends TestCase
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
    public function it_displays_index_view_with_complexes(): void
    {
        $complexes = Complex::factory()
            ->count(5)
            ->create();

        $response = $this->get(route('complexes.index'));

        $response
            ->assertOk()
            ->assertViewIs('app.complexes.index')
            ->assertViewHas('complexes');
    }

    /**
     * @test
     */
    public function it_displays_create_view_for_complex(): void
    {
        $response = $this->get(route('complexes.create'));

        $response->assertOk()->assertViewIs('app.complexes.create');
    }

    /**
     * @test
     */
    public function it_stores_the_complex(): void
    {
        $data = Complex::factory()
            ->make()
            ->toArray();

        $response = $this->post(route('complexes.store'), $data);

        $this->assertDatabaseHas('complexes', $data);

        $complex = Complex::latest('id')->first();

        $response->assertRedirect(route('complexes.edit', $complex));
    }

    /**
     * @test
     */
    public function it_displays_show_view_for_complex(): void
    {
        $complex = Complex::factory()->create();

        $response = $this->get(route('complexes.show', $complex));

        $response
            ->assertOk()
            ->assertViewIs('app.complexes.show')
            ->assertViewHas('complex');
    }

    /**
     * @test
     */
    public function it_displays_edit_view_for_complex(): void
    {
        $complex = Complex::factory()->create();

        $response = $this->get(route('complexes.edit', $complex));

        $response
            ->assertOk()
            ->assertViewIs('app.complexes.edit')
            ->assertViewHas('complex');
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

        $response = $this->put(route('complexes.update', $complex), $data);

        $data['id'] = $complex->id;

        $this->assertDatabaseHas('complexes', $data);

        $response->assertRedirect(route('complexes.edit', $complex));
    }

    /**
     * @test
     */
    public function it_deletes_the_complex(): void
    {
        $complex = Complex::factory()->create();

        $response = $this->delete(route('complexes.destroy', $complex));

        $response->assertRedirect(route('complexes.index'));

        $this->assertModelMissing($complex);
    }
}
