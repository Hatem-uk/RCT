<?php

namespace Tests\Feature\Controllers;

use App\Models\User;
use App\Models\Preferable;

use Tests\TestCase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Foundation\Testing\RefreshDatabase;

class PreferableControllerTest extends TestCase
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
    public function it_displays_index_view_with_preferables(): void
    {
        $preferables = Preferable::factory()
            ->count(5)
            ->create();

        $response = $this->get(route('preferables.index'));

        $response
            ->assertOk()
            ->assertViewIs('app.preferables.index')
            ->assertViewHas('preferables');
    }

    /**
     * @test
     */
    public function it_displays_create_view_for_preferable(): void
    {
        $response = $this->get(route('preferables.create'));

        $response->assertOk()->assertViewIs('app.preferables.create');
    }

    /**
     * @test
     */
    public function it_stores_the_preferable(): void
    {
        $data = Preferable::factory()
            ->make()
            ->toArray();

        $response = $this->post(route('preferables.store'), $data);

        $this->assertDatabaseHas('preferables', $data);

        $preferable = Preferable::latest('id')->first();

        $response->assertRedirect(route('preferables.edit', $preferable));
    }

    /**
     * @test
     */
    public function it_displays_show_view_for_preferable(): void
    {
        $preferable = Preferable::factory()->create();

        $response = $this->get(route('preferables.show', $preferable));

        $response
            ->assertOk()
            ->assertViewIs('app.preferables.show')
            ->assertViewHas('preferable');
    }

    /**
     * @test
     */
    public function it_displays_edit_view_for_preferable(): void
    {
        $preferable = Preferable::factory()->create();

        $response = $this->get(route('preferables.edit', $preferable));

        $response
            ->assertOk()
            ->assertViewIs('app.preferables.edit')
            ->assertViewHas('preferable');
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

        $response = $this->put(route('preferables.update', $preferable), $data);

        $data['id'] = $preferable->id;

        $this->assertDatabaseHas('preferables', $data);

        $response->assertRedirect(route('preferables.edit', $preferable));
    }

    /**
     * @test
     */
    public function it_deletes_the_preferable(): void
    {
        $preferable = Preferable::factory()->create();

        $response = $this->delete(route('preferables.destroy', $preferable));

        $response->assertRedirect(route('preferables.index'));

        $this->assertModelMissing($preferable);
    }
}
