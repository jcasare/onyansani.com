@php
    use App\Support\Media;
    $site = \App\Models\Setting::group('site');
    $images = collect([$product->image])->merge($product->gallery ?? [])->filter()
        ->map(fn ($path) => ['src' => $path, 'label' => null])
        ->merge(collect($product->variations ?? [])->filter(fn ($v) => filled($v['image'] ?? null))->map(fn ($v) => ['src' => $v['image'], 'label' => $v['label']]))
        ->values();
    $variations = collect($product->variations ?? [])->filter(fn ($v) => filled($v['label'] ?? null));
    $whatsappText = rawurlencode("Hello Onyansani, I'm interested in \"{$product->name}\". ".route('products.show', $product));
    $whatsapp = $site['whatsapp'] ? 'https://wa.me/'.preg_replace('/\D/', '', $site['whatsapp']).'?text='.$whatsappText : null;
@endphp

<x-layouts.site :title="$product->seo_title ?: $product->name" :description="$product->seo_description ?: $product->summary" :image="Media::url($product->image)">
    @push('head')
        <x-site.json-ld :data="\App\Support\Seo::product($product)" />
        <x-site.json-ld :data="\App\Support\Seo::breadcrumbs(array_filter([
            'Collections' => route('collections.index'),
            $product->category?->name ?? '' => $product->category ? route('collections.show', $product->category) : null,
            $product->name => route('products.show', $product),
        ]))" />
    @endpush

    <nav class="wrap pt-8 text-sm" aria-label="Breadcrumb">
        <ol class="flex flex-wrap items-center gap-1.5">
            <li><a href="{{ route('collections.index') }}" class="hover:text-ink">Collections</a></li>
            @if ($product->category)
                <li aria-hidden="true">/</li>
                <li><a href="{{ route('collections.show', $product->category) }}" class="hover:text-ink">{{ $product->category->name }}</a></li>
            @endif
            <li aria-hidden="true">/</li>
            <li class="text-ink" aria-current="page">{{ $product->name }}</li>
        </ol>
    </nav>

    <section class="wrap grid gap-10 py-10 lg:grid-cols-12 lg:gap-16 lg:py-14">
        <div class="lg:col-span-7" data-gallery>
            <div class="aspect-[4/5] overflow-hidden bg-platinum">
                @if ($images->isNotEmpty())
                    <img src="{{ Media::webp($images->first()['src']) }}" alt="{{ Media::alt($images->first()['src'], $product->name) }}" data-gallery-main fetchpriority="high" class="size-full object-cover object-top">
                @endif
            </div>
            @if ($images->count() > 1)
                <div class="mt-3 grid grid-cols-5 gap-3">
                    @foreach ($images as $i => $image)
                        <button type="button" data-gallery-thumb data-src="{{ Media::webp($image['src']) }}" aria-current="{{ $i === 0 ? 'true' : 'false' }}" @if ($image['label']) title="{{ $image['label'] }}" @endif
                                class="aspect-square overflow-hidden bg-platinum opacity-60 transition-opacity hover:opacity-100 aria-[current=true]:opacity-100 aria-[current=true]:outline aria-[current=true]:outline-ink">
                            <img src="{{ Media::webp($image['src'], null, 480) }}" alt="{{ $image['label'] ?? 'View image '.($i + 1) }}" loading="lazy" class="size-full object-cover">
                        </button>
                    @endforeach
                </div>
            @endif
        </div>

        <div class="lg:col-span-5 lg:sticky lg:top-28 lg:self-start">
            @if ($product->category)
                <p class="eyebrow">{{ $product->category->name }}</p>
            @endif
            <h1 class="title-lg mt-3">{{ $product->name }}</h1>
            @if ($product->show_price && $product->price)
                <p class="mt-4 text-xl font-medium text-ink">GH₵ {{ number_format($product->price, 2) }}</p>
            @endif
            @if ($product->summary)
                <p class="mt-6 text-lg leading-relaxed">{{ $product->summary }}</p>
            @endif

            @if ($variations->isNotEmpty())
                <div class="mt-8">
                    <p class="text-sm font-medium text-ink">Available variations</p>
                    <ul class="mt-3 flex flex-wrap gap-2">
                        @foreach ($variations as $variation)
                            <li class="border border-platinum bg-white px-3 py-1.5 text-sm text-ink" @if ($variation['note'] ?? null) title="{{ $variation['note'] }}" @endif>{{ $variation['label'] }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="mt-8 flex flex-col gap-3">
                @if ($whatsapp)
                    <a href="{{ $whatsapp }}" target="_blank" rel="noopener" class="btn-dark"><x-site.icon name="chat" class="text-xl" /> Enquire on WhatsApp</a>
                @endif
                @if ($site['phone'])
                    <a href="tel:{{ preg_replace('/[^\d+]/', '', $site['phone']) }}" class="btn-outline"><x-site.icon name="call" class="text-xl" /> Call us</a>
                @endif
            </div>

            <ul class="mt-8 space-y-3 border-t border-platinum pt-8 text-sm">
                <li class="flex gap-3"><x-site.icon name="straighten" class="text-xl text-ecru-deep" /> Made to your measurements</li>
                <li class="flex gap-3"><x-site.icon name="palette" class="text-xl text-ecru-deep" /> Fabric and colour options available</li>
                <li class="flex gap-3"><x-site.icon name="local_shipping" class="text-xl text-ecru-deep" /> Delivery across Ghana and abroad</li>
            </ul>

            @if ($product->description)
                <div class="prose-site mt-10 border-t border-platinum pt-8 !text-base">{{ \App\Support\Html::clean($product->description) }}</div>
            @endif
        </div>
    </section>

    @if ($related->isNotEmpty())
        <section class="border-t border-platinum py-20 sm:py-24">
            <div class="wrap">
                <x-site.heading eyebrow="Related Pieces" title="You May Also Love" />
                <div class="mt-12 grid grid-cols-2 gap-x-4 gap-y-10 lg:grid-cols-4">
                    @foreach ($related as $item)
                        <x-site.product-card :product="$item" />
                    @endforeach
                </div>
            </div>
        </section>
    @endif
</x-layouts.site>
