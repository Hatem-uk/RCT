<?php

namespace Tests\Feature\Api;

use App\Models\User;
use App\Models\Build;
use App\Models\Order;

use Tests\TestCase;
use Laravel\Sanctum\Sanctum;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Foundation\Testing\RefreshDatabase;

class BuildOrdersTest extends TestCase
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
    public function it_gets_build_orders(): void
    {
        $build = Build::factory()->create();
        $orders = Order::factory()
            ->count(2)
            ->create([
                'build_id' => $build->id,
            ]);

        $response = $this->getJson(route('api.builds.orders.index', $build));

        $response->assertOk()->assertSee($orders[0]->location);
    }

    /**
     * @test
     */
    public function it_stores_the_build_orders(): void
    {
        $build = Build::factory()->create();
        $data = Order::factory()
            ->make([
                'build_id' => $build->id,
            ])
            ->toArray();

        $response = $this->postJson(
            route('api.builds.orders.store', $build),
            $data
        );

        $this->assertDatabaseHas('orders', $data);

        $response->assertStatus(201)->assertJsonFragment($data);

        $order = Order::latest('id')->first();

        $this->assertEquals($build->id, $order->build_id);
    }
}
