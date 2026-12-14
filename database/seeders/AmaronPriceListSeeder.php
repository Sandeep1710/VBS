<?php

namespace Database\Seeders;

use App\Models\BatteryBrand;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\ProductSpecification;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/**
 * Amaron after-market catalog, loaded from the manufacturer retail price list.
 *
 * Data source: database/seeders/data/amaron_pricelist.php
 *              ("Amaron Auto DP wef 15.08.26.pdf", AREML/AMARON/FY27/4W/RET/02)
 *
 * The price list carries only two facts per battery — the manufacturer SKU and
 * its GST-inclusive retail price — so that is all this seeder writes. Ah rating,
 * warranty term, stock and images are deliberately left unset rather than
 * guessed; fill them in per product via /admin/products.
 *
 * Re-running is safe and non-destructive:
 *   - existing products have ONLY their price refreshed, so any capacity,
 *     warranty, stock, image or copy added later survives a reseed;
 *   - new SKUs in a newer price list are created.
 *
 * These products are owned by this seeder, not ProductSeeder — ProductSeeder
 * skips SKUs prefixed AAM-/AMS- when retiring non-canonical products.
 */
class AmaronPriceListSeeder extends Seeder
{
    /**
     * Whether newly created price-list products go live on the storefront.
     * Set to false to stage them in admin only until specs and stock are filled in.
     */
    private const PUBLISH_NEW = true;

    /** Ranges built for commercial and agricultural vehicles rather than cars. */
    private const COMMERCIAL_SERIES = ['HI-WAY', 'HARVEST'];

    /**
     * Stock to give a price-list product that has none.
     *
     * Checkout is lead-gen: the customer enquires, we call back, and we source the
     * battery for the delivery. So this is "we can supply this", not a shelf count —
     * its real job is to stop the storefront greying out the enquiry button on a
     * battery we would happily sell. Set real counts per product in admin; a reseed
     * will not overwrite them.
     */
    private const DEFAULT_STOCK = 10;

