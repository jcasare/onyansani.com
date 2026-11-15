<?php

namespace App\Filament\Concerns;

use App\Support\Preview;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Js;

/**
 * A "Preview" button that opens the real page with the form's unsaved values.
 */
trait HasPreview
{
    /**
     * What the preview renders, e.g. ['kind' => 'product', 'id' => 4].
     *
     * @return array<string, mixed>
     */
    abstract protected function previewTarget(): array;

    protected function previewAction(): Action
    {
        return Action::make('preview')
            ->label('Preview')
            ->icon(Heroicon::OutlinedEye)
            ->color('gray')
            ->action(function () {
                $url = Preview::store([...$this->previewTarget(), 'data' => $this->form->getState()]);

                $this->js('window.open('.Js::from($url).', "_blank")');

                // In case the browser blocks the new tab.
                Notification::make()
                    ->title('Preview ready')
                    ->body('Opened in a new tab. Nothing has been published.')
                    ->actions([Action::make('open')->label('Open preview')->url($url, shouldOpenInNewTab: true)])
                    ->send();
            });
    }
}
