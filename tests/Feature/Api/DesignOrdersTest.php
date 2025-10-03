<?php

namespace Tests\Feature\Api;

use App\Models\User;
use App\Models\Order;
use App\Models\Design;

use Tests\TestCase;
use Laravel\Sanctum\Sanctum;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Foundation\Testing\RefreshDatabase;

class DesignOrdersTest extends TestCase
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
    public function it_gets_design_orders(): void
    {
        $design = Design::factory()->create();
        $orders = Order::factory()
            ->count(2)
            ->create([
                'design_id' => $design->id,
            ]);

        $response = $this->getJson(route('api.designs.orders.index', $design));

        $response->assertOk()->assertSee($orders[0]->location);
    }

    /**
     * @test
     */
    public function it_stores_the_design_orders(): void
    {
        $design = Design::factory()->create();
        $data = Order::factory()
            ->make([
                'design_id' => $design->id,
            ])
            ->toArray();

        $response = $this->postJson(
            route('api.designs.orders.store', $design),
            $data
        );

        $this->assertDatabaseHas('orders', $data);

        $response->assertStatus(201)->assertJsonFragment($data);

        $order = Order::latest('id')->first();

        $this->assertEquals($design->id, $order->design_id);
    }
}
