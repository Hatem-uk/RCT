<?php

namespace Tests\Feature\Api;

use App\Models\User;
use App\Models\Terms;

use Tests\TestCase;
use Laravel\Sanctum\Sanctum;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Foundation\Testing\RefreshDatabase;

class TermsTest extends TestCase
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
    public function it_gets_all_terms_list(): void
    {
        $allTerms = Terms::factory()
            ->count(5)
            ->create();

        $response = $this->getJson(route('api.all-terms.index'));

        $response->assertOk()->assertSee($allTerms[0]->id);
    }

    /**
     * @test
     */
    public function it_stores_the_terms(): void
    {
        $data = Terms::factory()
            ->make()
            ->toArray();

        $response = $this->postJson(route('api.all-terms.store'), $data);

        $this->assertDatabaseHas('terms', $data);

        $response->assertStatus(201)->assertJsonFragment($data);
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

        $response = $this->putJson(
            route('api.all-terms.update', $terms),
            $data
        );

        $data['id'] = $terms->id;

        $this->assertDatabaseHas('terms', $data);

        $response->assertOk()->assertJsonFragment($data);
    }

    /**
     * @test
     */
    public function it_deletes_the_terms(): void
    {
        $terms = Terms::factory()->create();

        $response = $this->deleteJson(route('api.all-terms.destroy', $terms));

        $this->assertModelMissing($terms);

        $response->assertNoContent();
    }
}
