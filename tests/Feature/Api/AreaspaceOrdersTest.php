<?php

namespace Tests\Feature\Api;

use App\Models\User;
use App\Models\Order;
use App\Models\Areaspace;

use Tests\TestCase;
use Laravel\Sanctum\Sanctum;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Foundation\Testing\RefreshDatabase;

class AreaspaceOrdersTest extends TestCase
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
    public function it_gets_areaspace_orders(): void
    {
        $areaspace = Areaspace::factory()->create();
        $orders = Order::factory()
            ->count(2)
            ->create([
                'areaspace_id' => $areaspace->id,
            ]);

        $response = $this->getJson(
            route('api.areaspaces.orders.index', $areaspace)
        );

        $response->assertOk()->assertSee($orders[0]->location);
    }

    /**
     * @test
     */
    public function it_stores_the_areaspace_orders(): void
    {
        $areaspace = Areaspace::factory()->create();
        $data = Order::factory()
            ->make([
                'areaspace_id' => $areaspace->id,
            ])
            ->toArray();

        $response = $this->postJson(
            route('api.areaspaces.orders.store', $areaspace),
            $data
        );

        $this->assertDatabaseHas('orders', $data);

        $response->assertStatus(201)->assertJsonFragment($data);

        $order = Order::latest('id')->first();

        $this->assertEquals($areaspace->id, $order->areaspace_id);
    }
}
