<?php

namespace Tests\Feature\Api;

use App\Models\User;
use App\Models\Order;
use App\Models\Preferable;

use Tests\TestCase;
use Laravel\Sanctum\Sanctum;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Foundation\Testing\RefreshDatabase;

class PreferableOrdersTest extends TestCase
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
    public function it_gets_preferable_orders(): void
    {
        $preferable = Preferable::factory()->create();
        $orders = Order::factory()
            ->count(2)
            ->create([
                'preferable_id' => $preferable->id,
            ]);

        $response = $this->getJson(
            route('api.preferables.orders.index', $preferable)
        );

        $response->assertOk()->assertSee($orders[0]->location);
    }

    /**
     * @test
     */
    public function it_stores_the_preferable_orders(): void
    {
        $preferable = Preferable::factory()->create();
        $data = Order::factory()
            ->make([
                'preferable_id' => $preferable->id,
            ])
            ->toArray();

        $response = $this->postJson(
            route('api.preferables.orders.store', $preferable),
            $data
        );

        $this->assertDatabaseHas('orders', $data);

        $response->assertStatus(201)->assertJsonFragment($data);

        $order = Order::latest('id')->first();

        $this->assertEquals($preferable->id, $order->preferable_id);
    }
}
