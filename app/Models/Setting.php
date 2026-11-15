<?php

namespace App\Models;

use App\Models\Concerns\HasRevisions;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Cache;

class Setting extends Model
{
    use HasRevisions;

    protected $fillable = ['key', 'value'];

    protected function casts(): array
    {
        return ['value' => 'json'];
    }

    /**
     * Read a setting with dot notation into its group, e.g. "home.hero.title".
     */
    public static function get(string $key, mixed $default = null): mixed
    {
        [$group, $path] = array_pad(explode('.', $key, 2), 2, null);

        return $path === null
            ? static::group($group)
            : Arr::get(static::group($group), $path, $default);
    }

    /**
     * A whole group as saved from the dashboard, or the config/onyansani.php
     * defaults until it has been saved once.
     *
     * @return array<string, mixed>
     */
    public static function group(string $group): array
    {
        // Unsaved dashboard changes shown by a preview, for this request only.
        if (app()->bound("settings.preview.{$group}")) {
            return app("settings.preview.{$group}");
        }

        $saved = Cache::rememberForever("settings.{$group}", fn () => static::query()->where('key', $group)->value('value'));

        return $saved ?? config("onyansani.{$group}", []);
    }

    /**
     * One page's headings and SEO fields, with defaults for anything not saved yet.
     *
     * @return array<string, mixed>
     */
    public static function page(string $page): array
    {
        return (static::get("pages.{$page}") ?? []) + config("onyansani.pages.{$page}", []);
    }

    public static function put(string $group, array $value): void
    {
        static::query()->updateOrCreate(['key' => $group], ['value' => $value]);

        Cache::forget("settings.{$group}");
    }
}
