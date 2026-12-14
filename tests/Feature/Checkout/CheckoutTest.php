<?php

namespace Tests\Feature\Checkout;

use App\Models\Order;
use App\Models\Pincode;
use App\Models\Setting;
use App\Models\User;
use App\Notifications\NewOrderAlertNotification;
use App\Notifications\OrderPlacedNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Notifications\AnonymousNotifiable;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class CheckoutTest extends TestCase
{
    use RefreshDatabase;

    public function test_checkout_redirects_with_empty_cart(): void
    {
        $this->seedSettings();
        $customer = $this->makeCustomer();

        $this->actingAs($customer)
            ->get(route('checkout.index'))
            ->assertRedirect(route('cart.index'));
    }

    public function test_can_place_order(): void
    {
        $this->seedSettings();
        $customer = $this->makeCustomer();
        $product = $this->makeProduct(['stock_quantity' => 10]);

        $this->actingAs($customer)->post(route('cart.add', $product), ['quantity' => 2]);

        $response = $this->actingAs($customer)->post(route('checkout.store'), [
            'name'    => 'Tester',
            'phone'   => '9000000000',
            'pincode' => '400001',
        ]);

        // Lead-gen resolves the buyer from the submitted phone, so assert on that
        // rather than on whoever happened to be logged in.
        $response->assertRedirect();
        $this->assertDatabaseHas('orders', [
            'billing_phone' => '9000000000',
            'status' => Order::STATUS_PENDING,
            'payment_method' => 'cod',
        ]);
    }

    public function test_stock_decremented_on_order(): void
    {
        $this->seedSettings();
        $customer = $this->makeCustomer();
        $product = $this->makeProduct(['stock_quantity' => 10]);
        $this->actingAs($customer)->post(route('cart.add', $product), ['quantity' => 3]);
        $this->actingAs($customer)->post(route('checkout.store'), [
            'name'    => 'Tester',
            'phone'   => '9000000000',
            'pincode' => '400001',
        ]);

        $this->assertEquals(7, $product->fresh()->stock_quantity);
        $this->assertEquals(3, $product->fresh()->sales_count);
    }

    public function test_cart_cleared_after_order(): void
    {
        $this->seedSettings();
        $customer = $this->makeCustomer();
        $product = $this->makeProduct();
        $this->actingAs($customer)->post(route('cart.add', $product), ['quantity' => 1]);
        $this->actingAs($customer)->post(route('checkout.store'), [
            'name'    => 'Tester',
            'phone'   => '9000000000',
            'pincode' => '400001',
        ]);

        $this->assertDatabaseCount('cart_items', 0);
    }

    public function test_guest_can_place_a_lead_without_logging_in(): void
    {
        // LEAD-GEN MODE: no login required. PlaceOrderRequest::authorize() returns
        // true and the controller creates the customer from the submitted phone.
        $this->seedSettings();

        // The guard is what changed: this used to redirect to login. It must now
        // reach the controller and be turned away only for the empty cart.
        //
        // Not covered here: a guest carrying a real cart through to an order. That
        // depends on the encrypted vbs_cart_token cookie surviving between requests,
        // which the test client does not round-trip — needs a browser test.
        $this->post(route('checkout.store'), [
            'name'    => 'Guest Lead',
            'phone'   => '9000000002',
            'pincode' => '400001',
        ])
            ->assertRedirect(route('cart.index'))
            ->assertSessionHas('error', 'Your cart is empty.');

        $this->get(route('checkout.index'))->assertRedirect(route('cart.index'));
    }

    public function test_repeat_customer_can_order_again_without_giving_an_email(): void
    {
        // The customer is identified by phone. Ordering once WITH an email and again
        // WITHOUT one used to look them up by the synthesised lead+... address, miss
        // their row, and hit users.phone_unique — a 500 that lost the second order.
        $this->seedSettings();
        $customer = $this->makeCustomer();
        $product = $this->makeProduct(['stock_quantity' => 10]);

        $this->actingAs($customer)->post(route('cart.add', $product), ['quantity' => 1]);
        $this->actingAs($customer)->post(route('checkout.store'), [
            'name'    => 'Repeat Buyer',
            'phone'   => '9820011224',
            'email'   => 'repeat@example.test',
            'pincode' => '400701',
        ])->assertRedirect();

        $this->actingAs($customer)->post(route('cart.add', $product), ['quantity' => 1]);
        $this->actingAs($customer)->post(route('checkout.store'), [
            'name'    => 'Repeat Buyer',
            'phone'   => '9820011224',
            'pincode' => '400701',
        ])->assertRedirect();

        // Both orders placed, against one customer record — not a duplicate row.
        $this->assertSame(2, Order::where('billing_phone', '9820011224')->count());
        $this->assertSame(1, User::where('phone', '9820011224')->count());

        // The real address they gave first is kept, not overwritten by the placeholder.
        $this->assertSame('repeat@example.test', User::where('phone', '9820011224')->value('email'));
    }

    public function test_placing_an_order_alerts_the_shop_and_the_customer(): void
    {
        Notification::fake();
        $this->seedSettings();
        Setting::set('support_email', 'shop@trikutibattery.test', 'general', 'string');

        $customer = $this->makeCustomer();
        $product = $this->makeProduct(['stock_quantity' => 10]);

        $this->actingAs($customer)->post(route('cart.add', $product), ['quantity' => 1]);
        $this->actingAs($customer)->post(route('checkout.store'), [
            'name'    => 'Tester',
            'phone'   => '9000000000',
            'pincode' => '400001',
        ]);

        // The customer still gets their confirmation. Lead-gen resolves the
        // notifiable from the submitted phone, so fetch that user rather than
        // assuming it is whoever was logged in.
        $lead = User::where('phone', '9000000000')->firstOrFail();
        Notification::assertSentTo($lead, OrderPlacedNotification::class);

        // And the shop is told, or the lead arrives silently.
        Notification::assertSentOnDemand(
            NewOrderAlertNotification::class,
            fn ($notification, $channels, AnonymousNotifiable $notifiable) => ($notifiable->routes['mail'] ?? null) === 'shop@trikutibattery.test',
        );
    }

    public function test_order_survives_a_failing_notification(): void
    {
        $this->seedSettings();
        $customer = $this->makeCustomer();
        $product = $this->makeProduct(['stock_quantity' => 10]);

        // Mail host down mid-send: the order is already saved and must stand.
        Notification::shouldReceive('send')->andThrow(new \RuntimeException('mail host down'));
        Notification::shouldReceive('route')->andThrow(new \RuntimeException('mail host down'));

        $this->actingAs($customer)->post(route('cart.add', $product), ['quantity' => 1]);
        $response = $this->actingAs($customer)->post(route('checkout.store'), [
            'name'    => 'Tester',
            'phone'   => '9000000001',
            'pincode' => '400001',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('orders', ['billing_phone' => '9000000001']);
    }


    public function test_delivery_is_charged_by_zone_not_by_the_cart_default(): void
    {
        // The cart applies the home-zone default because it does not know the
        // pincode yet. The order must pick up the real zone rate once checkout
        // supplies the address, or Zone B's charge silently disappears.
        $this->seedSettings();
        Pincode::updateOrCreate(['pincode' => '421201'],
            ['city' => 'Dombivli', 'state' => 'Maharashtra', 'is_serviceable' => true,
             'cod_available' => true, 'delivery_charge' => 199, 'expected_delivery_days' => 2]);
        Pincode::updateOrCreate(['pincode' => '400701'],
            ['city' => 'Rabale', 'state' => 'Maharashtra', 'is_serviceable' => true,
             'cod_available' => true, 'delivery_charge' => 0, 'expected_delivery_days' => 1]);

        $customer = $this->makeCustomer();
        $product = $this->makeProduct(['stock_quantity' => 10]);

        // Zone B — must be charged ₹199
        $this->actingAs($customer)->post(route('cart.add', $product), ['quantity' => 1]);
        $this->actingAs($customer)->post(route('checkout.store'), [
            'name' => 'Far Customer', 'phone' => '9820022001', 'pincode' => '421201',
        ]);
        $far = Order::where('billing_phone', '9820022001')->firstOrFail();
        $this->assertEquals(199.0, (float) $far->delivery_charge);
        $this->assertEquals(
            round($far->subtotal - $far->exchange_discount - $far->discount + 199 + $far->tax_amount, 2),
            round((float) $far->total, 2),
        );

        // Zone A — free
        $this->actingAs($customer)->post(route('cart.add', $product), ['quantity' => 1]);
        $this->actingAs($customer)->post(route('checkout.store'), [
            'name' => 'Home Customer', 'phone' => '9820022002', 'pincode' => '400701',
        ]);
        $near = Order::where('billing_phone', '9820022002')->firstOrFail();
        $this->assertEquals(0.0, (float) $near->delivery_charge);
    }
}
