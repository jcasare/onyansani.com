<?php

namespace App\Filament\Resources\Products\Pages;

use App\Filament\Concerns\HasPreview;
use App\Filament\Resources\Products\ProductResource;
use Filament\Resources\Pages\CreateRecord;

class CreateProduct extends CreateRecord
{
    use HasPreview;

    protected static string $resource = ProductResource::class;

    protected function getHeaderActions(): array
    {
        return [
            $this->previewAction(),
        ];
    }

    protected function previewTarget(): array
    {
        return ['kind' => 'product', 'id' => null];
    }
}
