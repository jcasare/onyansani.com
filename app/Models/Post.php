<?php

namespace App\Models;

use App\Models\Concerns\HasRevisions;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Post extends Model
{
    use HasRevisions;

    protected $fillable = ['user_id', 'title', 'slug', 'topic', 'excerpt', 'body', 'cover_image', 'is_published', 'published_at', 'seo_title', 'seo_description'];

    protected function casts(): array
    {
        return ['is_published' => 'boolean', 'published_at' => 'datetime'];
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function scopePublished(Builder $query): void
    {
        $query->where('is_published', true)
            ->where('published_at', '<=', now())
            ->latest('published_at');
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
