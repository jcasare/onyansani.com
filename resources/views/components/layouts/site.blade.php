@props(['title' => null, 'description' => null, 'image' => null, 'canonical' => null, 'ogType' => null])

@php
    $site = \App\Models\Setting::group('site');
    $pageTitle = $title ? $title.' | '.$site['name'] : $site['name'].' | '.$site['tagline'];
    $metaDescription = strip_tags($description ?: $site['meta_description']);
    $shareImage = $image ?: \App\Support\Media::url(\App\Models\Setting::get('home.hero.slides.0.image'), 'images/brand/onyansani-hero-2.jpg');
    $whatsapp = $site['whatsapp'] ? 'https://wa.me/'.preg_replace('/\D/', '', $site['whatsapp']) : null;
    $nav = array_filter([
        ['Home', route('home'), request()->routeIs('home')],
        ['Collections', route('collections.index'), request()->routeIs('collections.*', 'products.*')],
        config('onyansani.features.journal') ? ['Journal', route('journal.index'), request()->routeIs('journal.*')] : null,
        ['About', route('about'), request()->routeIs('about')],
        ['Contact', route('contact'), request()->routeIs('contact')],
    ]);
@endphp

<!DOCTYPE html>
<html lang="en-GH">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $pageTitle }}</title>
    <meta name="description" content="{{ \Illuminate\Support\Str::limit($metaDescription, 160) }}">
    <link rel="canonical" href="{{ $canonical ?? url()->current() }}">
    <meta name="theme-color" content="#1a1a1a">

    <meta property="og:type" content="{{ $ogType ?? 'website' }}">
    <meta property="og:site_name" content="{{ $site['name'] }}">
    <meta property="og:locale" content="en_GH">
    <meta property="og:title" content="{{ $pageTitle }}">
    <meta property="og:description" content="{{ \Illuminate\Support\Str::limit($metaDescription, 200) }}">
    <meta property="og:url" content="{{ $canonical ?? url()->current() }}">
    <meta property="og:image" content="{{ $shareImage }}">
    <meta name="twitter:card" content="summary_large_image">
    @if ($site['x'])
        <meta name="twitter:site" content="{{ '@'.basename(parse_url($site['x'], PHP_URL_PATH) ?: '') }}">
    @endif
    <meta name="twitter:title" content="{{ $pageTitle }}">
    <meta name="twitter:description" content="{{ \Illuminate\Support\Str::limit($metaDescription, 200) }}">
    <meta name="twitter:image" content="{{ $shareImage }}">

    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="48x48">
    <link rel="icon" href="{{ asset('favicon-32.png') }}" type="image/png" sizes="32x32">
    <link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}">
    <link rel="manifest" href="{{ asset('site.webmanifest') }}">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
    <x-site.json-ld :data="\App\Support\Seo::business()" />
</head>
<body class="flex min-h-screen flex-col">
    <a href="#main" class="sr-only focus:not-sr-only focus:fixed focus:top-2 focus:left-2 focus:z-50 focus:bg-ink focus:px-4 focus:py-2 focus:text-white">Skip to content</a>

    @if ($site['announcement'] || $site['phone'])
        <div class="bg-brand-red-deep text-white">
            <p class="wrap py-2.5 text-center font-serif text-base font-semibold sm:text-lg">
                {{ $site['announcement'] }}
                @if ($site['phone'])
                    <a href="tel:{{ preg_replace('/[^\d+]/', '', $site['phone']) }}" class="whitespace-nowrap underline-offset-4 hover:underline focus-visible:outline-white">{{ $site['phone'] }}</a>
                @endif
            </p>
        </div>
    @endif

    <header class="sticky top-0 z-40 border-b border-platinum bg-cultured/95 backdrop-blur">
        <div class="wrap flex h-16 items-center justify-between gap-6 sm:h-20">
            <a href="{{ route('home') }}" class="shrink-0" aria-label="{{ $site['name'] }} home">
                <img src="{{ \App\Support\Media::url($site['logo_dark'], 'images/brand/logo-on-light.png') }}" alt="{{ $site['name'] }}" class="h-7 w-auto sm:h-8" width="140" height="48">
            </a>

            <nav class="hidden lg:block" aria-label="Main">
                <ul class="flex items-center gap-9 text-[15px] font-medium">
                    @foreach ($nav as [$label, $url, $active])
                        <li>
                            <a href="{{ $url }}" @class([
                                'relative py-2 transition-colors after:absolute after:inset-x-0 after:-bottom-0.5 after:h-px after:origin-left after:bg-brand-red after:transition-transform',
                                'text-ink after:scale-x-100' => $active,
                                'text-body hover:text-ink after:scale-x-0 hover:after:scale-x-100' => ! $active,
                            ]) @if ($active) aria-current="page" @endif>{{ $label }}</a>
                        </li>
                    @endforeach
                </ul>
            </nav>

            <div class="flex items-center gap-2">
                @if ($whatsapp)
                    <a href="{{ $whatsapp }}" target="_blank" rel="noopener" class="btn-dark hidden !px-5 !py-2.5 sm:inline-flex">
                        <x-site.icon name="chat" class="text-xl" /> WhatsApp
                    </a>
                @endif
                <button type="button" class="-mr-2 p-2 text-ink lg:hidden" data-nav-toggle aria-expanded="false" aria-controls="mobile-nav">
                    <span class="sr-only">Menu</span>
                    <x-site.icon name="menu" class="text-3xl" />
                </button>
            </div>
        </div>

        <nav id="mobile-nav" data-nav-menu class="hidden border-t border-platinum bg-cultured lg:hidden" aria-label="Mobile">
            <ul class="wrap flex flex-col py-4">
                @foreach ($nav as [$label, $url, $active])
                    <li>
                        <a href="{{ $url }}" @class(['block py-3 font-serif text-2xl font-semibold', 'text-ink' => $active, 'text-body' => ! $active])>{{ $label }}</a>
                    </li>
                @endforeach
                @if ($whatsapp)
                    <li class="pt-4"><a href="{{ $whatsapp }}" target="_blank" rel="noopener" class="btn-dark w-full"><x-site.icon name="chat" class="text-xl" /> Chat on WhatsApp</a></li>
                @endif
            </ul>
        </nav>
    </header>

    <main id="main" class="flex-1">
        {{ $slot }}
    </main>

    <x-site.footer :site="$site" />

    @isset($preview)
        <div class="fixed inset-x-0 bottom-0 z-50 bg-ink/95 text-white shadow-2xl backdrop-blur" role="status">
            <div class="wrap flex flex-col items-center justify-between gap-3 py-3 text-sm sm:flex-row">
                <p><strong class="font-semibold text-ecru">Preview</strong> · These changes are not live until you save them in the dashboard.</p>
                <div class="flex flex-wrap items-center justify-center gap-x-4 gap-y-2">
                    @foreach ($preview['pages'] as $key => $label)
                        <a href="{{ route('preview', ['token' => $preview['token'], 'page' => $key]) }}" @class(['hover:text-ecru', 'text-ecru underline underline-offset-4' => $preview['page'] === $key])>{{ $label }}</a>
                    @endforeach
                    <a href="{{ url('/admin') }}" class="btn-light !px-4 !py-1.5 !text-sm">Back to dashboard</a>
                </div>
            </div>
        </div>
    @endisset
</body>
</html>
