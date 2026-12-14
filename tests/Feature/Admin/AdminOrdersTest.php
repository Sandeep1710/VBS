<?php

namespace Tests\Feature\Admin;

use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminOrdersTest extends TestCase
{
    use RefreshDatabase;

    private function makeAdmin(): User
    {
        return User::factory()->create([
            'name' => 'Admin',
            'email' => 'admin' . uniqid() . '@example.test',
            'is_admin' => true,
            // EnsureUserIsAdmin requires an active status, not just the flag.
            'status' => 'active',
            'email_verified_at' => now(),
        ]);
    }

    public function test_orders_index_renders_when_there_are_no_orders(): void
    {
        // Regression: with no orders Blade renders one <td colspan="8"> placeholder.
        // DataTables was initialised over it regardless and threw "Requested unknown
        // parameter '1' for row 0, column 1" in the browser, blocking the page behind
        // an alert. The init now skips tables whose only row is that placeholder.
        $this->actingAs($this->makeAdmin())
            ->get(route('admin.orders.index'))
            ->assertOk()
            ->assertSee('No orders found.')
            ->assertSee('colspan="8"', false);
    }

    public function test_orders_index_lists_a_placed_order(): void
    {
        $this->seedSettings();
        $customer = $this->makeCustomer();
        $product = $this->makeProduct(['stock_quantity' => 10]);

        $this->actingAs($customer)->post(route('cart.add', $product), ['quantity' => 1]);
        $this->actingAs($customer)->post(route('checkout.store'), [
            'name' => 'Ramesh Kumar', 'phone' => '9820011223', 'pincode' => '400701',
        ]);

        $order = Order::latest('id')->firstOrFail();

        $this->actingAs($this->makeAdmin())
            ->get(route('admin.orders.index'))
            ->assertOk()
            ->assertSee($order->order_number)
            ->assertSee('Ramesh Kumar')
            ->assertDontSee('No orders found.');
    }

    public function test_a_customer_cannot_reach_the_admin_panel(): void
    {
        // EnsureUserIsAdmin bounces non-admins to the admin login rather than 403ing.
        $this->actingAs($this->makeCustomer())
            ->get(route('admin.orders.index'))
            ->assertRedirect(route('admin.login'));
    }
}
