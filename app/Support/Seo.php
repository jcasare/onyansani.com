<?php

namespace App\Support;

use App\Models\Post;
use App\Models\Product;
use App\Models\Setting;
use Illuminate\Support\Str;

/**
 * schema.org structured data so search engines understand the business,
 * its products and its articles.
 */
class Seo
{
    public static function business(): array
    {
        $site = Setting::group('site');

        return array_filter([
            '@context' => 'https://schema.org',
            '@type' => 'ClothingStore',
            '@id' => url('/').'#business',
            'name' => $site['name'],
            'legalName' => 'Onyansani Enterprise',
            'slogan' => $site['tagline'],
            'description' => $site['meta_description'],
            'url' => url('/'),
            'logo' => asset('images/brand/logo-on-light.png'),
            'image' => Media::url(Setting::get('home.hero.slides.0.image'), 'images/brand/onyansani-hero-2.jpg'),
            'telephone' => $site['phone'],
            'email' => $site['email'],
            'address' => $site['address'] ? [
                '@type' => 'PostalAddress',
                'streetAddress' => 'North Legon',
                'addressLocality' => 'Accra',
                'addressCountry' => 'GH',
            ] : null,
            'areaServed' => ['Ghana', 'Worldwide'],
            'sameAs' => array_values(array_filter([$site['facebook'], $site['instagram'], $site['x'], $site['tiktok']])),
        ]);
    }

    public static function product(Product $product): array
    {
        $images = collect([$product->image])
            ->merge($product->gallery ?? [])
            ->merge(collect($product->variations ?? [])->pluck('image'))
            ->filter()->unique()->map(fn ($path) => Media::url($path))->values()->all();

        return array_filter([
            '@context' => 'https://schema.org',
            '@type' => 'Product',
            'name' => $product->name,
            'description' => $product->summary ?? Str::limit(strip_tags((string) $product->description), 300),
            'image' => $images,
            'url' => route('products.show', $product),
            'category' => $product->category?->name,
            'brand' => ['@type' => 'Brand', 'name' => 'Onyansani'],
            'offers' => $product->show_price && $product->price ? [
                '@type' => 'Offer',
                'price' => (string) $product->price,
                'priceCurrency' => 'GHS',
                'availability' => 'https://schema.org/MadeToOrder',
                'seller' => ['@id' => url('/').'#business'],
            ] : null,
        ]);
    }

    public static function article(Post $post): array
    {
        return array_filter([
            '@context' => 'https://schema.org',
            '@type' => 'BlogPosting',
            'headline' => $post->title,
            'description' => $post->excerpt,
            'image' => $post->cover_image ? [Media::url($post->cover_image)] : null,
            'datePublished' => $post->published_at?->toAtomString(),
            'dateModified' => $post->updated_at?->toAtomString(),
            'mainEntityOfPage' => route('journal.show', $post),
            'author' => ['@type' => 'Organization', 'name' => 'Onyansani', 'url' => url('/')],
            'publisher' => ['@id' => url('/').'#business'],
        ]);
    }

    /**
     * @param  array<string, string>  $trail  name => url
     */
    public static function breadcrumbs(array $trail): array
    {
        return [
            '@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            'itemListElement' => collect($trail)->keys()->map(fn ($name, $i) => [
                '@type' => 'ListItem',
                'position' => $i + 1,
                'name' => $name,
                'item' => $trail[$name],
            ])->all(),
        ];
    }
}
