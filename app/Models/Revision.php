<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class Revision extends Model
{
    public const UPDATED_AT = null;

    protected $fillable = ['data', 'changed', 'user_id'];

    protected function casts(): array
    {
        return ['data' => 'array', 'changed' => 'array'];
    }

    public function revisionable(): MorphTo
    {
        return $this->morphTo();
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function label(): string
    {
        $changed = collect($this->changed ?? [])->map(fn ($field) => str_replace('_', ' ', $field))->take(4)->implode(', ');

        return $this->created_at->timezone(config('app.display_timezone', 'Africa/Accra'))->format('j M Y, H:i')
            .' · '.($this->user?->name ?? 'System')
            .($changed !== '' ? ' · changed '.$changed : '');
    }
}
