<?php

namespace App\Filament\Concerns;

use App\Models\Revision;
use Filament\Actions\Action;
use Filament\Forms\Components\Radio;
use Filament\Notifications\Notification;
use Filament\Support\Icons\Heroicon;
use Illuminate\Database\Eloquent\Model;

/**
 * A "History" button listing earlier saved versions, any of which can be restored.
 */
trait HasHistory
{
    /** The record whose revisions are shown, or null before it has been saved. Edit pages use their record. */
    protected function historyRecord(): ?Model
    {
        return $this->record;
    }

    protected function refreshAfterRestore(): void
    {
        $this->record->refresh();
        $this->fillForm();
    }

    protected function historyAction(): Action
    {
        return Action::make('history')
            ->label('History')
            ->icon(Heroicon::OutlinedClock)
            ->color('gray')
            ->visible(fn () => $this->historyRecord()?->revisions()->exists() ?? false)
            ->modalHeading('Earlier versions')
            ->modalDescription('Each time this is saved, the version before is kept here. Restoring one keeps the current version in this list too, so it can be undone.')
            ->modalSubmitActionLabel('Restore selected version')
            ->schema(fn () => [
                Radio::make('revision')
                    ->hiddenLabel()
                    ->options($this->historyRecord()->revisions()->with('user')->get()->mapWithKeys(fn (Revision $revision) => [$revision->id => $revision->label()]))
                    ->required(),
            ])
            ->action(function (array $data) {
                $record = $this->historyRecord();
                $record->restoreRevision($record->revisions()->findOrFail($data['revision']));

                $this->refreshAfterRestore();

                Notification::make()->success()->title('Earlier version restored')->body('Check the page, then save again if you make more changes.')->send();
            });
    }
}
