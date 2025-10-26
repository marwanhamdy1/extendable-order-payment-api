<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Order;
use App\Models\PaymentMethod;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PaymentTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $userData = $this->createUserWithToken();
        $this->user = $userData['user'];
        $this->token = $userData['token'];

        // Create payment methods
        PaymentMethod::factory()->create(['key' => 'paypal', 'name' => 'PayPal']);
        PaymentMethod::factory()->create(['key' => 'stripe', 'name' => 'Stripe']);
        PaymentMethod::factory()->create(['key' => 'paymob', 'name' => 'Paymob']);
    }

    /** @test */
    public function user_can_get_payment_methods()
    {
        // When: getting payment methods
        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->token
        ])->getJson('/api/payments/methods');

        // Then: check methods retrieved
        $response->assertStatus(200)
                ->assertJsonStructure([
                    'success',
                    'message',
                    'data' => [
                        '*' => [
                            'id',
                            'key',
                            'name',
                            'fee',
                            'is_active'
                        ]
                    ]
                ]);
    }

    /** @test */
    public function user_cannot_get_payment_methods_without_authentication()
    {
        // When: getting methods without auth
        $response = $this->getJson('/api/payments/methods');

        // Then: check unauthorized
        $response->assertStatus(401);
    }

    /** @test */
    public function user_can_make_payment()
    {
        // Given: confirmed order
        $order = Order::factory()->create([
            'user_id' => $this->user->id,
            'status' => 'confirmed',
            'total' => 100.00
        ]);

        // When: making payment
        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->token
        ])->postJson('/api/payments/make', [
            'order_id' => (string) $order->id,
            'payment_method' => 'paypal'
        ]);

        // Then: check payment processed
        $response->assertStatus(200)
                ->assertJsonStructure([
                    'success',
                    'message',
                    'data' => [
                        'success',
                        'transaction_id',
                        'gateway',
                        'order_id',
                        'amount',
                        'status'
                    ]
                ]);
    }

    /** @test */
    public function user_cannot_make_payment_for_nonexistent_order()
    {
        // When: making payment for non-existent order
        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->token
        ])->postJson('/api/payments/make', [
            'order_id' => '999',
            'payment_method' => 'paypal'
        ]);

        // Then: check order not found
        $response->assertStatus(422)
                ->assertJson([
                    'success' => false,
                    'message' => 'Validation failed',
                    'errors' => 'Order not found'
                ]);
    }

    /** @test */
    public function user_cannot_make_payment_with_invalid_method()
    {
        // Given: confirmed order
        $order = Order::factory()->create([
            'user_id' => $this->user->id,
            'status' => 'confirmed'
        ]);

        // When: making payment with invalid method
        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->token
        ])->postJson('/api/payments/make', [
            'order_id' => (string) $order->id,
            'payment_method' => 'invalid_method'
        ]);

        // Then: check method not found
        $response->assertStatus(422)
                ->assertJson([
                    'success' => false,
                    'message' => 'Validation failed',
                    'errors' => 'Payment method not found or not available'
                ]);
    }

    /** @test */
    public function user_can_handle_payment_callback()
    {
        // Given: existing payment
        $order = Order::factory()->create([
            'user_id' => $this->user->id,
            'status' => 'confirmed'
        ]);

        $payment = $order->payments()->create([
            'payment_id' => 'pay_123456',
            'user_id' => $this->user->id,
            'status' => 'pending',
            'method' => 'paypal',
            'amount' => 100.00
        ]);

        // When: handling callback
        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->token
        ])->postJson("/api/payments/callback/{$payment->payment_id}");

        // Then: check callback processed
        $response->assertStatus(200)
                ->assertJsonStructure([
                    'success',
                    'message',
                    'data' => [
                        'id',
                        'payment_id',
                        'order_id',
                        'status',
                        'method',
                        'amount'
                    ]
                ]);
    }

    /** @test */
    public function user_cannot_handle_callback_for_nonexistent_payment()
    {
        // When: handling callback for non-existent payment
        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->token
        ])->postJson('/api/payments/callback/nonexistent_payment');

        // Then: check payment not found
        $response->assertStatus(404)
                ->assertJson([
                    'success' => false,
                    'message' => 'Payment not found'
                ]);
    }

    /** @test */
    public function user_can_get_payments_by_order()
    {
        // Given: order with payments
        $order = Order::factory()->create([
            'user_id' => $this->user->id,
            'status' => 'confirmed'
        ]);

        $payment = $order->payments()->create([
            'payment_id' => 'pay_123456',
            'user_id' => $this->user->id,
            'status' => 'successful',
            'method' => 'paypal',
            'amount' => 100.00
        ]);

        // When: getting payments by order
        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->token
        ])->getJson("/api/payments/order/{$order->id}");

        // Then: check payments retrieved
        $response->assertStatus(200)
                ->assertJsonStructure([
                    'success',
                    'message',
                    'data' => [
                        '*' => [
                            'id',
                            'payment_id',
                            'order_id',
                            'status',
                            'method',
                            'amount'
                        ]
                    ]
                ]);
    }

    /** @test */
    public function user_cannot_make_payment_without_authentication()
    {
        // Given: order
        $order = Order::factory()->create([
            'user_id' => $this->user->id,
            'status' => 'confirmed'
        ]);

        // When: making payment without auth
        $response = $this->postJson('/api/payments/make', [
            'order_id' => $order->id,
            'payment_method' => 'paypal'
        ]);

        // Then: check unauthorized
        $response->assertStatus(401);
    }
}
