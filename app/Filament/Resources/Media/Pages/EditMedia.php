<?php

namespace App\Filament\Resources\Media\Pages;

use App\Filament\Resources\Media\MediaResource;
use App\Filament\Resources\Media\Tables\MediaTable;
use App\Support\MediaLibrary;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Facades\Storage;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;

class EditMedia extends EditRecord
{
    protected static string $resource = MediaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            MediaTable::deleteAction(DeleteAction::make()),
        ];
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $replacement = collect($data['replacement'] ?? [])->first();
        unset($data['replacement']);

        // Overwrite the file in place, so every page pointing at this path shows the new version.
        if ($replacement instanceof TemporaryUploadedFile) {
            Storage::disk('public')->put($this->record->path, $replacement->get());
            $replacement->delete();
            MediaLibrary::refresh($this->record);
        }

        return $data;
    }

    protected function afterSave(): void
    {
        $this->form->fill([...$this->record->fresh()->attributesToArray(), 'replacement' => null]);
    }
}
