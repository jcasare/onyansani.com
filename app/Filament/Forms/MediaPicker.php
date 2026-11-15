<?php

namespace App\Filament\Forms;

use App\Support\MediaLibrary;
use Filament\Actions\Action;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\ViewField;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;

/**
 * "Choose from library" on image upload fields: pick files already in the media library
 * instead of uploading the same photo again.
 */
class MediaPicker
{
    /** Upload fields that feed the library itself, so picking from it makes no sense. */
    protected const EXCLUDED = ['files', 'replacement'];

    public static function register(): void
    {
        FileUpload::configureUsing(fn (FileUpload $field) => $field->hintAction(static::action()));
    }

    public static function action(): Action
    {
        return Action::make('chooseFromLibrary')
            ->label('Choose from library')
            ->icon(Heroicon::OutlinedPhoto)
            ->visible(fn (FileUpload $component) => $component->getDiskName() === 'public'
                && ! in_array($component->getName(), self::EXCLUDED, true)
                && ! $component->isDisabled())
            ->modalHeading('Media library')
            ->modalWidth('5xl')
            ->modalSubmitActionLabel('Use selected')
            ->schema(fn (FileUpload $component) => [
                ViewField::make('paths')
                    ->hiddenLabel()
                    ->view('filament.forms.media-picker')
                    ->viewData([
                        'items' => MediaLibrary::pickerItems(),
                        'multiple' => $component->isMultiple(),
                    ])
                    ->required()
                    ->validationMessages(['required' => 'Select an image.']),
            ])
            ->action(function (array $data, FileUpload $component) {
                $state = $component->isMultiple() ? ($component->getRawState() ?? []) : [];

                foreach (Arr::wrap($data['paths']) as $path) {
                    $state[(string) Str::uuid()] = $path;
                }

                $component->rawState($state);
                $component->callAfterStateUpdated();
            });
    }
}
