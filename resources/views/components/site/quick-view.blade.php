@props(['product'])

@php
    use App\Support\Media;
    $site = \App\Models\Setting::group('site');
    $variations = collect($product->variations ?? [])->filter(fn ($v) => filled($v['image'] ?? null))->values();
    $whatsapp = $site['whatsapp'] ? 'https://wa.me/'.preg_replace('/\D/', '', $site['whatsapp']) : null;
    $message = "Hello Onyansani, I'm interested in \"{$product->name}\"";
@endphp

<dialog id="look-{{ $product->id }}" data-look aria-labelledby="look-{{ $product->id }}-title"
        class="m-auto w-[min(64rem,calc(100%-2rem))] focus:outline-none focus-visible:outline-none max-h-[calc(100svh-2rem)] overflow-y-auto bg-cultured p-0 text-body backdrop:bg-black/70 backdrop:backdrop-blur-sm open:animate-[look-in_.25s_ease-out]">
    <div class="grid md:grid-cols-2">
        <div class="relative bg-platinum">
            <img src="{{ Media::webp($product->image) }}" alt="{{ Media::alt($product->image, $product->name) }}" data-look-image loading="lazy"
                 class="aspect-[4/5] size-full object-cover object-top md:aspect-auto md:h-full md:max-h-[80svh]">
        </div>

        <div class="flex flex-col p-6 sm:p-10">
            <div class="flex items-start justify-between gap-4">
                <div>
                    @if ($product->category)
                        <p class="eyebrow">{{ $product->category->name }}</p>
                    @endif
                    <h2 id="look-{{ $product->id }}-title" class="title-md mt-2">{{ $product->name }}</h2>
                </div>
                <button type="button" data-look-close class="-mt-1 -mr-2 p-2 text-ink hover:text-ecru-deep" aria-label="Close">
                    <x-site.icon name="close" class="text-3xl" />
                </button>
            </div>

            @if ($product->show_price && $product->price)
                <p class="mt-3 text-lg font-medium text-ink">GH₵ {{ number_format($product->price, 2) }}</p>
            @endif

            @if ($product->summary)
                <p class="mt-5 leading-relaxed">{{ $product->summary }}</p>
            @endif

            @if ($variations->isNotEmpty())
                <div class="mt-8">
                    <p class="text-sm font-medium text-ink">
                        Showing <span class="font-normal text-body" data-look-label>{{ $product->name }}</span>
                    </p>
                    <p class="mt-1 min-h-5 text-sm text-ecru-deep" data-look-note></p>
                    <div class="mt-3 flex flex-wrap gap-2" role="list">
                        <button type="button" role="listitem" data-look-variation aria-pressed="true"
                                data-src="{{ Media::webp($product->image) }}" data-label="{{ $product->name }}" data-note=""
                                class="size-16 overflow-hidden bg-platinum ring-offset-2 ring-offset-cultured aria-pressed:ring-1 aria-pressed:ring-ink">
                            <img src="{{ Media::webp($product->image, null, 480) }}" alt="Original" loading="lazy" class="size-full object-cover object-top">
                        </button>
                        @foreach ($variations as $variation)
                            <button type="button" role="listitem" data-look-variation aria-pressed="false"
                                    data-src="{{ Media::webp($variation['image']) }}" data-label="{{ $variation['label'] }}" data-note="{{ $variation['note'] ?? '' }}"
                                    class="size-16 overflow-hidden bg-platinum ring-offset-2 ring-offset-cultured aria-pressed:ring-1 aria-pressed:ring-ink"
                                    title="{{ $variation['label'] }}">
                                <img src="{{ Media::webp($variation['image'], null, 480) }}" alt="{{ $variation['label'] }}" loading="lazy" class="size-full object-cover object-top">
                            </button>
                        @endforeach
                    </div>
                </div>
            @endif

            <div class="mt-auto flex flex-col gap-3 pt-10">
                @if ($whatsapp)
                    <a href="{{ $whatsapp }}?text={{ rawurlencode($message) }}" target="_blank" rel="noopener" class="btn-dark"
                       data-look-whatsapp data-base="{{ $whatsapp }}" data-message="{{ $message }}">
                        <x-site.icon name="chat" class="text-xl" /> Enquire on WhatsApp
                    </a>
                @endif
                <a href="{{ route('products.show', $product) }}" class="btn-outline">View full details</a>
            </div>
        </div>
    </div>
</dialog>
