<?php

namespace App\Support;

use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Throwable;

class Media
{
    /** Widths offered to the browser through srcset. */
    public const WIDTHS = [480, 960, 1600, 2400];

    /**
     * Public URL for an uploaded file, or for a bundled image under public/images.
     */
    public static function url(?string $path, ?string $fallback = null): ?string
    {
        $path = static::resolve($path, $fallback);

        if ($path === null) {
            return null;
        }

        if (str_starts_with($path, 'images/')) {
            return asset($path);
        }

        // Relative to the current host, so links work however the site is reached.
        return asset('storage/'.ltrim($path, '/'));
    }

    /**
     * URL of a WebP copy no wider than $width, created on first use.
     */
    public static function webp(?string $path, ?string $fallback = null, int $width = 1600): ?string
    {
        $path = static::resolve($path, $fallback);

        if ($path === null) {
            return null;
        }

        return static::variant($path, $width) ?? static::url($path);
    }

    /**
     * srcset of WebP copies for responsive <img> tags.
     */
    public static function srcset(?string $path, ?string $fallback = null): string
    {
        $path = static::resolve($path, $fallback);
        $source = $path ? static::sourceFile($path) : null;

        if (! $source || ! ($size = @getimagesize($source))) {
            return '';
        }

        $widths = array_filter(static::WIDTHS, fn ($w) => $w < $size[0]);
        $widths[] = min($size[0], max(static::WIDTHS));

        return collect(array_unique($widths))
            ->map(fn ($w) => ($url = static::variant($path, $w)) ? "{$url} {$w}w" : null)
            ->filter()
            ->implode(', ');
    }

    /**
     * Alt text set in the media library, or the fallback when none has been written.
     */
    public static function alt(?string $path, ?string $fallback = null): string
    {
        return MediaLibrary::alt($path) ?? (string) $fallback;
    }

    /**
     * Whether an image is taller than it is wide.
     */
    public static function isPortrait(?string $path, ?string $fallback = null): bool
    {
        $path = static::resolve($path, $fallback);
        $size = $path && ($file = static::sourceFile($path)) ? @getimagesize($file) : false;

        return $size && $size[1] > $size[0];
    }

    protected static function resolve(?string $path, ?string $fallback): ?string
    {
        $path = filled($path) ? $path : $fallback;

        return blank($path) ? null : ltrim($path, '/');
    }

    protected static function sourceFile(string $path): ?string
    {
        // Paths come from the database, so refuse anything that could climb out of the folders.
        if (str_contains($path, '..')) {
            return null;
        }

        $file = str_starts_with($path, 'images/') ? public_path($path) : Storage::disk('public')->path($path);

        return is_file($file) ? $file : null;
    }

    protected static function variant(string $path, int $width): ?string
    {
        $source = static::sourceFile($path);

        if (! $source || ! in_array(strtolower(pathinfo($source, PATHINFO_EXTENSION)), ['jpg', 'jpeg', 'png', 'webp'])) {
            return null;
        }

        $target = '_v/'.preg_replace('/\.[a-z0-9]+$/i', '', $path)."-{$width}.webp";
        $disk = Storage::disk('public');

        if (! $disk->exists($target) || $disk->lastModified($target) < filemtime($source)) {
            try {
                $image = imagecreatefromstring(file_get_contents($source));
                $resized = imagescale($image, min($width, imagesx($image)));
                imagepalettetotruecolor($resized);
                imagealphablending($resized, true);
                imagesavealpha($resized, true);

                ob_start();
                imagewebp($resized, null, 80);
                $disk->put($target, ob_get_clean());
            } catch (Throwable $e) {
                Log::warning("Could not create image variant for {$path}: {$e->getMessage()}");

                return null;
            }
        }

        return asset('storage/'.$target);
    }
}