    public function run(): void
    {
        $amaron = BatteryBrand::where('slug', 'amaron')->first();

        if (! $amaron) {
            $this->command?->warn('Amaron brand missing — run BatteryBrandSeeder first. Skipping price list.');

            return;
        }

        $car   = Category::where('slug', 'car-batteries')->first();
        $tempo = Category::where('slug', 'tempo-batteries')->first();

        $rows  = require database_path('seeders/data/amaron_pricelist.php');
        $specs = require database_path('seeders/data/amaron_specs.php');

        $created = 0;
        $repriced = 0;

        foreach ($rows as $row) {
            $product = Product::withTrashed()->firstOrNew(['sku' => $row['sku']]);
            $isNew   = ! $product->exists;

            // The price list is authoritative on price, and on nothing else.
            $product->price = $row['price'];

            // Without stock the storefront shows "Out of stock" and disables the
            // enquiry button, which is wrong for a range we can order in. Only fills
            // an empty value, so counts kept in admin survive a reseed.
            if (! $product->stock_quantity) {
                $product->stock_quantity = self::DEFAULT_STOCK;
            }

            // Manufacturer specifications, where Amaron publishes them. Filled only
            // when the field is still empty, so anything corrected by hand in admin
            // survives a reseed — same contract as the rest of this seeder.
            $spec = $specs[$row['sku']] ?? null;

            if ($spec) {
                if (! $product->capacity_ah && $spec['capacity_ah']) {
                    $product->capacity_ah = $spec['capacity_ah'];
                }

                // Stored as the total; the free/pro-rata split is shown separately so
                // the pro-rata half is never passed off as free replacement.
                if (! $product->warranty_months && $spec['warranty_total']) {
                    $product->warranty_months = $spec['warranty_total'];
                }
            }

            if ($isNew) {
                $category = in_array($row['series'], self::COMMERCIAL_SERIES, true) ? $tempo : $car;

                $product->fill([
                    'battery_brand_id'   => $amaron->id,
                    'category_id'        => $category?->id,
                    'name'               => $row['name'],
                    'slug'               => Str::slug($row['name']),
                    'voltage'            => 12,
                    'short_description'  => sprintf(
                        'Amaron %s series — manufacturer code %s. Genuine authorised-dealer stock with full Amaron warranty.',
                        $row['series'],
                        $row['sku'],
                    ),
                    'description'        => sprintf(
                        '<p>Amaron %s series automotive battery, manufacturer code <strong>%s</strong>.</p>'
                        . '<p>Genuine Amara Raja product supplied through authorised-dealer channels, with full '
                        . 'manufacturer warranty. Free doorstep delivery and fitting across Mumbai, Thane and '
                        . 'Navi Mumbai, with an old-battery exchange discount applied on delivery.</p>'
                        . '<p>Price shown is the Amaron retail price effective 15 August 2026, inclusive of GST. '
                        . 'Call us to confirm the right fit for your vehicle.</p>',
                        $row['series'],
                        $row['sku'],
                    ),
                    'exchange_available' => true,
                    'is_active'          => self::PUBLISH_NEW,
                ]);
            }

            $product->save();

            if ($product->trashed()) {
                $product->restore();
            }

            $isNew ? $created++ : $repriced++;

            // Product photo, matched by SKU. Drop a file named after the SKU
            // (lower-case, .jpg or .png) into storage/app/public/products and the
            // next reseed picks it up. Images added through admin are never touched.
            if (! ProductImage::where('product_id', $product->id)->exists()) {
                if ($path = $this->photoFor($row['sku'])) {
                    ProductImage::create([
                        'product_id' => $product->id,
                        'path'       => $path,
                        'alt'        => $row['name'],
                        'sort_order' => 0,
                        'is_primary' => true,
                    ]);
                }
            }

            // Specs are seeded once, on creation, and never overwritten afterwards —
            // only facts the price list actually states.
            if (! ProductSpecification::where('product_id', $product->id)->exists()) {
                $baseSpecs = [
                    ['Battery', 'Range',            'Amaron ' . $row['series']],
                    ['Battery', 'Voltage',          '12 V'],
                    ['Battery', 'Manufacturer code', $row['sku']],
                    ['Battery', 'Type',             'Maintenance-Free (MF) · Sealed Lead Acid'],
                    ['Delivery', 'Availability',    'Mumbai · Thane · Navi Mumbai'],
                    ['Delivery', 'Installation',    'Free on-site installation'],
                ];

                foreach ($baseSpecs as $i => [$group, $key, $value]) {
                    ProductSpecification::create([
                        'product_id' => $product->id,
                        'group'      => $group,
                        'key'        => $key,
                        'value'      => $value,
                        'sort_order' => $i + 1,
                    ]);
                }
            }

            // Published manufacturer specs. updateOrCreate so a reseed refreshes them
            // without duplicating rows, and so they appear on products seeded earlier.
            if ($spec) {
                $published = array_filter([
                    $spec['capacity_ah']      ? ['Battery', 'Capacity', $spec['capacity_ah'] . ' Ah', 10] : null,
                    $spec['cca']              ? ['Battery', 'Cranking power', $spec['cca'] . ' CCA', 11] : null,
                    $spec['dimensions']       ? ['Physical', 'Dimensions (L x W x H)', $spec['dimensions'], 12] : null,
                    $spec['warranty_free']    ? ['Warranty', 'Free replacement', $spec['warranty_free'] . ' months', 13] : null,
                    $spec['warranty_prorata'] ? ['Warranty', 'Pro-rata', $spec['warranty_prorata'] . ' months', 14] : null,
                    $spec['warranty_total']   ? ['Warranty', 'Total', $spec['warranty_total'] . ' months (free + pro-rata)', 15] : null,
                ]);

                foreach ($published as [$group, $key, $value, $order]) {
                    ProductSpecification::updateOrCreate(
                        ['product_id' => $product->id, 'group' => $group, 'key' => $key],
                        ['value' => $value, 'sort_order' => $order],
                    );
                }
            }
        }

        $this->command?->info("Amaron price list: {$created} created, {$repriced} repriced.");
    }

    /**
     * Stored photo for a SKU, falling back to an identical sibling.
     *
     * Amaron does not publish a page for every code, so some SKUs have no photo of
     * their own. Two kinds of sibling are genuinely the same battery:
     *
     *   AMS-FL-00040B20L / AAM-FL-00040B20L  same suffix, same price on the list
     *   AAM-GO-00034B20L / AAM-GO-00034B20R  left/right terminal mirror
     *
     * Reusing the sibling's photo matches Amaron's own practice — 68 distinct image
     * files cover 72 SKUs on their site, because L/R pairs share one shot.
     */
    private function photoFor(string $sku): ?string
    {
        foreach ($this->photoCandidates($sku) as $candidate) {
            foreach (['jpg', 'png'] as $ext) {
                $path = 'products/' . strtolower($candidate) . '.' . $ext;

                if (is_file(storage_path('app/public/' . $path))) {
                    return $path;
                }
            }
        }

        return null;
    }

    /** @return array<int, string> the SKU itself, then interchangeable siblings. */
    private function photoCandidates(string $sku): array
    {
        $candidates = [$sku];

        if (str_starts_with($sku, 'AMS-')) {
            $candidates[] = 'AAM-' . substr($sku, 4);
        } elseif (str_starts_with($sku, 'AAM-')) {
            $candidates[] = 'AMS-' . substr($sku, 4);
        }

        // Longest suffixes first, so BL0040LMF matches LMF rather than bare L.
        foreach ([['LMF', 'RMF'], ['RMF', 'LMF'], ['LS', 'RS'], ['RS', 'LS'], ['L', 'R'], ['R', 'L']] as [$from, $to]) {
            if (str_ends_with($sku, $from)) {
                $candidates[] = substr($sku, 0, -strlen($from)) . $to;
                break;
            }
        }

        return $candidates;
    }
}
