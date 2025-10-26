<?php

namespace Tests;

use App\Models\User;
use App\Models\Order;
use App\Models\Payment;
use App\Models\PaymentMethod;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    /**
     * Create a user and return it with token
     */
    protected function createUserWithToken($userData = [])
    {
        $user = User::factory()->create($userData);
        $token = auth()->login($user);

        return [
            'user' => $user,
            'token' => $token
        ];
    }

    /**
     * Create an authenticated user for testing
     */
    protected function actingAsUser($userData = [])
    {
        $user = User::factory()->create($userData);
        $this->actingAs($user);

        return $user;
    }

    /**
     * Create a user with JWT token for API testing
     */
    protected function actingAsUserWithToken($userData = [])
    {
        $user = User::factory()->create($userData);
        $token = auth()->login($user);

        $this->withHeaders([
            'Authorization' => 'Bearer ' . $token
        ]);

        return [
            'user' => $user,
            'token' => $token
        ];
    }

    /**
     * Create a complete order with items
     */
    protected function createOrderWithItems($userId, $orderData = [], $itemsData = [])
    {
        $order = Order::factory()->create(array_merge([
            'user_id' => $userId,
            'status' => 'pending'
        ], $orderData));

        // Create default items if none provided
        if (empty($itemsData)) {
            $itemsData = [
                [
                    'product_name' => 'Test Product 1',
                    'price' => 100.00,
                    'quantity' => 2,
                    'subtotal' => 200.00
                ],
                [
                    'product_name' => 'Test Product 2',
                    'price' => 50.00,
                    'quantity' => 1,
                    'subtotal' => 50.00
                ]
            ];
        }

        foreach ($itemsData as $itemData) {
            $order->orderItems()->create($itemData);
        }

        // Recalculate total
        $order->recalculateTotal();

        return $order;
    }

    /**
     * Create payment methods for testing
     */
    protected function createPaymentMethods()
    {
        PaymentMethod::factory()->create([
            'key' => 'paypal',
            'name' => 'PayPal',
            'fee' => 2.90,
            'is_active' => true
        ]);

        PaymentMethod::factory()->create([
            'key' => 'stripe',
            'name' => 'Stripe',
            'fee' => 2.90,
            'is_active' => true
        ]);

        PaymentMethod::factory()->create([
            'key' => 'paymob',
            'name' => 'Paymob',
            'fee' => 2.50,
            'is_active' => true
        ]);
    }

    /**
     * Create a payment for testing
     */
    protected function createPayment($orderId, $userId, $paymentData = [])
    {
        return Payment::factory()->create(array_merge([
            'order_id' => $orderId,
            'user_id' => $userId,
            'status' => 'successful',
            'method' => 'paypal',
            'amount' => 100.00
        ], $paymentData));
    }

    /**
     * Assert JSON response structure for API success
     */
    protected function assertApiSuccess($response, $expectedDataStructure = [])
    {
        $response->assertStatus(200)
                ->assertJsonStructure([
                    'success',
                    'message',
                    'data' => $expectedDataStructure
                ])
                ->assertJson([
                    'success' => true
                ]);
    }

    /**
     * Assert JSON response structure for API error
     */
    protected function assertApiError($response, $statusCode = 400, $expectedMessage = null)
    {
        $response->assertStatus($statusCode)
                ->assertJsonStructure([
                    'success',
                    'message',
                    'data',
                    'errors'
                ])
                ->assertJson([
                    'success' => false
                ]);

        if ($expectedMessage) {
            $response->assertJson([
                'message' => $expectedMessage
            ]);
        }
    }

    /**
     * Assert validation errors in API response
     */
    protected function assertValidationErrors($response, $expectedErrors = [])
    {
        $response->assertStatus(422)
                ->assertJsonStructure([
                    'success',
                    'message',
                    'data',
                    'errors'
                ])
                ->assertJson([
                    'success' => false,
                    'message' => 'Validation failed'
                ]);

        foreach ($expectedErrors as $error) {
            $response->assertJsonValidationErrors($error);
        }
    }

    /**
     * Get valid user registration data
     */
    protected function getValidUserData($overrides = [])
    {
        return array_merge([
            'first_name' => 'Ahmed',
            'last_name' => 'Mohamed',
            'email' => 'ahmed@gmail.com',
            'phone' => '01234567890',
            'password' => 'password123'
        ], $overrides);
    }

    /**
     * Get valid order creation data
     */
    protected function getValidOrderData($overrides = [])
    {
        return array_merge([
            'items' => [
                [
                    'product_name' => 'Test Product',
                    'price' => 100.00,
                    'quantity' => 2
                ]
            ],
            'notes' => 'Test order notes'
        ], $overrides);
    }

    /**
     * Get valid payment data
     */
    protected function getValidPaymentData($overrides = [])
    {
        return array_merge([
            'order_id' => 1,
            'payment_method' => 'paypal'
        ], $overrides);
    }
}
