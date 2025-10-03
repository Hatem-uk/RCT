<?php

namespace Tests\Feature\Api;

use App\Models\User;
use App\Models\Receipt;

use Tests\TestCase;
use Laravel\Sanctum\Sanctum;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Foundation\Testing\RefreshDatabase;

class ReceiptTest extends TestCase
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
    public function it_gets_receipts_list(): void
    {
        $receipts = Receipt::factory()
            ->count(5)
            ->create();

        $response = $this->getJson(route('api.receipts.index'));

        $response->assertOk()->assertSee($receipts[0]->file);
    }

    /**
     * @test
     */
    public function it_stores_the_receipt(): void
    {
        $data = Receipt::factory()
            ->make()
            ->toArray();

        $response = $this->postJson(route('api.receipts.store'), $data);

        $this->assertDatabaseHas('receipts', $data);

        $response->assertStatus(201)->assertJsonFragment($data);
    }

    /**
     * @test
     */
    public function it_updates_the_receipt(): void
    {
        $receipt = Receipt::factory()->create();

        $data = [
            'description' => $this->faker->sentence(15),
        ];

        $response = $this->putJson(
            route('api.receipts.update', $receipt),
            $data
        );

        $data['id'] = $receipt->id;

        $this->assertDatabaseHas('receipts', $data);

        $response->assertOk()->assertJsonFragment($data);
    }

    /**
     * @test
     */
    public function it_deletes_the_receipt(): void
    {
        $receipt = Receipt::factory()->create();

        $response = $this->deleteJson(route('api.receipts.destroy', $receipt));

        $this->assertModelMissing($receipt);

        $response->assertNoContent();
    }
}
