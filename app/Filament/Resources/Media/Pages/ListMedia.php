<?php

namespace App\Filament\Resources\Media\Pages;

use App\Filament\Resources\Media\MediaResource;
use App\Support\MediaLibrary;
use Filament\Actions\Action;
use Filament\Forms\Components\FileUpload;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ListRecords;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Str;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;

class ListMedia extends ListRecords
{
    protected static string $resource = MediaResource::class;

    public function mount(): void
    {
        // Pick up images uploaded through product, page and settings fields.
        MediaLibrary::sync(force: true);

        parent::mount();
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('upload')
                ->label('Upload files')
                ->icon(Heroicon::OutlinedArrowUpTray)
                ->modalWidth('2xl')
                ->schema([
                    FileUpload::make('files')
                        ->hiddenLabel()
                        ->multiple()
                        ->maxFiles(30)
                        ->image()->acceptedFileTypes(MediaLibrary::IMAGE_TYPES)->maxSize(10240)
                        ->disk('public')
                        ->directory('library')
                        ->getUploadedFileNameForStorageUsing(fn (TemporaryUploadedFile $file) => Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)).'-'.Str::lower(Str::random(6)).'.'.$file->guessExtension())
                        ->panelLayout('grid')
                        ->helperText('Up to 30 images at a time, 10 MB each. JPG, PNG or WebP.')
                        ->required(),
                ])
                ->action(function (array $data) {
                    foreach ($data['files'] as $path) {
                        MediaLibrary::register($path, ['user_id' => auth()->id()]);
                    }

                    Notification::make()->success()->title('Uploaded '.count($data['files']).' '.str('file')->plural(count($data['files'])))->send();
                }),
        ];
    }
}
