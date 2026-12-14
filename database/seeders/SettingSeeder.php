<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            ['general', 'site_name', 'Trikuti Battery', 'string', 'Site Name', true],
            ['general', 'site_tagline', "Navi Mumbai's #1 battery delivery · Same or next-day across Mumbai metro", 'string', 'Site Tagline', true],
            ['general', 'support_email', 'vbs622026@gmail.com', 'string', 'Support Email', true],
            ['general', 'support_phone', '+91 9920971479', 'string', 'Support Phone', true],
            ['general', 'whatsapp_number', '+919920971479', 'string', 'WhatsApp Number', true],
            ['general', 'address', 'Shop No.1, Plot No.55397, Fire Station, near MIDC, T.T.C. Industrial Area, MIDC Industrial Area, Rabale, Navi Mumbai, Maharashtra 400701', 'text', 'Office Address', true],

            // Where new-order alerts go. Left blank on purpose — the code falls back
            // to support_email / support_phone, so alerts are never silently lost.
            ['notifications', 'order_alert_email', '', 'string', 'New order alert — email (blank = use Support Email)'],
            ['notifications', 'order_alert_phone', '', 'string', 'New order alert — phone for SMS/WhatsApp (blank = use Support Phone)'],

            ['order', 'default_tax_percent', '18', 'integer', 'Default GST % (CGST 9 + SGST 9)'],
            ['order', 'default_delivery_charge', '0', 'integer', 'Default Delivery Charge (₹) — 0 = free in our home zone'],
            // Delivery is free in the home zone, so there is no threshold to clear. Only
            // the extended Central Railway pincodes are charged, and that is confirmed
            // on the callback rather than added in the cart.
            ['order', 'free_delivery_above', '0', 'integer', 'Free Delivery Above (₹) — 0 = no threshold'],
            ['order', 'cod_max_amount', '20000', 'integer', 'Max COD Amount (₹)'],

            ['social', 'facebook', 'https://facebook.com/', 'string', 'Facebook URL', true],
            ['social', 'instagram', 'https://instagram.com/', 'string', 'Instagram URL', true],

            ['seo', 'default_meta_title', 'Buy Car Batteries Online in Mumbai — Same or Next-day Delivery', 'string', 'Default Meta Title'],
            ['seo', 'default_meta_description', "Mumbai's trusted battery delivery service. Buy genuine Exide and Amaron car batteries with same or next-day delivery, free installation and old battery exchange across Mumbai, Thane and Navi Mumbai.", 'text', 'Default Meta Description'],
            ['seo', 'google_analytics_id', '', 'string', 'Google Analytics 4 ID (G-XXXXXXX)'],
            ['seo', 'google_search_console', '', 'string', 'Google Search Console verification token (content of google-site-verification meta)'],
            ['seo', 'google_tag_manager_id', '', 'string', 'Google Tag Manager container ID (GTM-XXXXXXX)'],
            ['seo', 'facebook_pixel_id', '', 'string', 'Facebook / Meta Pixel ID'],
            ['seo', 'bing_verification', '', 'string', 'Bing Webmaster verification token'],

            // Lead-gen mode: only COD enabled. Admin follows up manually.
            // Switch upi/card to '1' after Razorpay KYC approval to accept online payments.
            ['payment', 'cod_enabled', '1', 'boolean', 'Enable COD'],
            ['payment', 'upi_enabled', '0', 'boolean', 'Enable UPI (requires Razorpay)'],
            ['payment', 'card_enabled', '0', 'boolean', 'Enable Card (requires Razorpay)'],
        ];

        foreach ($settings as $row) {
            [$group, $key, $value, $type, $label] = $row;
            $isPublic = $row[5] ?? false;
            Setting::updateOrCreate(
                ['group' => $group, 'key' => $key],
                ['value' => $value, 'type' => $type, 'label' => $label, 'is_public' => $isPublic],
            );
        }
    }
}
