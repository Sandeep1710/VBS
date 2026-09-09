<?php

namespace Tests\Feature\Orders;

use App\Models\Address;
use App\Models\Order;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrderManagementTest extends TestCase
{
    use RefreshDatabase;

    private function placedOrder(): array
    {
        $this->seedSettings();
        $customer = $this->makeCustomer();
        $product = $this->makeProduct(['stock_quantity' => 10]);

        $this->actingAs($customer)->post(route('cart.add', $product), ['quantity' => 2]);

        // LEAD-GEN MODE: checkout takes name/phone/pincode. Address and payment
        // method are settled by admin on the callback, so they are not posted here.
        $this->actingAs($customer)->post(route('checkout.store'), [
            'name'    => 'Tester',
            'phone'   => '9000000000',
            'pincode' => '400001',
        ]);

        // The order belongs to the user resolved from the submitted phone, which is
        // not necessarily the one we were acting as.
        $order = Order::where('billing_phone', '9000000000')->latest('id')->firstOrFail();

        return [$order->user, $product, $order];
    }

    public function test_customer_can_cancel_pending_order(): void
    {
        [$customer, $product, $order] = $this->placedOrder();

        $this->actingAs($customer)
            ->patch(route('account.orders.cancel', $order))
            ->assertRedirect();

        $this->assertEquals(Order::STATUS_CANCELLED, $order->fresh()->status);
    }

    public function test_cancellation_restores_stock(): void
    {
        [$customer, $product, $order] = $this->placedOrder();
        $beforeCancel = $product->fresh()->stock_quantity;

        $this->actingAs($customer)->patch(route('account.orders.cancel', $order));

        $this->assertEquals($beforeCancel + 2, $product->fresh()->stock_quantity);
    }
}
