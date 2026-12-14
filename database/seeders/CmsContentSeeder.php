<?php

namespace Database\Seeders;

use App\Models\CmsPage;
use App\Models\Faq;
use App\Models\Testimonial;
use Illuminate\Database\Seeder;

class CmsContentSeeder extends Seeder
{
    public function run(): void
    {
        $aboutContent = <<<HTML
<h2>Mumbai's trusted battery delivery service</h2>
<p>Trikuti Battery delivers genuine automotive batteries to your doorstep across Mumbai, Thane and Navi Mumbai — with free same-day or next-day delivery for most pincodes.</p>

<h3>Why choose us</h3>
<ul>
<li><strong>Genuine batteries only</strong> — sourced directly from authorised dealers of Exide, Amaron, SF Sonic and other top brands</li>
<li><strong>Same or next-day delivery in Mumbai</strong> — orders confirmed today are delivered the same day or the next working day across Mumbai City and Suburbs</li>
<li><strong>Free installation</strong> — our technician installs the battery and takes your old battery away</li>
<li><strong>Old battery exchange</strong> — get up to ₹800 off when you exchange your old battery</li>
<li><strong>Full manufacturer warranty</strong> — every battery comes with the brand's official warranty (24-48 months)</li>
</ul>

<h3>Service area</h3>
<p>We currently deliver to:</p>
<ul>
<li><strong>Zone A (₹99, same or next day):</strong> Rabale · Airoli · Ghansoli · Kopar Khairane · Turbhe · Vashi · Sanpada · Juinagar · Nerul · Thane (West + East) · Kalwa · Mulund · Nahur · Bhandup · Kanjurmarg</li>
<li><strong>Zone B (₹199, 1–2 business days):</strong> Mumbra · Diva · Dombivli (East + West) · Kalyan (East + West)</li>
<li><strong>Free delivery</strong> on orders above ₹12,000 (both zones)</li>
</ul>
<p>Any pincode outside these zones is not currently served — we're focused on getting our home zones perfectly right first.</p>

<h3>Payment options</h3>
<p>Cash on Delivery is our primary option — pay when the battery is delivered to your doorstep. UPI (Google Pay / PhonePe / Paytm) accepted at delivery too.</p>
HTML;

        $contactContent = <<<HTML
<h2>Get in touch</h2>
<p>We're here to help with your battery purchase, installation, or warranty questions.</p>

<div style="display:grid;gap:1rem;grid-template-columns:1fr 1fr;margin:1.5rem 0;">
  <div>
    <h3>📞 Phone</h3>
    <p><strong>+91 9920971479</strong><br>
    <small>Monday – Saturday, 9am to 8pm</small></p>
  </div>
  <div>
    <h3>💬 WhatsApp</h3>
    <p><strong>+91 9920971479</strong><br>
    <small>Quick replies on quotes and order status</small></p>
  </div>
  <div>
    <h3>📧 Email</h3>
    <p><a href="mailto:vbs622026@gmail.com">vbs622026@gmail.com</a><br>
    <small>Replies within 4 working hours</small></p>
  </div>
  <div>
    <h3>📍 Address</h3>
    <p>Trikuti Battery<br>
    Shop No.1, Plot No.55397, Fire Station, near MIDC<br>
    T.T.C. Industrial Area, MIDC Industrial Area<br>
    Rabale, Navi Mumbai, Maharashtra 400701</p>
  </div>
</div>

<h3>Service hours</h3>
<ul>
<li>Mon – Sat: 9:00 AM – 8:00 PM</li>
<li>Sunday: Closed (emergency orders via WhatsApp)</li>
</ul>

<h3>Delivery area</h3>
<p>All Mumbai (400001 – 400104), Thane (400601 – 400615) and Navi Mumbai (400701 – 400710). Check delivery to your pincode on any product page.</p>
HTML;

        $pages = [
            ['about-us', 'About Us', $aboutContent, true],
            ['contact-us', 'Contact Us', $contactContent, true],
            ['privacy-policy', 'Privacy Policy', '<p>We respect your privacy. <em>Replace this with your real privacy policy.</em></p>', true],
            ['terms-and-conditions', 'Terms & Conditions', '<p><em>Replace this with your real terms and conditions before going live.</em></p>', true],
        ];

        foreach ($pages as $i => [$slug, $title, $content, $footer]) {
            CmsPage::updateOrCreate(
                ['slug' => $slug],
                [
                    'title' => $title, 'content' => $content,
                    'is_active' => true, 'show_in_footer' => $footer, 'sort_order' => $i + 1,
                    'meta_title' => "$title | Mumbai Battery Store",
                    'meta_description' => "$title — Mumbai's trusted battery delivery service.",
                ],
            );
        }

        $faqs = [
            ['Delivery', 'How fast is delivery?', 'Zone A (Navi Mumbai + Thane + Mulund–Kanjurmarg belt): same or next working day. Zone B (Mumbra + Diva + Dombivli + Kalyan): 1–2 business days. Our team confirms the exact delivery slot when we call you back.'],
            ['Delivery', 'How much does delivery cost?', 'Flat ₹99 in Zone A (our home base) and ₹199 in Zone B (Central Railway line). Free delivery on orders above ₹12,000. Any pincode outside these zones is not served yet.'],
            ['Delivery', 'Do you install the battery?', 'Yes, free installation is included with every battery delivery. Our technician will install the new battery and take your old one away.'],
            ['Order', 'Can I cancel my order?', 'Yes, you can cancel from your account any time before the battery is dispatched.'],
            ['Battery', 'How does old battery exchange work?', 'Add the exchange option when adding a battery to cart. Hand over your old battery to the technician during installation and get up to ₹800 off instantly.'],
            ['Battery', 'How is the warranty period calculated?', 'Warranty starts from the date of delivery and is provided directly by the battery manufacturer (Exide, Amaron, etc.).'],
            ['Payment', 'What payment methods do you accept?', 'Cash on Delivery (COD) and UPI (Google Pay / PhonePe / Paytm) at the time of delivery. Our team confirms the final amount over a call before dispatch.'],
            ['Payment', 'Is COD available across Mumbai?', 'Yes, COD is available for all serviceable pincodes including Mumbai, Thane and Navi Mumbai.'],
        ];

        foreach ($faqs as $i => [$cat, $q, $a]) {
            Faq::updateOrCreate(
                ['question' => $q],
                ['category' => $cat, 'answer' => $a, 'sort_order' => $i + 1, 'is_active' => true],
            );
        }

        $testimonials = [
            ['Rahul Sharma', 'Software Engineer', 'Rabale', 5, 'Ordered at 11am, battery installed at my doorstep by 3pm. Couldn\'t believe how fast it was. Genuine Exide product, perfect service.'],
            ['Rakesh Mehta', 'Doctor', 'Airoli', 5, 'Old battery pickup saved me a trip to the scrap dealer. Got ₹700 off instantly. Highly recommended for anyone in Navi Mumbai.'],
            ['Aman Verma', 'Business Owner', 'Vashi', 4, 'Better price than the local Amaron dealer and full warranty card with proper bill. Will buy again.'],
            ['Ravi Reddy', 'Teacher', 'Thane', 5, 'Was hesitant about ordering a battery online but the experience was smooth. Delivered next day, technician was professional.'],
            ['Vikas Deshpande', 'Accountant', 'Mulund', 5, 'Delivery was faster than expected — arrived the next morning as promised. The team called before coming and installation took under 15 minutes.'],
            ['Sagar Patil', 'HR Manager', 'Bhandup', 5, 'Great experience — pricing was transparent, invoice was clean, and the warranty card was activated on the spot.'],
        ];

        // Remove any testimonials that aren't in the canonical list above (cleans up stale rows)
        Testimonial::whereNotIn('name', collect($testimonials)->pluck(0))->delete();

        foreach ($testimonials as $i => [$name, $designation, $city, $rating, $comment]) {
            Testimonial::updateOrCreate(
                ['name' => $name],
                [
                    'designation' => $designation, 'city' => $city,
                    'rating' => $rating, 'comment' => $comment,
                    'is_active' => true, 'sort_order' => $i + 1,
                ],
            );
        }
    }
}
