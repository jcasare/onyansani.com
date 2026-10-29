@props(['eyebrow' => null, 'title', 'text' => null])

<section class="border-b border-platinum bg-cultured">
    <div class="wrap py-16 sm:py-24">
        <x-site.heading :eyebrow="$eyebrow" :title="$title" :text="$text" as="h1" />
        {{ $slot }}
    </div>
</section>
