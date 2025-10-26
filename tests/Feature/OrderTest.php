<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Order;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrderTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $userData = $this->createUserWithToken();
        $this->user = $userData['user'];
        $this->token = $userData['token'];
    }

    /** @test */
    public function user_can_create_order()
    {
        // Given: order data
        $orderData = [
            'items' => [
                [
                    'product_name' => 'Product A',
                    'price' => 100.00,
                    'quantity' => 2
                ],
                [
                    'product_name' => 'Product B',
                    'price' => 50.00,
                    'quantity' => 1
                ]
            ],
            'notes' => 'Test order'
        ];

        // When: creating order
        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->token
        ])->postJson('/api/orders/create', $orderData);

        // Then: check order created
        $response->assertStatus(201)
                ->assertJsonStructure([
                    'success',
                    'message',
                    'data' => [
                        'order' => [
                            'id',
                            'user_id',
                            'total',
                            'status',
                            'notes',
                            'items'
                        ]
                    ]
                ]);

        $this->assertDatabaseHas('orders', [
            'user_id' => $this->user->id,
            'status' => 'pending'
        ]);
    }

    /** @test */
    public function user_cannot_create_order_without_authentication()
    {
        // Given: order data
        $orderData = [
            'items' => [
                [
                    'product_name' => 'Product A',
                    'price' => 100.00,
                    'quantity' => 2
                ]
            ],
            'notes' => 'Test order'
        ];

        // When: creating order without auth
        $response = $this->postJson('/api/orders/create', $orderData);

        // Then: check unauthorized
        $response->assertStatus(401);
    }

    /** @test */
    public function user_cannot_create_order_with_invalid_data()
    {
        // Given: invalid order data
        $orderData = [
            'items' => [
                [
                    'product_name' => 'Product A',
                    'price' => 'invalid-price',
                    'quantity' => -1
                ]
            ],
            'notes' => 'Test order'
        ];

        // When: creating order
        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->token
        ])->postJson('/api/orders/create', $orderData);

        // Then: check validation errors
        $response->assertStatus(422)
                ->assertJsonValidationErrors(['items.0.price', 'items.0.quantity']);
    }

    /** @test */
    public function user_can_get_order_by_id()
    {
        // Given: existing order
        $order = Order::factory()->create([
            'user_id' => $this->user->id,
            'total' => 150.00,
            'status' => 'pending'
        ]);

        // When: getting order
        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->token
        ])->getJson("/api/orders/{$order->id}");

        // Then: check order retrieved
        $response->assertStatus(200)
                ->assertJsonStructure([
                    'success',
                    'message',
                    'data' => [
                        'order' => [
                            'id',
                            'user_id',
                            'total',
                            'status'
                        ]
                    ]
                ]);
    }

    /** @test */
    public function user_cannot_get_nonexistent_order()
    {
        // When: getting non-existent order
        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->token
        ])->getJson('/api/orders/999');

        // Then: check not found
        $response->assertStatus(404);
    }

    /** @test */
    public function user_can_update_order()
    {
        // Given: existing order
        $order = Order::factory()->create([
            'user_id' => $this->user->id,
            'status' => 'pending'
        ]);

        // When: updating order
        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->token
        ])->putJson("/api/orders/{$order->id}", [
            'notes' => 'Updated notes',
            'status' => 'confirmed'
        ]);

        // Then: check order updated
        $response->assertStatus(200)
                ->assertJson([
                    'success' => true,
                    'message' => 'Order updated successfully'
                ]);

        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'status' => 'confirmed',
            'notes' => 'Updated notes'
        ]);
    }

    /** @test */
    public function user_cannot_update_confirmed_order()
    {
        // Given: confirmed order
        $order = Order::factory()->create([
            'user_id' => $this->user->id,
            'status' => 'confirmed'
        ]);

        // When: trying to update confirmed order
        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->token
        ])->putJson("/api/orders/{$order->id}", [
            'status' => 'pending'
        ]);

        // Then: check update failed
        $response->assertStatus(400)
                ->assertJson([
                    'success' => false,
                    'message' => 'Only pending orders can be modified'
                ]);
    }

    /** @test */
    public function user_can_list_orders()
    {
        // Given: existing orders
        Order::factory()->create([
            'user_id' => $this->user->id,
            'status' => 'pending'
        ]);
        Order::factory()->create([
            'user_id' => $this->user->id,
            'status' => 'confirmed'
        ]);

        // When: listing pending orders
        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->token
        ])->getJson('/api/orders/list/pending');

        // Then: check orders listed
        $response->assertStatus(200)
                ->assertJsonStructure([
                    'success',
                    'message',
                    'data' => [
                        'data' => [
                            '*' => [
                                'id',
                                'user_id',
                                'total',
                                'status'
                            ]
                        ]
                    ]
                ]);
    }

    /** @test */
    public function user_can_delete_pending_order()
    {
        // Given: pending order
        $order = Order::factory()->create([
            'user_id' => $this->user->id,
            'status' => 'pending'
        ]);

        // When: deleting order
        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->token
        ])->deleteJson("/api/orders/{$order->id}");

        // Then: check order deleted
        $response->assertStatus(200)
                ->assertJson([
                    'success' => true,
                    'message' => 'Order deleted successfully'
                ]);

        $this->assertDatabaseMissing('orders', [
            'id' => $order->id
        ]);
    }

    /** @test */
    public function user_cannot_delete_confirmed_order()
    {
        // Given: confirmed order
        $order = Order::factory()->create([
            'user_id' => $this->user->id,
            'status' => 'confirmed'
        ]);

        // When: trying to delete confirmed order
        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->token
        ])->deleteJson("/api/orders/{$order->id}");

        // Then: check delete failed
        $response->assertStatus(400)
                ->assertJson([
                    'success' => false,
                    'message' => 'Only pending orders can be deleted'
                ]);
    }
}