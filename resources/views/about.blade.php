@php use App\Support\Media; @endphp

@php $seo = \App\Models\Setting::page('about'); @endphp

<x-layouts.site :title="$seo['seo_title'] ?: 'About'" :description="$seo['seo_description'] ?: $about['intro']" :image="Media::url($seo['seo_image'])">
    <x-site.page-header :eyebrow="$about['eyebrow']" :title="$about['title']" :text="$about['intro']" />

    {{-- Story --}}
    <section class="wrap grid items-center gap-10 py-20 sm:py-28 lg:grid-cols-2 lg:gap-20">
        <img src="{{ Media::url($about['image'] ?? null, 'images/brand/onyansani.jpg') }}" srcset="{{ Media::srcset($about['image'] ?? null, 'images/brand/onyansani.jpg') }}" sizes="(min-width: 1024px) 50vw, 100vw" alt="{{ Media::alt($about['image'] ?? null, 'Onyansani on the runway') }}" loading="lazy"
             class="aspect-[4/5] w-full object-cover object-top">
        <div>
            <p class="eyebrow">Our Story</p>
            <h2 class="title-lg mt-3">{{ $about['story_title'] }}</h2>
            <div class="mt-6 space-y-5 text-lg leading-relaxed">
                @foreach (preg_split('/\n\s*\n/', trim($about['story'] ?? '')) as $paragraph)
                    <p>{{ $paragraph }}</p>
                @endforeach
            </div>
            <a href="{{ route('contact') }}" class="btn-dark mt-10">Start Your Piece</a>
        </div>
    </section>

    {{-- Vision, mission, values --}}
    <section class="bg-ink py-20 text-white/75 sm:py-28">
        <div class="wrap grid gap-12 lg:grid-cols-2 lg:gap-20">
            <div>
                <p class="eyebrow !text-ecru">Our Vision</p>
                <p class="mt-4 font-serif text-3xl leading-snug font-semibold text-white sm:text-4xl">{{ $about['vision'] }}</p>
            </div>
            <div>
                <p class="eyebrow !text-ecru">Our Mission</p>
                <p class="mt-4 text-lg leading-relaxed">{{ $about['mission'] }}</p>
            </div>
        </div>
        @if (! empty($about['values']))
            <div class="wrap mt-16 border-t border-white/15 pt-12">
                <p class="eyebrow !text-ecru">Core Values</p>
                <ul class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ($about['values'] as $value)
                        <li class="flex items-center gap-4 border border-white/15 p-5">
                            <x-site.icon :name="$value['icon'] ?? 'star'" class="text-3xl text-ecru" />
                            <span class="font-serif text-xl font-semibold text-white">{{ $value['title'] }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>
        @endif
    </section>

    {{-- Services --}}
    @if (! empty($about['services']))
        <section class="wrap py-20 sm:py-28">
            <x-site.heading :eyebrow="$about['services_eyebrow']" :title="$about['services_title']" />
            <ul class="mt-14 grid gap-px bg-platinum sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($about['services'] as $service)
                    <li class="bg-cultured p-8 sm:p-10">
                        <x-site.icon :name="$service['icon'] ?? 'checkroom'" class="text-4xl text-ecru-deep" />
                        <h3 class="mt-5 text-2xl">{{ $service['title'] }}</h3>
                        @if ($service['text'] ?? null)
                            <p class="mt-2 leading-relaxed">{{ $service['text'] }}</p>
                        @endif
                    </li>
                @endforeach
            </ul>
        </section>
    @endif

    {{-- Organisations --}}
    @if (! empty($about['clients']))
        <section class="bg-platinum py-20 sm:py-28">
            <div class="wrap grid items-center gap-12 lg:grid-cols-12">
                <div class="lg:col-span-5">
                    <p class="eyebrow">For Organisations</p>
                    <h2 class="title-lg mt-3">{{ $about['clients_title'] }}</h2>
                    @if ($about['clients_text'] ?? null)
                        <p class="mt-5 text-lg leading-relaxed">{{ $about['clients_text'] }}</p>
                    @endif
                    <a href="{{ route('contact') }}" class="btn-dark mt-8">Request A Quote</a>
                </div>
                <ul class="grid grid-cols-2 gap-3 lg:col-span-7">
                    @foreach ($about['clients'] as $client)
                        <li class="bg-lotion p-6 sm:p-8">
                            <x-site.icon :name="$client['icon'] ?? 'apartment'" class="text-3xl text-ecru-deep" />
                            <p class="mt-4 font-serif text-xl leading-tight font-semibold text-ink sm:text-2xl">{{ $client['title'] }}</p>
                        </li>
                    @endforeach
                </ul>
            </div>
        </section>
    @endif

    @if ($testimonials->isNotEmpty())
        <section class="wrap py-20 sm:py-28">
            <x-site.heading :eyebrow="$about['testimonials_eyebrow']" :title="$about['testimonials_title']" />
            <x-site.testimonials :testimonials="$testimonials" />
        </section>
    @endif

    {{-- Future --}}
    @if ($about['future'] ?? null)
        <section class="relative isolate overflow-hidden bg-charleston">
            <img src="{{ asset('images/brand/onyansani-hero-2.jpg') }}" srcset="{{ Media::srcset('images/brand/onyansani-hero-2.jpg') }}" sizes="100vw" alt="" loading="lazy" class="absolute inset-0 -z-10 size-full object-cover object-[50%_30%]">
            <div class="absolute inset-0 -z-10 bg-black/65"></div>
            <div class="wrap py-24 text-center sm:py-32">
                <x-site.heading :eyebrow="$about['future_eyebrow']" :title="$about['future_title']" :text="$about['future']" light />
                <a href="{{ route('collections.index') }}" class="btn-light mt-10">See The Collections</a>
            </div>
        </section>
    @endif
</x-layouts.site>
