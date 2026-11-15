<?php

namespace App\Models\Concerns;

use App\Models\Revision;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Support\Arr;

/**
 * Keeps the state before each save, so an edit can be rolled back from the dashboard.
 */
trait HasRevisions
{
    /** How many earlier versions to keep per record. */
    public const REVISIONS_KEPT = 30;

    /** Columns that change without being an edit worth undoing. */
    protected static array $revisionIgnored = ['id', 'created_at', 'updated_at', 'sort_order'];

    public static function bootHasRevisions(): void
    {
        static::updating(function (self $model) {
            // Saving a form turns empty values into "" or [], which is not an edit.
            $changed = collect(Arr::except($model->getDirty(), static::$revisionIgnored))
                ->reject(fn ($value, string $key) => static::isEmptyValue($value) && static::isEmptyValue($model->getRawOriginal($key)))
                ->keys()
                ->all();

            if ($changed === []) {
                return;
            }

            $model->revisions()->create([
                'data' => Arr::except($model->getRawOriginal(), static::$revisionIgnored),
                'changed' => $changed,
                'user_id' => auth()->id(),
            ]);

            $model->revisions()->skip(static::REVISIONS_KEPT)->take(PHP_INT_MAX)->pluck('id')
                ->whenNotEmpty(fn ($old) => Revision::whereKey($old)->delete());
        });
    }

    protected static function isEmptyValue(mixed $value): bool
    {
        return in_array($value, [null, '', '[]', '{}', 'null', '<p></p>'], true);
    }

    public function revisions(): MorphMany
    {
        return $this->morphMany(Revision::class, 'revisionable')->latest('id');
    }

    /**
     * Put the record back as it was. The current state becomes a revision itself, so this can be undone too.
     */
    public function restoreRevision(Revision $revision): void
    {
        $this->setRawAttributes([...$this->getAttributes(), ...$revision->data]);
        $this->save();
    }
}
