@php
    use App\Support\Media;
    $hero = $home['hero'];
    // Older saves had a single hero image/title before the carousel existed.
    $slides = array_values(array_filter($hero['slides'] ?? [], fn ($s) => filled($s['title'] ?? null)))
        ?: [['image' => $hero['image'] ?? null, 'title' => $hero['title'] ?? '', 'text' => $hero['text'] ?? null]];
    $edit = $home['edit'];
    $statement = $home['statement'];
    $difference = $home['difference'];
    $cta = $home['cta'];
@endphp

@php $seo = \App\Models\Setting::page('home'); @endphp

<x-layouts.site :title="$seo['seo_title']" :description="$seo['seo_description']" :image="Media::url($seo['seo_image'] ?: ($slides[0]['image'] ?? null), 'images/brand/onyansani-hero-2.jpg')">

    @push('head')
        <link rel="preload" as="image" fetchpriority="high" imagesizes="100vw"
              imagesrcset="{{ Media::srcset($slides[0]['image'] ?? null, 'images/brand/onyansani-hero-2.jpg') }}">
    @endpush

    {{-- Hero carousel: full-bleed photos with text on a gradient so the outfits stay visible --}}
    <section class="relative isolate h-[88svh] min-h-[560px] max-h-[900px] overflow-hidden bg-charleston cursor-grab"
             data-carousel data-interval="{{ max(3, (int) ($hero['interval'] ?? 6)) }}" aria-roledescription="carousel" aria-label="Featured looks">
        @foreach ($slides as $i => $slide)
            <div @class(['absolute inset-0 flex items-end transition-opacity duration-1000 ease-out', 'opacity-0 pointer-events-none' => $i > 0])
                 data-slide aria-roledescription="slide" aria-label="{{ $i + 1 }} of {{ count($slides) }}" @if ($i > 0) aria-hidden="true" inert @endif>
                @php
                    $slideImage = [$slide['image'] ?? null, $i % 2 ? 'images/brand/onyansani-hero-1.jpg' : 'images/brand/onyansani-hero-2.jpg'];
                    $focus = [
                        'top' => 'object-[50%_12%]',
                        'center' => 'object-[46%_20%] md:object-[50%_25%]',
                        'bottom' => 'object-[50%_85%]',
                        'far_left' => 'object-[18%_0%]',
                        'left' => 'object-[34%_5%]',
                        'right' => 'object-[66%_25%]',
                    ][$slide['focus'] ?? 'center'] ?? 'object-center';
                    // Upright photos sit on the right half on desktop so the whole outfit shows.
                    $portrait = Media::isPortrait(...$slideImage);
                    // Subject on the left of a wide photo: on desktop the photo moves right, leaving room for the text.
                    $shifted = ! $portrait && in_array($slide['focus'] ?? null, ['left', 'far_left']);
                @endphp
                @if ($portrait || $shifted)
                    <img src="{{ Media::webp($slideImage[0], $slideImage[1], 480) }}" alt="" aria-hidden="true" loading="lazy"
                         class="absolute inset-0 -z-20 hidden size-full scale-110 object-cover opacity-60 blur-2xl md:block">
                @endif
                <img src="{{ Media::url(...$slideImage) }}" srcset="{{ Media::srcset(...$slideImage) }}" sizes="100vw" alt=""
                     @class([
                         'absolute inset-0 -z-10 size-full origin-top scale-105 object-cover transition-transform duration-[7000ms] ease-out',
                         $focus,
                         'md:left-auto md:w-1/2 md:object-top lg:w-[46%]' => $portrait,
                         'md:left-auto md:w-[76%] md:[mask-image:linear-gradient(to_right,transparent,black_24%)]' => $shifted && $slide['focus'] === 'left',
                         'md:left-auto md:w-[66%] md:[mask-image:linear-gradient(to_right,transparent,black_22%)]' => $shifted && $slide['focus'] === 'far_left',
                     ])
                     data-slide-image @if ($i === 0) fetchpriority="high" @else loading="lazy" @endif>
                <div class="absolute inset-0 -z-10 bg-gradient-to-t from-black/90 via-black/60 via-45% to-transparent to-80% lg:bg-gradient-to-r lg:from-black/85 lg:via-black/60 lg:via-45% lg:to-transparent lg:to-85%"></div>

                <div class="wrap pb-24 sm:pb-24 md:pb-28">
                    <div @class([
                        'scrim-text max-w-3xl text-center md:text-left',
                        'md:max-w-xl lg:max-w-2xl xl:max-w-3xl' => ! $shifted,
                        'md:max-w-lg lg:max-w-xl' => $shifted,
                    ])>
                        @if ($i === 0)
                            <h1 class="font-serif text-[2.6rem] leading-[1.02] font-bold !text-white sm:text-6xl lg:text-7xl">{{ $slide['title'] }}</h1>
                        @else
                            <h2 class="font-serif text-[2.6rem] leading-[1.02] font-bold !text-white sm:text-6xl lg:text-7xl">{{ $slide['title'] }}</h2>
                        @endif
                        @if ($slide['text'] ?? null)
                            <p class="mx-auto mt-5 max-w-xl text-[15px] leading-relaxed text-white sm:text-lg md:mx-0">{{ $slide['text'] }}</p>
                        @endif
                        <div class="mt-8 flex flex-col gap-3 sm:flex-row sm:justify-center md:justify-start">
                            @if ($hero['primary']['label'] ?? null)
                                <a href="{{ $hero['primary']['url'] }}" class="btn-light">{{ $hero['primary']['label'] }}</a>
                            @endif
                            @if ($hero['secondary']['label'] ?? null)
                                <a href="{{ $hero['secondary']['url'] }}" class="btn-ghost">{{ $hero['secondary']['label'] }}</a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        @endforeach

        @if (count($slides) > 1)
            <div class="absolute inset-x-0 bottom-0 z-10">
                <div class="wrap flex items-center justify-center gap-4 pb-6 md:justify-between md:pb-8">
                    <div class="flex items-center gap-2" role="group" aria-label="Choose slide">
                        @foreach ($slides as $i => $slide)
                            <button type="button" data-carousel-dot aria-label="Show slide {{ $i + 1 }}" aria-current="{{ $i === 0 ? 'true' : 'false' }}"
                                    class="group flex h-6 items-center">
                                <span class="block h-0.5 w-8 bg-white/40 transition-all group-hover:bg-white/80 group-aria-[current=true]:w-12 group-aria-[current=true]:bg-white"></span>
                            </button>
                        @endforeach
                    </div>
                    <div class="hidden items-center gap-1 md:flex">
                        <button type="button" data-carousel-toggle aria-label="Pause slideshow" class="flex size-10 items-center justify-center text-white/80 hover:text-white">
                            <span data-carousel-pause-icon><x-site.icon name="pause" class="text-2xl" /></span><span data-carousel-play-icon hidden><x-site.icon name="play_arrow" class="text-2xl" /></span>
                        </button>
                        <button type="button" data-carousel-prev aria-label="Previous slide" class="flex size-10 items-center justify-center border border-white/40 text-white transition-colors hover:bg-white hover:text-ink">
                            <x-site.icon name="arrow_back" class="text-2xl" />
                        </button>
                        <button type="button" data-carousel-next aria-label="Next slide" class="flex size-10 items-center justify-center border border-white/40 text-white transition-colors hover:bg-white hover:text-ink">
                            <x-site.icon name="arrow_forward" class="text-2xl" />
                        </button>
                    </div>
                </div>
            </div>
        @endif
    </section>

    {{-- This season's edit --}}
    <section class="wrap py-16 sm:py-24">
        <div class="grid items-center overflow-hidden bg-white lg:grid-cols-2">
            <div class="order-2 px-6 py-14 text-center sm:px-14 lg:order-1 lg:py-24">
                <x-site.heading :eyebrow="$edit['eyebrow']" :title="$edit['title']" :text="$edit['text']" />
                @if ($edit['button']['label'] ?? null)
                    <a href="{{ $edit['button']['url'] }}" class="btn-dark mt-10">{{ $edit['button']['label'] }}</a>
                @endif
            </div>
            <figure class="relative order-1 lg:order-2">
                <img src="{{ Media::url($edit['image'] ?? null, 'images/brand/onyansani-hero-sect-2-img.jpg') }}" srcset="{{ Media::srcset($edit['image'] ?? null, 'images/brand/onyansani-hero-sect-2-img.jpg') }}" sizes="(min-width: 1024px) 50vw, 100vw"
                     alt="{{ Media::alt($edit['image'] ?? null, $edit['caption'] ?? '') }}" loading="lazy"
                     class="aspect-[4/3] w-full object-cover lg:aspect-auto lg:h-[640px]">
                @if ($edit['caption'] ?? null)
                    <figcaption class="px-6 pt-4 text-center font-serif text-xl font-bold text-ink lg:absolute lg:right-6 lg:bottom-6 lg:p-0 lg:text-right lg:text-2xl">{{ $edit['caption'] }}</figcaption>
                @endif
            </figure>
        </div>
    </section>

    {{-- Statement: the band takes the photo's own 2:1 shape on desktop so nothing is cropped;
         on phones the photo fades into the band and the text sits on the fade. --}}
    <section class="bg-charleston">
        <div class="relative md:aspect-[2/1] md:max-h-[760px] md:w-full">
            <img src="{{ Media::url($statement['image'] ?? null, 'images/brand/img-left.jpg') }}" srcset="{{ Media::srcset($statement['image'] ?? null, 'images/brand/img-left.jpg') }}" sizes="100vw" alt="" loading="lazy"
                 class="aspect-[4/5] w-full object-cover object-[6%_top] sm:aspect-[4/3] sm:object-[10%_top] md:absolute md:inset-0 md:aspect-auto md:size-full md:object-[left_top]">
            <div class="pointer-events-none absolute inset-x-0 bottom-0 h-1/2 bg-gradient-to-t from-charleston via-charleston/85 via-35% to-transparent md:inset-0 md:h-auto md:bg-gradient-to-r md:from-transparent md:from-40% md:via-transparent md:to-charleston/80"></div>
            <div class="wrap absolute inset-x-0 bottom-0 pb-10 sm:pb-14 md:inset-0 md:flex md:items-center md:justify-end md:pb-0">
                <p class="text-center font-serif text-[1.75rem] leading-tight font-bold text-white sm:text-4xl md:max-w-md md:text-left lg:max-w-xl lg:text-5xl">{{ $statement['title'] }}</p>
            </div>
        </div>
    </section>

    {{-- Lookbook --}}
    @if ($featured->isNotEmpty())
        <section class="wrap py-20 sm:py-28" id="lookbook">
            <x-site.heading :eyebrow="$home['lookbook']['eyebrow'] ?? null" :title="$home['lookbook']['title'] ?? 'Style In Motion'" :text="$home['lookbook']['text'] ?? null" />
            <x-site.lookbook :products="$featured" />
            @if ($home['lookbook']['button']['label'] ?? null)
                <div class="mt-14 text-center">
                    <a href="{{ $home['lookbook']['button']['url'] }}" class="btn-dark">{{ $home['lookbook']['button']['label'] }}</a>
                </div>
            @endif
        </section>
    @endif

    {{-- The Onyansani difference: heading and action on the left, the four reasons as a quiet 2x2 list --}}
    <section class="bg-platinum py-20 sm:py-28">
        <div class="wrap grid gap-12 lg:grid-cols-12 lg:gap-16">
            <div class="lg:col-span-5">
                <x-site.heading :eyebrow="$difference['eyebrow']" :title="$difference['title']" :text="$difference['text'] ?? null" align="left" />
                @if ($difference['footer'] ?? null)
                    <p class="mt-6 max-w-md text-lg leading-relaxed">{{ $difference['footer'] }}</p>
                @endif
                @if ($difference['button']['label'] ?? null)
                    <a href="{{ $difference['button']['url'] }}" class="btn-dark mt-8">{{ $difference['button']['label'] }}</a>
                @endif
            </div>

            @if (! empty($difference['items']))
                <ul class="grid gap-x-10 sm:grid-cols-2 lg:col-span-7">
                    @foreach ($difference['items'] as $item)
                        <li class="border-t border-ink/10 pt-6 pb-8">
                            <x-site.icon :name="$item['icon'] ?? 'star'" class="text-3xl text-ecru-deep" />
                            <h3 class="mt-4 text-2xl">{{ $item['title'] }}</h3>
                            @if ($item['text'] ?? null)
                                <p class="mt-2 leading-relaxed">{{ $item['text'] }}</p>
                            @endif
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>
    </section>

    {{-- Designed for every occasion --}}
    @if ($occasions->isNotEmpty())
        <section class="wrap py-20 sm:py-28">
            <x-site.heading :eyebrow="$home['occasions']['eyebrow']" :title="$home['occasions']['title']" />
            <div class="mt-14 grid gap-6 md:grid-cols-3 md:gap-4">
                @foreach ($occasions as $category)
                    <a href="{{ route('collections.show', $category) }}" class="group block">
                        <div class="aspect-[4/5] overflow-hidden bg-platinum">
                            <img src="{{ Media::url($category->image) }}" srcset="{{ Media::srcset($category->image) }}" sizes="(min-width: 768px) 33vw, 100vw" alt="" loading="lazy"
                                 class="size-full object-cover object-top transition-transform duration-700 ease-out group-hover:scale-[1.03]">
                        </div>
                        <div class="mt-4 flex flex-col gap-1 lg:flex-row lg:items-baseline lg:justify-between lg:gap-3">
                            <h3 class="font-serif text-3xl font-semibold !text-ecru-deep transition-colors group-hover:!text-ink">{{ $category->name }}</h3>
                            @if ($category->tagline)
                                <p class="font-serif text-lg font-semibold text-ink lg:shrink-0">( {{ $category->tagline }} )</p>
                            @endif
                        </div>
                    </a>
                @endforeach
            </div>
            @if ($home['occasions']['text'] ?? null)
                <p class="mx-auto mt-12 max-w-2xl text-center leading-relaxed">{{ $home['occasions']['text'] }}</p>
            @endif
            @if ($home['occasions']['button']['label'] ?? null)
                <div class="mt-8 text-center">
                    <a href="{{ $home['occasions']['button']['url'] }}" class="btn-dark">{{ $home['occasions']['button']['label'] }}</a>
                </div>
            @endif
        </section>
    @endif

    {{-- Journal --}}
    @if ($posts->isNotEmpty())
        <section class="bg-platinum py-20 sm:py-28">
            <div class="wrap">
                <x-site.heading :eyebrow="$home['journal']['eyebrow']" :title="$home['journal']['title']" :text="$home['journal']['text']" />
                <div class="mt-14 grid gap-12 md:grid-cols-3 md:gap-6">
                    @foreach ($posts as $post)
                        <x-site.post-card :post="$post" />
                    @endforeach
                </div>
                @if ($home['journal']['button']['label'] ?? null)
                    <div class="mt-14 text-center">
                        <a href="{{ $home['journal']['button']['url'] }}" class="btn-dark">{{ $home['journal']['button']['label'] }}</a>
                    </div>
                @endif
            </div>
        </section>
    @endif

    {{-- Testimonials --}}
    @if ($testimonials->isNotEmpty())
        <section class="wrap py-20 sm:py-28">
            <x-site.heading :eyebrow="$home['testimonials']['eyebrow']" :title="$home['testimonials']['title']" />
            <x-site.testimonials :testimonials="$testimonials" />
            @if ($home['testimonials']['text'] ?? null)
                <p class="mx-auto mt-12 max-w-2xl text-center">{{ $home['testimonials']['text'] }}</p>
            @endif
        </section>
    @endif

    {{-- Call to action --}}
    <section class="relative isolate overflow-hidden bg-charleston">
        <img src="{{ Media::url($cta['image'] ?? null, 'images/brand/onyansani-hero-1.jpg') }}" srcset="{{ Media::srcset($cta['image'] ?? null, 'images/brand/onyansani-hero-1.jpg') }}" sizes="100vw" alt="" loading="lazy"
             class="absolute inset-0 -z-10 size-full object-cover object-[50%_30%]">
        <div class="absolute inset-0 -z-10 bg-black/60"></div>
        <div class="wrap py-24 text-center sm:py-36">
            <x-site.heading :eyebrow="$cta['eyebrow'] ?? null" :title="$cta['title']" :text="$cta['text']" light />
            @if ($cta['button']['label'] ?? null)
                <a href="{{ $cta['button']['url'] }}" class="btn-light mt-10">{{ $cta['button']['label'] }}</a>
            @endif
        </div>
    </section>

</x-layouts.site>
