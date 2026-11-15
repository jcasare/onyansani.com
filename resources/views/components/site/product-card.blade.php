@props(['product', 'quickView' => true])

<article class="group relative">
    <a href="{{ route('products.show', $product) }}" class="block">
        <div class="aspect-[4/5] overflow-hidden bg-platinum">
            <img src="{{ \App\Support\Media::url($product->image) }}" srcset="{{ \App\Support\Media::srcset($product->image) }}" sizes="(min-width: 1280px) 25vw, (min-width: 1024px) 33vw, 50vw" alt="{{ \App\Support\Media::alt($product->image, $product->name) }}" loading="lazy"
                 class="size-full object-cover object-top transition-transform duration-700 ease-out group-hover:scale-[1.03]">
        </div>
        <div class="mt-4 flex items-baseline justify-between gap-4">
            <h3 class="font-serif text-2xl font-bold text-ink">{{ $product->name }}</h3>
            @if ($product->show_price && $product->price)
                <p class="shrink-0 text-sm font-medium text-ink">GH₵ {{ number_format($product->price, 2) }}</p>
            @endif
        </div>
        @if ($product->category)
            <p class="mt-1 text-sm">{{ $product->category->name }}</p>
        @endif
    </a>

    @if ($quickView)
        <button type="button" data-look-open="look-{{ $product->id }}"
                class="absolute top-3 right-3 flex items-center gap-1.5 bg-white/95 px-3 py-2 text-xs font-medium text-ink opacity-100 shadow-sm transition-opacity hover:bg-ecru focus-visible:opacity-100 lg:opacity-0 lg:group-hover:opacity-100">
            <x-site.icon name="visibility" class="text-base" /> Quick view
        </button>
        <x-site.quick-view :product="$product" />
    @endif
</article>
