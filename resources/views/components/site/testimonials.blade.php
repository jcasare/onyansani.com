@props(['testimonials'])

<div class="mt-14 grid gap-4 md:grid-cols-3">
    @foreach ($testimonials as $t)
        <figure class="flex flex-col bg-lotion p-8 sm:p-10">
            <x-site.icon name="format_quote" class="text-4xl text-ecru" />
            <blockquote class="mt-6 flex-1 font-serif text-xl leading-snug font-semibold text-ink sm:text-2xl">
                {{ $t->quote }}
            </blockquote>
            <figcaption class="mt-8 text-sm font-medium text-ink">
                {{ $t->author }}@if ($t->location)<span class="font-normal text-body">, {{ $t->location }}</span>@endif
            </figcaption>
        </figure>
    @endforeach
</div>
