@props(['icon' => 'checkroom', 'title', 'text' => null])

<div class="mx-auto max-w-md py-16 text-center">
    <x-site.icon :name="$icon" class="text-5xl text-ecru" />
    <h2 class="mt-4 text-3xl">{{ $title }}</h2>
    @if ($text)
        <p class="mt-3">{{ $text }}</p>
    @endif
    {{ $slot }}
</div>
