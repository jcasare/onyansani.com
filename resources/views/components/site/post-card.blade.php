@props(['post'])

<article class="group flex flex-col">
    <a href="{{ route('journal.show', $post) }}" class="block aspect-[3/2] overflow-hidden bg-platinum" tabindex="-1" aria-hidden="true">
        @if ($post->cover_image)
            <img src="{{ \App\Support\Media::url($post->cover_image) }}" srcset="{{ \App\Support\Media::srcset($post->cover_image) }}" sizes="(min-width: 768px) 33vw, 100vw" alt="" loading="lazy"
                 class="size-full object-cover">
        @endif
    </a>
    <p class="mt-5 flex flex-wrap gap-x-3 text-sm">
        <span class="font-medium text-ecru-deep">{{ $post->topic ?? 'Journal' }}</span>
        <time datetime="{{ $post->published_at?->toDateString() }}">{{ $post->published_at?->format('j M Y') }}</time>
    </p>
    <h3 class="mt-3 font-serif text-2xl leading-snug font-bold text-ink">
        <a href="{{ route('journal.show', $post) }}" class="hover:underline hover:decoration-ecru hover:underline-offset-4">{{ $post->title }}</a>
    </h3>
    @if ($post->excerpt)
        <p class="mt-3 line-clamp-3">{{ $post->excerpt }}</p>
    @endif
    <a href="{{ route('journal.show', $post) }}" class="mt-5 text-sm font-medium text-ink underline decoration-ecru underline-offset-4 hover:decoration-ink">
        Read the story
    </a>
</article>
