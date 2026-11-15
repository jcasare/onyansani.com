<?php

namespace App\Filament\Resources\Faqs\Pages;

use App\Filament\Concerns\HasHistory;
use App\Filament\Resources\Faqs\FaqResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditFaq extends EditRecord
{
    use HasHistory;

    protected static string $resource = FaqResource::class;

    protected function getHeaderActions(): array
    {
        return [
            $this->historyAction(),
            DeleteAction::make(),
        ];
    }
}
