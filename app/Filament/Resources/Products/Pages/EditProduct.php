<?php

namespace App\Filament\Resources\Products\Pages;

use App\Filament\Concerns\HasHistory;
use App\Filament\Concerns\HasPreview;
use App\Filament\Resources\Products\ProductResource;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;
use Filament\Support\Icons\Heroicon;

class EditProduct extends EditRecord
{
    use HasHistory;
    use HasPreview;

    protected static string $resource = ProductResource::class;

    protected function getHeaderActions(): array
    {
        return [
            $this->previewAction(),
            $this->historyAction(),
            Action::make('view')
                ->label('View on site')
                ->icon(Heroicon::OutlinedArrowTopRightOnSquare)
                ->color('gray')
                ->url(fn () => route('products.show', $this->record), shouldOpenInNewTab: true)
                ->visible(fn () => $this->record->is_published),
            DeleteAction::make(),
        ];
    }

    protected function previewTarget(): array
    {
        return ['kind' => 'product', 'id' => $this->record->getKey()];
    }
}
