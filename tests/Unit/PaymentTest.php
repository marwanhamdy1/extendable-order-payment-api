<?php

namespace Tests\Unit;

use App\Models\Payment;
use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PaymentTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function it_can_create_a_new_payment()
    {
        // Given: order and payment data
        $order = Order::factory()->create();
        $paymentData = [
            'payment_id' => 'pay_123456',
            'order_id' => $order->id,
            'user_id' => $order->user_id,
            'status' => 'successful',
            'method' => 'paypal',
            'amount' => 150.75,
            'meta' => ['transaction_id' => 'txn_123']
        ];

        // When: creating the payment
        $payment = Payment::create($paymentData);

        // Then: check payment was created
        $this->assertDatabaseHas('payments', [
            'payment_id' => 'pay_123456',
            'order_id' => $order->id,
            'status' => 'successful'
        ]);
        
        $this->assertEquals($order->id, $payment->order_id);
        $this->assertEquals(150.75, $payment->amount);
    }

    /** @test */
    public function it_belongs_to_an_order()
    {
        // Given: order and payment
        $order = Order::factory()->create();
        $payment = Payment::factory()->create(['order_id' => $order->id]);

        // When: getting the order
        $paymentOrder = $payment->order;

        // Then: check relationship
        $this->assertEquals($order->id, $paymentOrder->id);
        $this->assertInstanceOf(Order::class, $paymentOrder);
    }

    /** @test */
    public function it_can_scope_pending_payments()
    {
        // Given: payments with different statuses
        $pendingPayment = Payment::factory()->create(['status' => 'pending']);
        $successfulPayment = Payment::factory()->create(['status' => 'successful']);
        $failedPayment = Payment::factory()->create(['status' => 'failed']);

        // When: getting pending payments
        $pendingPayments = Payment::pending()->get();

        // Then: check only pending payments
        $this->assertCount(1, $pendingPayments);
        $this->assertTrue($pendingPayments->contains($pendingPayment));
        $this->assertFalse($pendingPayments->contains($successfulPayment));
        $this->assertFalse($pendingPayments->contains($failedPayment));
    }

    /** @test */
    public function it_can_scope_successful_payments()
    {
        // Given: payments with different statuses
        $pendingPayment = Payment::factory()->create(['status' => 'pending']);
        $successfulPayment = Payment::factory()->create(['status' => 'successful']);
        $failedPayment = Payment::factory()->create(['status' => 'failed']);

        // When: getting successful payments
        $successfulPayments = Payment::successful()->get();

        // Then: check only successful payments
        $this->assertCount(1, $successfulPayments);
        $this->assertTrue($successfulPayments->contains($successfulPayment));
        $this->assertFalse($successfulPayments->contains($pendingPayment));
        $this->assertFalse($successfulPayments->contains($failedPayment));
    }

    /** @test */
    public function it_can_scope_failed_payments()
    {
        // Given: payments with different statuses
        $pendingPayment = Payment::factory()->create(['status' => 'pending']);
        $successfulPayment = Payment::factory()->create(['status' => 'successful']);
        $failedPayment = Payment::factory()->create(['status' => 'failed']);

        // When: getting failed payments
        $failedPayments = Payment::failed()->get();

        // Then: check only failed payments
        $this->assertCount(1, $failedPayments);
        $this->assertTrue($failedPayments->contains($failedPayment));
        $this->assertFalse($failedPayments->contains($pendingPayment));
        $this->assertFalse($failedPayments->contains($successfulPayment));
    }

    /** @test */
    public function it_can_check_if_payment_is_successful()
    {
        // Given: payments with different statuses
        $successfulPayment = Payment::factory()->create(['status' => 'successful']);
        $pendingPayment = Payment::factory()->create(['status' => 'pending']);
        $failedPayment = Payment::factory()->create(['status' => 'failed']);

        // When: checking if successful
        $isSuccessful1 = $successfulPayment->isSuccessful();
        $isSuccessful2 = $pendingPayment->isSuccessful();
        $isSuccessful3 = $failedPayment->isSuccessful();

        // Then: check results
        $this->assertTrue($isSuccessful1);
        $this->assertFalse($isSuccessful2);
        $this->assertFalse($isSuccessful3);
    }

    /** @test */
    public function it_can_check_if_payment_is_pending()
    {
        // Given: payments with different statuses
        $successfulPayment = Payment::factory()->create(['status' => 'successful']);
        $pendingPayment = Payment::factory()->create(['status' => 'pending']);
        $failedPayment = Payment::factory()->create(['status' => 'failed']);

        // When: checking if pending
        $isPending1 = $successfulPayment->isPending();
        $isPending2 = $pendingPayment->isPending();
        $isPending3 = $failedPayment->isPending();

        // Then: check results
        $this->assertFalse($isPending1);
        $this->assertTrue($isPending2);
        $this->assertFalse($isPending3);
    }

    /** @test */
    public function it_can_check_if_payment_is_failed()
    {
        // Given: payments with different statuses
        $successfulPayment = Payment::factory()->create(['status' => 'successful']);
        $pendingPayment = Payment::factory()->create(['status' => 'pending']);
        $failedPayment = Payment::factory()->create(['status' => 'failed']);

        // When: checking if failed
        $isFailed1 = $successfulPayment->isFailed();
        $isFailed2 = $pendingPayment->isFailed();
        $isFailed3 = $failedPayment->isFailed();

        // Then: check results
        $this->assertFalse($isFailed1);
        $this->assertFalse($isFailed2);
        $this->assertTrue($isFailed3);
    }

    /** @test */
    public function it_can_get_formatted_amount()
    {
        // Given: payment with amount
        $payment = Payment::factory()->create(['amount' => 123.456]);

        // When: getting formatted amount
        $formattedAmount = $payment->formatted_amount;

        // Then: check formatting
        $this->assertEquals('123.46', $formattedAmount);
    }

    /** @test */
    public function it_can_mark_payment_as_successful()
    {
        // Given: pending payment
        $payment = Payment::factory()->create(['status' => 'pending']);

        // When: marking as successful
        $result = $payment->markAsSuccessful();

        // Then: check result and status
        $this->assertTrue($result);
        $this->assertEquals('successful', $payment->fresh()->status);
    }

    /** @test */
    public function it_can_mark_payment_as_failed()
    {
        // Given: pending payment
        $payment = Payment::factory()->create(['status' => 'pending']);

        // When: marking as failed
        $result = $payment->markAsFailed();

        // Then: check result and status
        $this->assertTrue($result);
        $this->assertEquals('failed', $payment->fresh()->status);
    }

    /** @test */
    public function it_casts_amount_as_decimal()
    {
        // Given: payment data
        $paymentData = [
            'payment_id' => 'pay_123',
            'order_id' => Order::factory()->create()->id,
            'user_id' => User::factory()->create()->id,
            'status' => 'successful',
            'method' => 'paypal',
            'amount' => '150.50'
        ];

        // When: creating payment
        $payment = Payment::create($paymentData);

        // Then: check amount is cast as decimal
        $this->assertIsNumeric($payment->amount);
        $this->assertEquals(150.50, (float) $payment->amount);
    }

    /** @test */
    public function it_casts_meta_as_array()
    {
        // Given: payment with meta data
        $metaData = [
            'transaction_id' => 'txn_123',
            'gateway_response' => ['id' => 'pay_123'],
            'customer_info' => ['email' => 'test@example.com']
        ];

        $payment = Payment::factory()->create(['meta' => $metaData]);

        // When: getting meta
        $meta = $payment->meta;

        // Then: check meta is array
        $this->assertIsArray($meta);
        $this->assertEquals('txn_123', $meta['transaction_id']);
        $this->assertEquals('pay_123', $meta['gateway_response']['id']);
    }

    /** @test */
    public function it_casts_dates_properly()
    {
        // Given: payment
        $payment = Payment::factory()->create();

        // When: getting dates
        $createdAt = $payment->created_at;
        $updatedAt = $payment->updated_at;

        // Then: check dates are carbon instances
        $this->assertInstanceOf(\Carbon\Carbon::class, $createdAt);
        $this->assertInstanceOf(\Carbon\Carbon::class, $updatedAt);
    }

    /** @test */
    public function it_can_store_complex_meta_data()
    {
        // Given: complex meta data
        $complexMeta = [
            'gateway' => 'stripe',
            'transaction_id' => 'stripe_123',
            'gateway_response' => [
                'id' => 'pi_123',
                'status' => 'succeeded',
                'amount' => 10000,
                'currency' => 'usd',
                'payment_method' => [
                    'type' => 'card',
                    'card' => [
                        'brand' => 'visa',
                        'last4' => '4242'
                    ]
                ]
            ]
        ];

        // When: creating payment with complex meta
        $payment = Payment::factory()->create(['meta' => $complexMeta]);

        // Then: check meta is stored correctly
        $this->assertEquals('stripe', $payment->meta['gateway']);
        $this->assertEquals('pi_123', $payment->meta['gateway_response']['id']);
        $this->assertEquals('visa', $payment->meta['gateway_response']['payment_method']['card']['brand']);
    }
}
