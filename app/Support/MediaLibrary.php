<?php

namespace App\Support;

use App\Models\Category;
use App\Models\Media as MediaItem;
use App\Models\Post;
use App\Models\Product;
use App\Models\Setting;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Keeps the media table in step with the public disk and answers where a file is used.
 */
class MediaLibrary
{
    /** Folders on the public disk that hold generated or temporary files, never library items. */
    protected const IGNORED = ['_v/', 'livewire-tmp/'];

    public const IMAGE_TYPES = ['image/jpeg', 'image/png', 'image/webp'];

    /**
     * Add records for files uploaded through any dashboard field and drop records whose file is gone.
     * Cheap enough to run whenever the library is opened; throttled so busy pages do not repeat it.
     */
    public static function sync(bool $force = false): void
    {
        if (! $force && ! Cache::add('media.synced', true, now()->addMinute())) {
            return;
        }

        $disk = Storage::disk('public');
        $files = collect($disk->allFiles())
            ->reject(fn (string $path) => Str::startsWith($path, self::IGNORED) || str_starts_with(basename($path), '.'));

        $known = MediaItem::pluck('path')->all();

        foreach ($files->diff($known) as $path) {
            static::register($path);
        }

        MediaItem::whereNotIn('path', $files->all())->delete();
    }

    public static function register(string $path, array $attributes = []): MediaItem
    {
        $file = Storage::disk('public')->path($path);
        $size = is_file($file) ? @getimagesize($file) : false;

        return MediaItem::updateOrCreate(['path' => $path], [
            'name' => Str::of(pathinfo($path, PATHINFO_FILENAME))->replace(['-', '_'], ' ')->squish()->title()->limit(120)->toString(),
            'mime_type' => is_file($file) ? mime_content_type($file) : null,
            'size' => is_file($file) ? filesize($file) : 0,
            'width' => $size[0] ?? null,
            'height' => $size[1] ?? null,
            ...$attributes,
        ]);
    }

    /**
     * Refresh the stored size and dimensions after a file is replaced in place.
     */
    public static function refresh(MediaItem $media): void
    {
        $file = Storage::disk('public')->path($media->path);
        $size = @getimagesize($file);

        $media->update([
            'mime_type' => mime_content_type($file),
            'size' => filesize($file),
            'width' => $size[0] ?? null,
            'height' => $size[1] ?? null,
        ]);

        // Resized WebP copies are rebuilt from the new file on the next page view.
        static::deleteVariants($media->path);
    }

    /**
     * Remove the file, its resized copies and its record.
     */
    public static function delete(MediaItem $media): void
    {
        Storage::disk('public')->delete($media->path);
        static::deleteVariants($media->path);

        $media->delete();
    }

    protected static function deleteVariants(string $path): void
    {
        $disk = Storage::disk('public');
        $stem = pathinfo($path, PATHINFO_FILENAME).'-';

        $disk->delete(
            collect($disk->files('_v/'.dirname($path)))->filter(fn ($variant) => str_starts_with(basename($variant), $stem))->all()
        );
    }

    /**
     * Where a file is referenced, as human-readable labels.
     *
     * @return Collection<int, string>
     */
    public static function usages(string $path): Collection
    {
        // Settings are stored as JSON, which escapes slashes.
        $needles = array_unique([$path, str_replace('/', '\\/', $path)]);
        $like = fn ($query, array $columns) => $query->where(function ($q) use ($columns, $needles) {
            foreach ($columns as $column) {
                foreach ($needles as $needle) {
                    $q->orWhere($column, 'like', '%'.addcslashes($needle, '%_\\').'%');
                }
            }
        });

        return collect()
            ->merge($like(Product::query(), ['image', 'gallery', 'variations'])->pluck('name')->map(fn ($name) => "Product: {$name}"))
            ->merge($like(Category::query(), ['image'])->pluck('name')->map(fn ($name) => "Category: {$name}"))
            ->merge($like(Post::query(), ['cover_image', 'body'])->pluck('title')->map(fn ($title) => "Journal: {$title}"))
            ->merge($like(Setting::query(), ['value'])->pluck('key')->map(fn ($key) => match ($key) {
                'home' => 'Homepage',
                'about' => 'About page',
                'site' => 'Site settings',
                'pages' => 'Page text & SEO',
                default => Str::headline($key),
            }));
    }

    public static function alt(?string $path): ?string
    {
        if (blank($path)) {
            return null;
        }

        return once(fn () => MediaItem::pluck('alt', 'path'))->get(ltrim($path, '/')) ?: null;
    }

    /**
     * Images for the picker grid, newest first.
     *
     * @return array<int, array{path: string, name: string, url: string, search: string}>
     */
    public static function pickerItems(): array
    {
        static::sync(force: true);

        return MediaItem::whereIn('mime_type', self::IMAGE_TYPES)
            ->latest()
            ->get()
            ->map(fn (MediaItem $media) => [
                'path' => $media->path,
                'name' => $media->name,
                'url' => Media::url($media->path),
                'search' => Str::lower("{$media->name} {$media->alt} {$media->path}"),
            ])
            ->all();
    }
}
