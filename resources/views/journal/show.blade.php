<x-layouts.site :title="$post->seo_title ?: $post->title" :description="$post->seo_description ?: $post->excerpt" :image="\App\Support\Media::url($post->cover_image)" og-type="article">
    @push('head')
        <meta property="article:published_time" content="{{ $post->published_at->toAtomString() }}">
        <x-site.json-ld :data="\App\Support\Seo::article($post)" />
    @endpush

    <article>
        <header class="wrap max-w-4xl pt-16 text-center sm:pt-24">
            <p class="flex justify-center gap-x-3 text-sm">
                <span class="font-medium text-ecru-deep">{{ $post->topic ?? 'Journal' }}</span>
                <time datetime="{{ $post->published_at->toDateString() }}">{{ $post->published_at->format('j F Y') }}</time>
            </p>
            <h1 class="title-xl mt-5">{{ $post->title }}</h1>
            @if ($post->excerpt)
                <p class="mx-auto mt-6 max-w-2xl text-lg leading-relaxed">{{ $post->excerpt }}</p>
            @endif
        </header>

        @if ($post->cover_image)
            <div class="wrap mt-12 max-w-6xl">
                <img src="{{ \App\Support\Media::url($post->cover_image) }}" srcset="{{ \App\Support\Media::srcset($post->cover_image) }}" sizes="(min-width: 1152px) 1152px, 100vw" alt="" fetchpriority="high" class="aspect-[16/9] w-full object-cover">
            </div>
        @endif

        <div class="wrap max-w-3xl py-14 sm:py-20">
            <div class="prose-site">{{ \App\Support\Html::clean($post->body) }}</div>
            <p class="mt-14 border-t border-platinum pt-8">
                <a href="{{ route('journal.index') }}" class="font-medium text-ink underline decoration-ecru underline-offset-4 hover:decoration-ink">Back to the journal</a>
            </p>
        </div>
    </article>

    @if ($more->isNotEmpty())
        <section class="bg-platinum py-20">
            <div class="wrap">
                <x-site.heading title="More From The Journal" />
                <div class="mt-12 grid gap-12 md:grid-cols-3 md:gap-6">
                    @foreach ($more as $item)
                        <x-site.post-card :post="$item" />
                    @endforeach
                </div>
            </div>
        </section>
    @endif
</x-layouts.site>
