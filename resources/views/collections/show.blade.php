<x-layouts.site :title="$category->seo_title ?: $category->name" :description="$category->seo_description ?: $category->description" :image="\App\Support\Media::url($category->image)">
    @push('head')
        <x-site.json-ld :data="\App\Support\Seo::breadcrumbs(['Collections' => route('collections.index'), $category->name => route('collections.show', $category)])" />
    @endpush

    <x-site.page-header :eyebrow="$category->tagline" :title="$category->name" :text="$category->description">
        <x-site.category-tabs :categories="$categories" :current="$category" />
    </x-site.page-header>

    <section class="wrap py-16 sm:py-20">
        @if ($products->isEmpty())
            <x-site.empty :title="'More '.$category->name.' coming soon'" text="Every piece can be made to order. Tell us about the occasion and we will take it from there.">
                <a href="{{ route('contact') }}" class="btn-dark mt-8">Request a piece</a>
            </x-site.empty>
        @else
            <div class="grid grid-cols-2 gap-x-4 gap-y-12 lg:grid-cols-3 xl:grid-cols-4">
                @foreach ($products as $product)
                    <x-site.product-card :product="$product" />
                @endforeach
            </div>
            <div class="mt-16">{{ $products->links() }}</div>
        @endif
    </section>
</x-layouts.site>
