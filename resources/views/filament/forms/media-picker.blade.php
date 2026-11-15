{{-- Grid of library images; inline styles because the panel's compiled CSS only has Filament's own classes. --}}
<x-dynamic-component :component="$getFieldWrapperView()" :field="$field">
    <div
        x-data="{
            state: $wire.$entangle(@js($getStatePath())),
            multiple: @js($multiple),
            q: '',
            isSelected(path) {
                return this.multiple ? (this.state ?? []).includes(path) : this.state === path
            },
            toggle(path) {
                if (! this.multiple) {
                    this.state = this.state === path ? null : path
                    return
                }
                const current = this.state ?? []
                this.state = current.includes(path) ? current.filter((p) => p !== path) : [...current, path]
            },
        }"
    >
        <div style="display:flex;gap:.75rem;align-items:center;margin-bottom:1rem">
            <x-filament::input.wrapper style="flex:1">
                <x-filament::input type="search" x-model.debounce.150ms="q" placeholder="Search by name or alt text" />
            </x-filament::input.wrapper>
            <span style="font-size:.875rem;opacity:.7;white-space:nowrap" x-show="multiple" x-text="(state ?? []).length + ' selected'"></span>
        </div>

        @if (empty($items))
            <p style="padding:2rem 0;text-align:center;opacity:.7">The library is empty. Upload images under Content → Media library, or upload directly into this field.</p>
        @else
            <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(8.5rem,1fr));gap:.75rem;max-height:60vh;overflow-y:auto;padding:.25rem">
                @foreach ($items as $item)
                    <button
                        type="button"
                        wire:key="media-{{ md5($item['path']) }}"
                        x-show="! q || @js($item['search']).includes(q.toLowerCase())"
                        x-on:click="toggle(@js($item['path']))"
                        x-bind:style="isSelected(@js($item['path'])) ? 'outline:3px solid var(--primary-500);outline-offset:2px' : 'outline:1px solid rgba(128,128,128,.25)'"
                        style="display:block;border-radius:.5rem;overflow:hidden;text-align:left;background:rgba(128,128,128,.06)"
                        title="{{ $item['name'] }}"
                    >
                        <img src="{{ $item['url'] }}" alt="" loading="lazy" style="display:block;width:100%;aspect-ratio:1;object-fit:cover">
                        <span style="display:block;padding:.35rem .5rem;font-size:.75rem;white-space:nowrap;overflow:hidden;text-overflow:ellipsis">{{ $item['name'] }}</span>
                    </button>
                @endforeach
            </div>
        @endif
    </div>
</x-dynamic-component>
