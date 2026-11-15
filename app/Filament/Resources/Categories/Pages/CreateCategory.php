<?php

namespace App\Filament\Resources\Categories\Pages;

use App\Filament\Concerns\HasPreview;
use App\Filament\Resources\Categories\CategoryResource;
use Filament\Resources\Pages\CreateRecord;

class CreateCategory extends CreateRecord
{
    use HasPreview;

    protected static string $resource = CategoryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            $this->previewAction(),
        ];
    }

    protected function previewTarget(): array
    {
        return ['kind' => 'category', 'id' => null];
    }
}
