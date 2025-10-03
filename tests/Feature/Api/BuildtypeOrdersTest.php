<?php

namespace Tests\Feature\Api;

use App\Models\User;
use App\Models\Order;
use App\Models\Buildtype;

use Tests\TestCase;
use Laravel\Sanctum\Sanctum;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Foundation\Testing\RefreshDatabase;

class BuildtypeOrdersTest extends TestCase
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
    public function it_gets_buildtype_orders(): void
    {
        $buildtype = Buildtype::factory()->create();
        $orders = Order::factory()
            ->count(2)
            ->create([
                'buildtype_id' => $buildtype->id,
            ]);

        $response = $this->getJson(
            route('api.buildtypes.orders.index', $buildtype)
        );

        $response->assertOk()->assertSee($orders[0]->location);
    }

    /**
     * @test
     */
    public function it_stores_the_buildtype_orders(): void
    {
        $buildtype = Buildtype::factory()->create();
        $data = Order::factory()
            ->make([
                'buildtype_id' => $buildtype->id,
            ])
            ->toArray();

        $response = $this->postJson(
            route('api.buildtypes.orders.store', $buildtype),
            $data
        );

        $this->assertDatabaseHas('orders', $data);

        $response->assertStatus(201)->assertJsonFragment($data);

        $order = Order::latest('id')->first();

        $this->assertEquals($buildtype->id, $order->buildtype_id);
    }
}
