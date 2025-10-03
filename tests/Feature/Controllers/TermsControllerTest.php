<?php

namespace Tests\Feature\Controllers;

use App\Models\User;
use App\Models\Terms;

use Tests\TestCase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Foundation\Testing\RefreshDatabase;

class TermsControllerTest extends TestCase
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
    public function it_displays_index_view_with_all_terms(): void
    {
        $allTerms = Terms::factory()
            ->count(5)
            ->create();

        $response = $this->get(route('all-terms.index'));

        $response
            ->assertOk()
            ->assertViewIs('app.all_terms.index')
            ->assertViewHas('allTerms');
    }

    /**
     * @test
     */
    public function it_displays_create_view_for_terms(): void
    {
        $response = $this->get(route('all-terms.create'));

        $response->assertOk()->assertViewIs('app.all_terms.create');
    }

    /**
     * @test
     */
    public function it_stores_the_terms(): void
    {
        $data = Terms::factory()
            ->make()
            ->toArray();

        $response = $this->post(route('all-terms.store'), $data);

        $this->assertDatabaseHas('terms', $data);

        $terms = Terms::latest('id')->first();

        $response->assertRedirect(route('all-terms.edit', $terms));
    }

    /**
     * @test
     */
    public function it_displays_show_view_for_terms(): void
    {
        $terms = Terms::factory()->create();

        $response = $this->get(route('all-terms.show', $terms));

        $response
            ->assertOk()
            ->assertViewIs('app.all_terms.show')
            ->assertViewHas('terms');
    }

    /**
     * @test
     */
    public function it_displays_edit_view_for_terms(): void
    {
        $terms = Terms::factory()->create();

        $response = $this->get(route('all-terms.edit', $terms));

        $response
            ->assertOk()
            ->assertViewIs('app.all_terms.edit')
            ->assertViewHas('terms');
    }

    /**
     * @test
     */
    public function it_updates_the_terms(): void
    {
        $terms = Terms::factory()->create();

        $data = [
            'terms' => $this->faker->text(),
        ];

        $response = $this->put(route('all-terms.update', $terms), $data);

        $data['id'] = $terms->id;

        $this->assertDatabaseHas('terms', $data);

        $response->assertRedirect(route('all-terms.edit', $terms));
    }

    /**
     * @test
     */
    public function it_deletes_the_terms(): void
    {
        $terms = Terms::factory()->create();

        $response = $this->delete(route('all-terms.destroy', $terms));

        $response->assertRedirect(route('all-terms.index'));

        $this->assertModelMissing($terms);
    }
}
