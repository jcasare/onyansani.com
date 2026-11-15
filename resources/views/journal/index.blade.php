@php $page = \App\Models\Setting::page('journal'); @endphp

<x-layouts.site :title="$page['seo_title'] ?: 'Journal'" :description="$page['seo_description']" :image="\App\Support\Media::url($page['seo_image'])">
    <x-site.page-header :eyebrow="$page['eyebrow']" :title="$page['title']" :text="$page['text']" />

    <section class="wrap py-16 sm:py-20">
        @if ($posts->isEmpty())
            <x-site.empty icon="edit_note" title="Stories are being written" text="Check back soon for styling notes and behind-the-seams stories." />
        @else
            <div class="grid gap-x-6 gap-y-16 md:grid-cols-2 lg:grid-cols-3">
                @foreach ($posts as $post)
                    <x-site.post-card :post="$post" />
                @endforeach
            </div>
            <div class="mt-16">{{ $posts->links() }}</div>
        @endif
    </section>
</x-layouts.site>
