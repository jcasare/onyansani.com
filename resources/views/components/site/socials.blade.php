@props(['site', 'tone' => 'light'])

@php
    $networks = array_filter([
        'Facebook' => [$site['facebook'] ?? null, 'M22 12a10 10 0 1 0-11.56 9.88v-6.99H7.9V12h2.54V9.8c0-2.5 1.49-3.89 3.78-3.89 1.09 0 2.24.2 2.24.2v2.46h-1.26c-1.24 0-1.63.77-1.63 1.56V12h2.78l-.44 2.89h-2.34v6.99A10 10 0 0 0 22 12Z'],
        'Instagram' => [$site['instagram'] ?? null, 'M12 7.38a4.62 4.62 0 1 0 0 9.24 4.62 4.62 0 0 0 0-9.24Zm0 7.62a3 3 0 1 1 0-6 3 3 0 0 1 0 6Zm5.88-7.8a1.08 1.08 0 1 1-2.16 0 1.08 1.08 0 0 1 2.16 0ZM21 8.1c-.07-1.47-.4-2.77-1.48-3.84C18.45 3.19 17.15 2.86 15.68 2.8c-1.52-.09-6.07-.09-7.59 0-1.46.07-2.76.4-3.84 1.47S2.86 6.63 2.79 8.1c-.09 1.52-.09 6.07 0 7.59.07 1.47.4 2.77 1.48 3.84s2.37 1.41 3.84 1.48c1.52.09 6.07.09 7.59 0 1.47-.07 2.77-.4 3.84-1.48 1.07-1.07 1.41-2.37 1.48-3.84.09-1.52.09-6.07 0-7.59Zm-1.96 9.22a3.1 3.1 0 0 1-1.75 1.75c-1.21.48-4.08.37-5.42.37s-4.21.1-5.42-.37a3.1 3.1 0 0 1-1.75-1.75c-.48-1.21-.37-4.08-.37-5.42s-.1-4.21.37-5.42A3.1 3.1 0 0 1 6.45 4.73c1.21-.48 4.08-.37 5.42-.37s4.21-.1 5.42.37a3.1 3.1 0 0 1 1.75 1.75c.48 1.21.37 4.08.37 5.42s.11 4.21-.37 5.42Z'],
        'X' => [$site['x'] ?? null, 'M17.75 3h3.07l-6.7 7.66L22 21h-6.17l-4.83-6.32L5.47 21H2.4l7.17-8.2L2 3h6.33l4.37 5.78L17.75 3Zm-1.08 16.18h1.7L7.4 4.73H5.58l11.09 14.45Z'],
        'TikTok' => [$site['tiktok'] ?? null, 'M16.6 5.82A4.28 4.28 0 0 1 15.54 3h-3.09v12.4a2.59 2.59 0 0 1-2.59 2.5 2.6 2.6 0 0 1-2.59-2.6 2.6 2.6 0 0 1 3.4-2.47V9.67a5.68 5.68 0 0 0-6.49 5.63A5.69 5.69 0 0 0 9.86 21a5.69 5.69 0 0 0 5.68-5.7V9.01a7.35 7.35 0 0 0 4.3 1.38V7.3a4.28 4.28 0 0 1-3.24-1.48Z'],
    ], fn ($n) => filled($n[0]));
@endphp

@if ($networks)
    <ul {{ $attributes->class('flex items-center gap-2') }}>
        @foreach ($networks as $name => [$url, $path])
            <li>
                <a href="{{ $url }}" target="_blank" rel="noopener" aria-label="{{ $site['name'] }} on {{ $name }}"
                   @class([
                       'flex size-10 items-center justify-center transition-colors',
                       'text-white hover:bg-white/10 hover:text-ecru' => $tone === 'light',
                       'border border-line/50 text-ink hover:border-ink hover:bg-ink hover:text-white' => $tone === 'dark',
                   ])>
                    <svg viewBox="0 0 24 24" class="size-5 fill-current" aria-hidden="true"><path d="{{ $path }}"/></svg>
                </a>
            </li>
        @endforeach
    </ul>
@endif
