<x-layouts.site title="Collections" description="Bespoke, corporate, traditional and casual wear by Onyansani, crafted in Ghana.">
    <x-site.page-header eyebrow="Collections" title="Designed For Every Occasion"
        text="Bespoke commissions, corporate wear, heritage pieces and everyday style. All made to order in Ghana.">
        <x-site.category-tabs :categories="$categories" />
    </x-site.page-header>

    <section class="wrap py-16 sm:py-20">
        @if ($products->isEmpty())
            <x-site.empty title="New pieces are on the way" text="Our latest collection is being photographed. In the meantime, tell us what you have in mind.">
                <a href="{{ route('contact') }}" class="btn-dark mt-8">Start a conversation</a>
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
