<?php

namespace App\Http\Controllers;

use App\Http\Requests\Checkout\PlaceOrderRequest;
use App\Models\Order;
use App\Models\Setting;
use App\Models\User;
use App\Notifications\NewOrderAlertNotification;
use App\Notifications\OrderPlacedNotification;
use App\Services\Audit\AuditLogger;
use App\Services\Cart\CartService;
use App\Services\Checkout\CheckoutService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Str;
use Illuminate\View\View;
use RuntimeException;
use Throwable;

class CheckoutController extends Controller
{
    public function __construct(
        private readonly CartService $cart,
        private readonly CheckoutService $checkout,
        private readonly AuditLogger $audit,
    ) {
    }

    public function index(Request $request): View|RedirectResponse
    {
        $cart = $this->cart->find();
        if (! $cart || $cart->items()->count() === 0) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
        }

        $cart->load(['items.product.batteryBrand']);
        $this->cart->recalculate($cart);
        $cart->refresh()->load('items.product');

        // LEAD-GEN MODE: guest lead form, no saved addresses.
        // Original: $addresses = $request->user()->addresses()->latest('is_default')->latest()->get();
        return view('checkout.index', compact('cart'));
    }

    public function store(PlaceOrderRequest $request): RedirectResponse
    {
        $cart = $this->cart->find();
        if (! $cart || $cart->items()->count() === 0) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
        }

        $data = $request->validated();

        // LEAD-GEN MODE
        // ─────────────
        // Address and payment method are collected by admin on the follow-up phone call.
        // We fill placeholder values here just to satisfy the existing Order columns.
        // Identify the customer by PHONE first. users.phone is unique, and the phone
        // is the one field a lead always gives us — email is optional. Matching on
        // email instead breaks the repeat caller who supplied an address the first
        // time and not the second: the synthesised lead+... address does not match
        // their row, so we try to insert a second user on the same phone and the
        // unique index throws, losing an order that was about to be placed.
        $phone = $data['phone'];
        $email = $data['email'] ?? null;

        $user = User::where('phone', $phone)->first()
            ?? ($email ? User::where('email', $email)->first() : null);

        if (! $user) {
            $user = User::create([
                'name' => $data['name'],
                'phone' => $phone,
                // Synthesised from the phone so the unique-email constraint holds
                // without asking the customer for an address they did not offer.
                'email' => $email ?: 'lead+' . preg_replace('/\D+/', '', $phone) . '@trikutibattery.local',
                'password' => Hash::make(Str::random(32)),
                'email_verified_at' => now(),
            ]);
        } else {
            // Refresh their details, but never write a value another row already
            // holds — a second unique violation would cost us the order just the same.
            $user->name = $data['name'];

            if ($user->phone !== $phone && ! User::where('phone', $phone)->whereKeyNot($user->getKey())->exists()) {
                $user->phone = $phone;
            }

            // Upgrade a synthesised placeholder to a real address if they give one.
            if ($email && $user->email !== $email && ! User::where('email', $email)->whereKeyNot($user->getKey())->exists()) {
                $user->email = $email;
            }

            $user->save();
        }

        Auth::login($user);

        // Placeholder address — admin will confirm full details during the call
        $address = $user->addresses()->create([
            'name'       => $data['name'],
            'phone'      => $data['phone'],
            'label'      => 'Home',
            'line1'      => 'To be confirmed on call',
            'line2'      => null,
            'city'       => 'Mumbai',
            'state'      => 'Maharashtra',
            'pincode'    => $data['pincode'],
            'country'    => 'IN',
            'is_default' => true,
        ]);

        // Pass the fields CheckoutService expects
        $orderData = [
            'address_id'     => $address->id,
            'payment_method' => 'cod', // hardcoded — admin discusses payment on the call
            'notes'          => $data['notes'] ?? null,
        ];

        try {
            $order = $this->checkout->placeOrder($user, $cart, $orderData);
        } catch (RuntimeException $e) {
            return back()->with('error', $e->getMessage())->withInput();
        }

        // Notifications must never cost us the order. If the mail host is down or
        // the SMS gateway rejects us, the order is already saved — log it and carry
        // on rather than showing the customer a 500 for a message they never saw.
        try {
            Notification::send($order->user, new OrderPlacedNotification($order));
        } catch (Throwable $e) {
            Log::error('Order confirmation to customer failed', [
                'order' => $order->order_number,
                'error' => $e->getMessage(),
            ]);
        }

        // Alert the shop. Checkout is COD-only and the team calls the customer
        // back, so this order is a lead that nobody would otherwise hear about.
        try {
            $alertEmail = Setting::get('order_alert_email', null, 'notifications')
                ?: Setting::get('support_email', config('mail.from.address'));
            $alertPhone = Setting::get('order_alert_phone', null, 'notifications')
                ?: Setting::get('support_phone');

            if ($alertEmail) {
                Notification::route('mail', $alertEmail)
                    ->route('sms', $alertPhone)
                    ->route('whatsapp', $alertPhone)
                    ->notify(new NewOrderAlertNotification($order));
            } else {
                Log::warning('No order alert recipient configured — new order went unannounced', [
                    'order' => $order->order_number,
                ]);
            }
        } catch (Throwable $e) {
            Log::error('New order alert to shop failed', [
                'order' => $order->order_number,
                'error' => $e->getMessage(),
            ]);
        }

        $this->audit->log('lead.created', 'New enquiry submitted', $order, [
            'name'    => $data['name'],
            'phone'   => $data['phone'],
            'pincode' => $data['pincode'],
            'total'   => (float) $order->total,
            'items'   => $order->items->count(),
        ]);

        session(['guest_order_id' => $order->id]);

        return redirect()->route('checkout.success', $order)
            ->with('success', 'Enquiry received! We will call you shortly.');
    }

    public function success(Request $request, Order $order): View
    {
        // LEAD-GEN MODE: allow the guest who just placed the lead (via session) OR the owning user.
        // Original strict check: abort_unless($order->user_id === $request->user()->id, 403);
        $sessionOrderId = session('guest_order_id');
        $ownedByAuth = $request->user() && $order->user_id === $request->user()->id;
        abort_unless($ownedByAuth || $sessionOrderId === $order->id, 403);

        $order->load('items', 'latestPayment');
        return view('checkout.success', compact('order'));
    }
}
