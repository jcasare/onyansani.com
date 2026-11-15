<?php

namespace App\Support;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

/**
 * Unsaved dashboard changes parked for an hour so the real page can render them.
 */
class Preview
{
    /** Public pages a settings preview can switch between. */
    public const PAGES = [
        'home' => 'Home',
        'about' => 'About',
        'collections' => 'Collections',
        'contact' => 'Contact',
        'journal' => 'Journal',
    ];

    /**
     * @param  array{kind: string, data: array<string, mixed>, id?: int|null, group?: string, page?: string}  $payload
     */
    public static function store(array $payload): string
    {
        $token = Str::random(40);

        Cache::put("preview.{$token}", [...$payload, 'user_id' => auth()->id()], now()->addHour());

        return route('preview', $token);
    }

    public static function get(string $token): ?array
    {
        return Cache::get("preview.{$token}");
    }

    /**
     * @return array<string, string>
     */
    public static function pages(): array
    {
        return config('onyansani.features.journal') ? self::PAGES : array_diff_key(self::PAGES, ['journal' => true]);
    }
}
