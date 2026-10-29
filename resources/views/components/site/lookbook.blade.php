@props(['products'])

{{-- Editorial grid of pieces; each opens a quick-view dialog with its variations. --}}
<div class="mt-14 columns-2 gap-3 sm:gap-4 lg:columns-4">
    @foreach ($products as $product)
        @php $count = count(array_filter($product->variations ?? [], fn ($v) => filled($v['image'] ?? null))); @endphp
        <button type="button" data-look-open="look-{{ $product->id }}"
                class="group relative mb-3 block w-full break-inside-avoid overflow-hidden bg-platinum text-left sm:mb-4">
            <img src="{{ \App\Support\Media::url($product->image) }}" srcset="{{ \App\Support\Media::srcset($product->image) }}" sizes="(min-width: 1024px) 25vw, 50vw" alt="" loading="lazy"
                 @class([
                     'w-full object-cover object-top transition-transform duration-700 ease-out group-hover:scale-[1.04]',
                     'aspect-[3/4]' => $loop->index % 3 === 0,
                     'aspect-[4/5]' => $loop->index % 3 === 1,
                     'aspect-[2/3]' => $loop->index % 3 === 2,
                 ])>
            <span class="absolute inset-0 bg-gradient-to-t from-black/85 via-black/55 via-30% to-transparent to-60% transition-opacity group-hover:opacity-100"></span>
            <span class="scrim-text absolute inset-x-0 bottom-0 flex items-end justify-between gap-2 p-3 sm:gap-3 sm:p-5">
                <span>
                    <span class="block font-serif text-lg leading-tight font-bold text-white sm:text-2xl">{{ $product->name }}</span>
                    @if ($count)
                        <span class="mt-1 block text-xs text-white/80">{{ $count + 1 }} variations</span>
                    @endif
                </span>
                <span class="flex size-8 shrink-0 items-center justify-center bg-white/90 sm:size-9 text-ink transition-colors group-hover:bg-ecru" aria-hidden="true">
                    <x-site.icon name="add" class="text-xl" />
                </span>
            </span>
            <span class="sr-only">Quick view {{ $product->name }}</span>
        </button>
    @endforeach
</div>

@foreach ($products as $product)
    <x-site.quick-view :product="$product" />
@endforeach
