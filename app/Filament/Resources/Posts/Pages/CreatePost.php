<?php

namespace App\Filament\Resources\Posts\Pages;

use App\Filament\Concerns\HasPreview;
use App\Filament\Resources\Posts\PostResource;
use Filament\Resources\Pages\CreateRecord;

class CreatePost extends CreateRecord
{
    use HasPreview;

    protected static string $resource = PostResource::class;

    protected function getHeaderActions(): array
    {
        return [
            $this->previewAction(),
        ];
    }

    protected function previewTarget(): array
    {
        return ['kind' => 'post', 'id' => null];
    }
}
