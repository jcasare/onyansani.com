<x-layouts.site title="Journal" description="Interviews, styling guides and stories from Onyansani.">
    <x-site.page-header eyebrow="From The Journal" title="Style. Substance. Stories."
        text="Styling notes, behind-the-seams stories and the people who wear Onyansani." />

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
