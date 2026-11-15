{{-- One library item in the grid. Inline styles because the panel CSS only ships Filament's own classes. --}}
@php
    $record = $getRecord();
    $meta = collect([$record->folder(), $record->dimensions(), $record->humanSize()])->filter()->implode(' · ');
@endphp

<div style="display:flex;flex-direction:column;gap:.5rem;width:100%;min-width:0">
    <div style="position:relative;width:100%;aspect-ratio:1;border-radius:.5rem;overflow:hidden;background:rgba(128,128,128,.08)">
        @if ($record->isImage())
            <img src="{{ \App\Support\Media::url($record->path) }}?v={{ $record->updated_at?->timestamp }}" alt="{{ $record->alt }}" loading="lazy"
                 style="position:absolute;inset:0;width:100%;height:100%;object-fit:cover">
        @else
            <span style="position:absolute;inset:0;display:flex;align-items:center;justify-content:center;font-size:.75rem;opacity:.6">{{ strtoupper(pathinfo($record->path, PATHINFO_EXTENSION)) }}</span>
        @endif

        @unless ($record->alt)
            <span style="position:absolute;top:.5rem;left:.5rem;padding:.1rem .45rem;border-radius:9999px;font-size:.6875rem;font-weight:600;background:#fef3c7;color:#92400e">No alt text</span>
        @endunless
    </div>

    <div style="min-width:0">
        <p style="font-size:.875rem;font-weight:500;line-height:1.3;overflow:hidden;text-overflow:ellipsis;white-space:nowrap" title="{{ $record->name }}">{{ $record->name }}</p>
        <p style="font-size:.75rem;opacity:.6;overflow:hidden;text-overflow:ellipsis;white-space:nowrap">{{ $meta }}</p>
    </div>
</div>
