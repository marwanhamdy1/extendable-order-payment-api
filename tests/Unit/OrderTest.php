<?php

namespace Tests\Unit;

use App\Models\Order;
use App\Models\User;
use App\Models\OrderItem;
use App\Models\Payment;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrderTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function it_can_create_a_new_order()
    {
        // Given: user and order data
        $user = User::factory()->create();
        $orderData = [
            'user_id' => $user->id,
            'total' => 150.50,
            'status' => 'pending',
            'notes' => 'Test order'
        ];

        // When: creating the order
        $order = Order::create($orderData);

        // Then: check order was created
        $this->assertDatabaseHas('orders', [
            'user_id' => $user->id,
            'total' => 150.50,
            'status' => 'pending'
        ]);

        $this->assertEquals($user->id, $order->user_id);
        $this->assertEquals(150.50, $order->total);
    }

    /** @test */
    public function it_belongs_to_a_user()
    {
        // Given: user and order
        $user = User::factory()->create();
        $order = Order::factory()->create(['user_id' => $user->id]);

        // When: getting the user
        $orderUser = $order->user;

        // Then: check relationship
        $this->assertEquals($user->id, $orderUser->id);
        $this->assertInstanceOf(User::class, $orderUser);
    }

    /** @test */
    public function it_can_have_order_items()
    {
        // Given: order with items
        $order = Order::factory()->create();
        $item1 = $order->orderItems()->create([
            'product_name' => 'Product A',
            'price' => 50.00,
            'quantity' => 2,
            'subtotal' => 100.00
        ]);
        $item2 = $order->orderItems()->create([
            'product_name' => 'Product B',
            'price' => 25.00,
            'quantity' => 1,
            'subtotal' => 25.00
        ]);

        // When: getting order items
        $items = $order->orderItems;

        // Then: check items
        $this->assertCount(2, $items);
        $this->assertTrue($items->contains($item1));
        $this->assertTrue($items->contains($item2));
    }

    /** @test */
    public function it_can_have_payments()
    {
        // Given: order with payments
        $order = Order::factory()->create();
        $payment1 = $order->payments()->create([
            'payment_id' => 'pay_123',
            'user_id' => $order->user_id,
            'status' => 'successful',
            'method' => 'paypal',
            'amount' => 100.00
        ]);
        $payment2 = $order->payments()->create([
            'payment_id' => 'pay_456',
            'user_id' => $order->user_id,
            'status' => 'pending',
            'method' => 'stripe',
            'amount' => 50.00
        ]);

        // When: getting payments
        $payments = $order->payments;

        // Then: check payments
        $this->assertCount(2, $payments);
        $this->assertTrue($payments->contains($payment1));
        $this->assertTrue($payments->contains($payment2));
    }

    /** @test */
    public function it_can_check_if_order_can_be_deleted()
    {
        // Given: order without payments
        $orderWithoutPayments = Order::factory()->create();

        // And: order with payments
        $orderWithPayments = Order::factory()->create();
        $orderWithPayments->payments()->create([
            'payment_id' => 'pay_123',
            'user_id' => $orderWithPayments->user_id,
            'status' => 'successful',
            'method' => 'paypal',
            'amount' => 100.00
        ]);

        // When: checking if can be deleted
        $canDeleteWithoutPayments = $orderWithoutPayments->canBeDeleted();
        $canDeleteWithPayments = $orderWithPayments->canBeDeleted();

        // Then: check results
        $this->assertTrue($canDeleteWithoutPayments);
        $this->assertFalse($canDeleteWithPayments);
    }

    /** @test */
    public function it_can_check_if_order_can_be_paid()
    {
        // Given: confirmed order
        $confirmedOrder = Order::factory()->create(['status' => 'confirmed']);

        // And: pending order
        $pendingOrder = Order::factory()->create(['status' => 'pending']);

        // When: checking if can be paid
        $canPayConfirmed = $confirmedOrder->canBePaid();
        $canPayPending = $pendingOrder->canBePaid();

        // Then: check results
        $this->assertTrue($canPayConfirmed);
        $this->assertFalse($canPayPending);
    }

    /** @test */
    public function it_can_scope_pending_orders()
    {
        // Given: orders with different statuses
        $pendingOrder = Order::factory()->create(['status' => 'pending']);
        $confirmedOrder = Order::factory()->create(['status' => 'confirmed']);
        $cancelledOrder = Order::factory()->create(['status' => 'cancelled']);

        // When: getting pending orders
        $pendingOrders = Order::pending()->get();

        // Then: check only pending orders
        $this->assertCount(1, $pendingOrders);
        $this->assertTrue($pendingOrders->contains($pendingOrder));
        $this->assertFalse($pendingOrders->contains($confirmedOrder));
        $this->assertFalse($pendingOrders->contains($cancelledOrder));
    }

    /** @test */
    public function it_can_scope_confirmed_orders()
    {
        // Given: orders with different statuses
        $pendingOrder = Order::factory()->create(['status' => 'pending']);
        $confirmedOrder = Order::factory()->create(['status' => 'confirmed']);
        $cancelledOrder = Order::factory()->create(['status' => 'cancelled']);

        // When: getting confirmed orders
        $confirmedOrders = Order::confirmed()->get();

        // Then: check only confirmed orders
        $this->assertCount(1, $confirmedOrders);
        $this->assertTrue($confirmedOrders->contains($confirmedOrder));
        $this->assertFalse($confirmedOrders->contains($pendingOrder));
        $this->assertFalse($confirmedOrders->contains($cancelledOrder));
    }

    /** @test */
    public function it_can_scope_cancelled_orders()
    {
        // Given: orders with different statuses
        $pendingOrder = Order::factory()->create(['status' => 'pending']);
        $confirmedOrder = Order::factory()->create(['status' => 'confirmed']);
        $cancelledOrder = Order::factory()->create(['status' => 'cancelled']);

        // When: getting cancelled orders
        $cancelledOrders = Order::cancelled()->get();

        // Then: check only cancelled orders
        $this->assertCount(1, $cancelledOrders);
        $this->assertTrue($cancelledOrders->contains($cancelledOrder));
        $this->assertFalse($cancelledOrders->contains($pendingOrder));
        $this->assertFalse($cancelledOrders->contains($confirmedOrder));
    }

    /** @test */
    public function it_can_recalculate_total()
    {
        // Given: order with items
        $order = Order::factory()->create(['total' => 0]);
        $order->orderItems()->create([
            'product_name' => 'Product A',
            'price' => 50.00,
            'quantity' => 2,
            'subtotal' => 100.00
        ]);
        $order->orderItems()->create([
            'product_name' => 'Product B',
            'price' => 25.00,
            'quantity' => 1,
            'subtotal' => 25.00
        ]);

        // When: recalculating total
        $order->recalculateTotal();

        // Then: check total is updated
        $this->assertEquals(125.00, $order->fresh()->total);
    }

    /** @test */
    public function it_casts_total_as_decimal()
    {
        // Given: order data
        $orderData = [
            'user_id' => User::factory()->create()->id,
            'total' => '150.50',
            'status' => 'pending'
        ];

        // When: creating order
        $order = Order::create($orderData);

        // Then: check total is cast as decimal
        $this->assertIsNumeric($order->total);
        $this->assertEquals(150.50, (float) $order->total);
    }

    /** @test */
    public function it_casts_dates_properly()
    {
        // Given: order
        $order = Order::factory()->create();

        // When: getting dates
        $createdAt = $order->created_at;
        $updatedAt = $order->updated_at;

        // Then: check dates are carbon instances
        $this->assertInstanceOf(\Carbon\Carbon::class, $createdAt);
        $this->assertInstanceOf(\Carbon\Carbon::class, $updatedAt);
    }
}
