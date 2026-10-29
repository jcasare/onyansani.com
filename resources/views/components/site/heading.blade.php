@props(['eyebrow' => null, 'title', 'text' => null, 'align' => 'center', 'as' => 'h2', 'light' => false])

<div {{ $attributes->class(['max-w-3xl', 'mx-auto text-center' => $align === 'center']) }}>
    @if ($eyebrow)
        <p @class(['eyebrow', '!text-ecru' => $light])>{{ $eyebrow }}</p>
    @endif
    <{{ $as }} @class(['title-lg mt-3', '!text-white' => $light])>{{ $title }}</{{ $as }}>
    @if ($text)
        <p @class(['mt-6 text-base leading-relaxed sm:text-lg', 'text-white/80' => $light])>{{ $text }}</p>
    @endif
</div>
