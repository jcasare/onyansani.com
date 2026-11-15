<?php

namespace App\Filament\Resources\Categories\Pages;

use App\Filament\Concerns\HasPreview;
use App\Filament\Resources\Categories\CategoryResource;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;
use Filament\Support\Icons\Heroicon;

class EditCategory extends EditRecord
{
    use HasPreview;

    protected static string $resource = CategoryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            $this->previewAction(),
            Action::make('view')
                ->label('View on site')
                ->icon(Heroicon::OutlinedArrowTopRightOnSquare)
                ->color('gray')
                ->url(fn () => route('collections.show', $this->record), shouldOpenInNewTab: true)
                ->visible(fn () => $this->record->is_published),
            DeleteAction::make(),
        ];
    }

    protected function previewTarget(): array
    {
        return ['kind' => 'category', 'id' => $this->record->getKey()];
    }
}
