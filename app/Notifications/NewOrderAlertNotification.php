<?php

namespace App\Notifications;

use App\Models\Order;
use App\Models\Setting;
use App\Notifications\Channels\SmsChannel;
use App\Notifications\Channels\WhatsAppChannel;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

/**
 * Alerts the shop that a new order — i.e. a new lead — has come in.
 *
 * Checkout is COD-only and the team calls the customer back, so the order IS
 * the lead. Without this the shop only learns about it by refreshing the admin
 * panel, and a missed day is a missed sale.
 *
 * Sent to an anonymous notifiable (the shop's own address and phone), so the
 * `database` channel is deliberately absent — there is no user row to store it
 * against. Admins see the same orders in the admin panel.
 */
class NewOrderAlertNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public readonly Order $order)
    {
    }

    public function via(object $notifiable): array
    {
        $channels = ['mail'];

        if (Setting::get('sms_enabled', false, 'notifications')) {
            $channels[] = SmsChannel::class;
        }

        if (Setting::get('whatsapp_enabled', false, 'notifications')) {
            $channels[] = WhatsAppChannel::class;
        }

        return $channels;
    }

    public function toSms(object $notifiable): string
    {
        $order = $this->order;

        return sprintf(
            'NEW LEAD %s — %s, %s, pincode %s. %d item(s), ₹%s. Call to confirm.',
            $order->order_number,
            $order->billing_name,
            $order->billing_phone,
            $order->shipping_pincode,
            $order->items->sum('quantity'),
            number_format((float) $order->total, 0),
        );
    }

    public function toWhatsApp(object $notifiable): string
    {
        return $this->toSms($notifiable);
    }

    public function toMail(object $notifiable): MailMessage
    {
        $order = $this->order->loadMissing('items.product');

        $message = (new MailMessage)
            ->subject('New order ' . $order->order_number . ' — ' . $order->billing_name)
            ->greeting('New lead received')
            ->line('**Customer:** ' . $order->billing_name)
            ->line('**Phone:** ' . $order->billing_phone)
            ->line('**Pincode:** ' . $order->shipping_pincode)
            ->line('**Order:** ' . $order->order_number)
            ->line('**Total:** ₹' . number_format((float) $order->total, 2) . ' (Cash on Delivery)');

        foreach ($order->items as $item) {
            $message->line('• ' . $item->quantity . ' × ' . $item->product_name);
        }

        if ($order->exchange_pickup_required) {
            $message->line('**Old battery exchange requested** — carry a replacement crate.');
        }

        if ($order->notes) {
            $message->line('**Customer note:** ' . $order->notes);
        }

        return $message
            ->action('Open in admin', route('admin.orders.show', $order))
            ->line('Call the customer within 4 working hours, as promised in their confirmation email.')
            ->salutation('— Trikuti Battery');
    }
}
