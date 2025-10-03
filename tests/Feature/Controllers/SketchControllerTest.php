<?php

namespace Tests\Feature\Controllers;

use App\Models\User;
use App\Models\Sketch;

use Tests\TestCase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Foundation\Testing\RefreshDatabase;

class SketchControllerTest extends TestCase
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
    public function it_displays_index_view_with_sketches(): void
    {
        $sketches = Sketch::factory()
            ->count(5)
            ->create();

        $response = $this->get(route('sketches.index'));

        $response
            ->assertOk()
            ->assertViewIs('app.sketches.index')
            ->assertViewHas('sketches');
    }

    /**
     * @test
     */
    public function it_displays_create_view_for_sketch(): void
    {
        $response = $this->get(route('sketches.create'));

        $response->assertOk()->assertViewIs('app.sketches.create');
    }

    /**
     * @test
     */
    public function it_stores_the_sketch(): void
    {
        $data = Sketch::factory()
            ->make()
            ->toArray();

        $response = $this->post(route('sketches.store'), $data);

        $this->assertDatabaseHas('sketches', $data);

        $sketch = Sketch::latest('id')->first();

        $response->assertRedirect(route('sketches.edit', $sketch));
    }

    /**
     * @test
     */
    public function it_displays_show_view_for_sketch(): void
    {
        $sketch = Sketch::factory()->create();

        $response = $this->get(route('sketches.show', $sketch));

        $response
            ->assertOk()
            ->assertViewIs('app.sketches.show')
            ->assertViewHas('sketch');
    }

    /**
     * @test
     */
    public function it_displays_edit_view_for_sketch(): void
    {
        $sketch = Sketch::factory()->create();

        $response = $this->get(route('sketches.edit', $sketch));

        $response
            ->assertOk()
            ->assertViewIs('app.sketches.edit')
            ->assertViewHas('sketch');
    }

    /**
     * @test
     */
    public function it_updates_the_sketch(): void
    {
        $sketch = Sketch::factory()->create();

        $data = [
            'name' => $this->faker->name(),
            'description' => $this->faker->sentence(15),
            'price' => $this->faker->randomFloat(2, 0, 9999),
        ];

        $response = $this->put(route('sketches.update', $sketch), $data);

        $data['id'] = $sketch->id;

        $this->assertDatabaseHas('sketches', $data);

        $response->assertRedirect(route('sketches.edit', $sketch));
    }

    /**
     * @test
     */
    public function it_deletes_the_sketch(): void
    {
        $sketch = Sketch::factory()->create();

        $response = $this->delete(route('sketches.destroy', $sketch));

        $response->assertRedirect(route('sketches.index'));

        $this->assertModelMissing($sketch);
    }
}
