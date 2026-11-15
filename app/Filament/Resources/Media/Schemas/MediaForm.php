<?php

namespace App\Filament\Resources\Media\Schemas;

use App\Models\Media;
use App\Support\Media as MediaUrl;
use App\Support\MediaLibrary;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Image;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Text;
use Filament\Schemas\Schema;

class MediaForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(3)
            ->components([
                Section::make()
                    ->columnSpan(2)
                    ->schema([
                        Image::make(fn (Media $record) => MediaUrl::url($record->path).'?v='.$record->updated_at?->timestamp, fn (Media $record) => $record->alt ?? '')
                            ->imageHeight('28rem')
                            ->visible(fn (Media $record) => $record->isImage()),
                        TextInput::make('name')->required()->maxLength(120),
                        TextInput::make('alt')
                            ->label('Alt text')
                            ->maxLength(255)
                            ->helperText('Describe what the image shows, for screen readers and Google. Used wherever this image appears.'),
                        Textarea::make('caption')->rows(2)->maxLength(255),
                        FileUpload::make('replacement')
                            ->label('Replace file')
                            ->helperText('Upload a new version. Every page using this image updates, with no need to pick it again.')
                            ->image()->acceptedFileTypes(MediaLibrary::IMAGE_TYPES)->maxSize(10240)
                            ->storeFiles(false)
                            ->imageEditor(),
                    ]),
                Section::make('Details')
                    ->columnSpan(1)
                    ->schema([
                        Text::make(fn (Media $record) => 'Size: '.$record->humanSize()),
                        Text::make(fn (Media $record) => 'Dimensions: '.($record->dimensions() ?? 'n/a').' px'),
                        Text::make(fn (Media $record) => 'Type: '.$record->mime_type),
                        Text::make(fn (Media $record) => 'Folder: '.$record->folder()),
                        Text::make(fn (Media $record) => 'Added: '.$record->created_at?->format('j M Y').($record->uploader ? ' by '.$record->uploader->name : '')),
                        TextInput::make('url')
                            ->label('File link')
                            ->formatStateUsing(fn (Media $record) => MediaUrl::url($record->path))
                            ->readOnly()
                            ->copyable()
                            ->dehydrated(false),
                        Text::make(fn (Media $record) => ($usages = MediaLibrary::usages($record->path))->isEmpty()
                            ? 'Not used on the site yet.'
                            : 'Used in: '.$usages->implode(', ')),
                    ]),
            ]);
    }
}
