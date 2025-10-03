<?php

namespace Tests\Feature\Api;

use App\Models\User;
use App\Models\Order;
use App\Models\Receipt;

use Tests\TestCase;
use Laravel\Sanctum\Sanctum;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Foundation\Testing\RefreshDatabase;

class ReceiptOrdersTest extends TestCase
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
    public function it_gets_receipt_orders(): void
    {
        $receipt = Receipt::factory()->create();
        $orders = Order::factory()
            ->count(2)
            ->create([
                'receipt_id' => $receipt->id,
            ]);

        $response = $this->getJson(
            route('api.receipts.orders.index', $receipt)
        );

        $response->assertOk()->assertSee($orders[0]->location);
    }

    /**
     * @test
     */
    public function it_stores_the_receipt_orders(): void
    {
        $receipt = Receipt::factory()->create();
        $data = Order::factory()
            ->make([
                'receipt_id' => $receipt->id,
            ])
            ->toArray();

        $response = $this->postJson(
            route('api.receipts.orders.store', $receipt),
            $data
        );

        $this->assertDatabaseHas('orders', $data);

        $response->assertStatus(201)->assertJsonFragment($data);

        $order = Order::latest('id')->first();

        $this->assertEquals($receipt->id, $order->receipt_id);
    }
}
