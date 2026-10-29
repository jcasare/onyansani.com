@props(['categories', 'current' => null])

<nav aria-label="Collections" class="mt-10 -mx-4 overflow-x-auto px-4">
    <ul class="flex justify-start gap-2 sm:justify-center">
        <li>
            <a href="{{ route('collections.index') }}" @class([
                'block whitespace-nowrap border px-5 py-2 text-sm font-medium transition-colors',
                'border-ink bg-ink text-white' => ! $current,
                'border-platinum bg-white text-ink hover:border-ink' => $current,
            ])>All</a>
        </li>
        @foreach ($categories as $category)
            <li>
                <a href="{{ route('collections.show', $category) }}" @class([
                    'block whitespace-nowrap border px-5 py-2 text-sm font-medium transition-colors',
                    'border-ink bg-ink text-white' => $current?->is($category),
                    'border-platinum bg-white text-ink hover:border-ink' => ! $current?->is($category),
                ])>{{ $category->name }}</a>
            </li>
        @endforeach
    </ul>
</nav>
