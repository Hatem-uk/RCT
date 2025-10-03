<?php

namespace Tests\Feature\Api;

use App\Models\User;
use App\Models\Order;
use App\Models\Sketch;

use Tests\TestCase;
use Laravel\Sanctum\Sanctum;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Foundation\Testing\RefreshDatabase;

class SketchOrdersTest extends TestCase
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
    public function it_gets_sketch_orders(): void
    {
        $sketch = Sketch::factory()->create();
        $orders = Order::factory()
            ->count(2)
            ->create([
                'sketch_id' => $sketch->id,
            ]);

        $response = $this->getJson(route('api.sketches.orders.index', $sketch));

        $response->assertOk()->assertSee($orders[0]->location);
    }

    /**
     * @test
     */
    public function it_stores_the_sketch_orders(): void
    {
        $sketch = Sketch::factory()->create();
        $data = Order::factory()
            ->make([
                'sketch_id' => $sketch->id,
            ])
            ->toArray();

        $response = $this->postJson(
            route('api.sketches.orders.store', $sketch),
            $data
        );

        $this->assertDatabaseHas('orders', $data);

        $response->assertStatus(201)->assertJsonFragment($data);

        $order = Order::latest('id')->first();

        $this->assertEquals($sketch->id, $order->sketch_id);
    }
}
