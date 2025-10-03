<?php

namespace Tests\Feature\Api;

use App\Models\User;
use App\Models\Order;
use App\Models\Notification;

use Tests\TestCase;
use Laravel\Sanctum\Sanctum;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Foundation\Testing\RefreshDatabase;

class OrderNotificationsTest extends TestCase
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
    public function it_gets_order_notifications(): void
    {
        $order = Order::factory()->create();
        $notifications = Notification::factory()
            ->count(2)
            ->create([
                'order_id' => $order->id,
            ]);

        $response = $this->getJson(
            route('api.orders.notifications.index', $order)
        );

        $response->assertOk()->assertSee($notifications[0]->text);
    }

    /**
     * @test
     */
    public function it_stores_the_order_notifications(): void
    {
        $order = Order::factory()->create();
        $data = Notification::factory()
            ->make([
                'order_id' => $order->id,
            ])
            ->toArray();

        $response = $this->postJson(
            route('api.orders.notifications.store', $order),
            $data
        );

        $this->assertDatabaseHas('notifications', $data);

        $response->assertStatus(201)->assertJsonFragment($data);

        $notification = Notification::latest('id')->first();

        $this->assertEquals($order->id, $notification->order_id);
    }
}
