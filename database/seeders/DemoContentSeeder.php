<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Faq;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Sample products built from the brand photos so the Lookbook has something to show.
 * Rename or replace them in the dashboard. FAQs are added as unpublished drafts.
 *
 *   php artisan db:seed --class=DemoContentSeeder
 */
class DemoContentSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            ['Stylish Blue Tunic', 'traditional-wear', 'blue-tunic-lounge.jpg', 'Royal blue tunic with a hand-finished chevron yoke in white embroidery.', []],
            ['Runway Cowl Set', 'bespoke-design', 'onyansani-hero-2.jpg', 'A draped cowl-neck top and tapered trouser, cut for movement.', [['Coral', 'onyansani-hero-2.jpg', 'Shown on the runway'], ['Charcoal', 'onyansani-hero-1.jpg', null]]],
            ['Midnight Agbada Lite', 'bespoke-design', 'onyansani-sect-2-img.jpg', 'A clean, collarless two-piece in deep black with a tonal crest.', []],
            ['Heritage Blue Smock', 'traditional-wear', 'onyansani.jpg', 'Navy smock with hand-set check panels across the shoulders.', [['Navy & Red Check', 'onyansani.jpg', null]]],
            ['Steel Frock Coat', 'corporate-wear', 'corporate.jpg', 'A long-line coat in steel blue for occasions that call for presence.', []],
            ['Stone Tunic Set', 'casual-wear', 'onyansani-hero-1.jpg', 'Textured tunic and trouser with utility pockets.', [['Stone Grey', 'onyansani-hero-1.jpg', null], ['Coral', 'onyansani-hero-2.jpg', 'Limited run']]],
            ['One-Shoulder Drape Dress', 'bespoke-design', 'onyansani-hero-sect-2-img.jpg', 'Sculpted one-shoulder dress with a cascading print drape.', []],
            ['Print Hooded Cape', 'casual-wear', 'img-left.jpg', 'Oversized hooded cape in bold circular wax print.', []],
        ];

        foreach ($products as $i => [$name, $category, $image, $summary, $variations]) {
            Product::firstOrCreate(['slug' => Str::slug($name)], [
                'name' => $name,
                'category_id' => Category::where('slug', $category)->value('id'),
                'summary' => $summary,
                'description' => "<p>{$summary} Every piece is made to order. Share your measurements and preferred fabric and we will guide you through the rest.</p>",
                'image' => $this->copy($image),
                'variations' => array_map(fn ($v) => ['label' => $v[0], 'image' => $this->copy($v[1]), 'note' => $v[2]], $variations),
                'is_featured' => $i < 4,
                'is_published' => true,
                'sort_order' => $i,
            ]);
        }

        $faqs = [
            ['How long does a bespoke piece take?', 'Most bespoke pieces take two to four weeks from measurements to final fitting, depending on fabric and detail.'],
            ['Do you take corporate and group orders?', 'Yes. We make uniforms and coordinated wear for organisations, weddings and events. Contact us with numbers and dates.'],
            ['Can I order from outside Ghana?', 'Yes. We can work from your measurements and arrange delivery abroad.'],
        ];

        foreach ($faqs as $i => [$question, $answer]) {
            Faq::firstOrCreate(['question' => $question], ['answer' => $answer, 'is_published' => false, 'sort_order' => $i]);
        }
    }

    /**
     * Where the person stands in each brand photo (0 = left edge, 1 = right edge),
     * so portrait crops keep them in frame.
     *
     * @var array<string, float>
     */
    protected array $focus = [
        'img-left.jpg' => 0.24,
        'blue-tunic-lounge.jpg' => 0.36,
        'onyansani-hero-1.jpg' => 0.47,
        'onyansani-hero-2.jpg' => 0.44,
        'onyansani-hero-sect-2-img.jpg' => 0.52,
    ];

    /**
     * Copy a brand photo to the public disk, cropped to the 4:5 portrait shape product cards use.
     */
    protected function copy(string $file): string
    {
        $path = "products/{$file}";
        $disk = Storage::disk('public');

        if ($disk->exists($path)) {
            return $path;
        }

        $source = imagecreatefromjpeg(public_path("images/brand/{$file}"));
        [$w, $h] = [imagesx($source), imagesy($source)];

        // Largest 4:5 window that fits, centred on the subject horizontally and kept at the top.
        $cropH = min($h, (int) round($w * 5 / 4));
        $cropW = (int) round($cropH * 4 / 5);
        $x = (int) round(min(max(($this->focus[$file] ?? 0.5) * $w - $cropW / 2, 0), $w - $cropW));

        $target = imagecreatetruecolor(1200, 1500);
        imagecopyresampled($target, $source, 0, 0, $x, 0, 1200, 1500, $cropW, $cropH);

        ob_start();
        imagejpeg($target, null, 82);
        $disk->put($path, ob_get_clean());

        return $path;
    }
}