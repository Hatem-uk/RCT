<?php

namespace Tests\Feature\Api;

use App\Models\User;
use App\Models\Order;

use App\Models\Build;
use App\Models\Design;
use App\Models\Sketch;
use App\Models\Receipt;
use App\Models\Areaspace;
use App\Models\Buildtype;
use App\Models\Preferable;

use Tests\TestCase;
use Laravel\Sanctum\Sanctum;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Foundation\Testing\RefreshDatabase;

class OrderTest extends TestCase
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
    public function it_gets_orders_list(): void
    {
        $orders = Order::factory()
            ->count(5)
            ->create();

        $response = $this->getJson(route('api.orders.index'));

        $response->assertOk()->assertSee($orders[0]->location);
    }

    /**
     * @test
     */
    public function it_stores_the_order(): void
    {
        $data = Order::factory()
            ->make()
            ->toArray();

        $response = $this->postJson(route('api.orders.store'), $data);

        $this->assertDatabaseHas('orders', $data);

        $response->assertStatus(201)->assertJsonFragment($data);
    }

    /**
     * @test
     */
    public function it_updates_the_order(): void
    {
        $order = Order::factory()->create();

        $areaspace = Areaspace::factory()->create();
        $build = Build::factory()->create();
        $design = Design::factory()->create();
        $user = User::factory()->create();
        $sketch = Sketch::factory()->create();
        $preferable = Preferable::factory()->create();
        $receipt = Receipt::factory()->create();
        $buildtype = Buildtype::factory()->create();

        $data = [
            'cost' => $this->faker->randomNumber(1),
            'lat' => $this->faker->randomNumber(1),
            'long' => $this->faker->randomNumber(1),
            'location' => $this->faker->text(255),
            'status' => 'pending',
            'agreement' => 'pending',
            'number' => $this->faker->text(255),
            'areaspace_id' => $areaspace->id,
            'build_id' => $build->id,
            'design_id' => $design->id,
            'user_id' => $user->id,
            'sketch_id' => $sketch->id,
            'preferable_id' => $preferable->id,
            'receipt_id' => $receipt->id,
            'buildtype_id' => $buildtype->id,
        ];

        $response = $this->putJson(route('api.orders.update', $order), $data);

        $data['id'] = $order->id;

        $this->assertDatabaseHas('orders', $data);

        $response->assertOk()->assertJsonFragment($data);
    }

    /**
     * @test
     */
    public function it_deletes_the_order(): void
    {
        $order = Order::factory()->create();

        $response = $this->deleteJson(route('api.orders.destroy', $order));

        $this->assertModelMissing($order);

        $response->assertNoContent();
    }
}
