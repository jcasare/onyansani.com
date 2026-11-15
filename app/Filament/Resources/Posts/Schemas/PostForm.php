<?php

namespace App\Filament\Resources\Posts\Schemas;

use App\Filament\Forms\SeoSection;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class PostForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(3)
            ->components([
                Section::make()
                    ->columnSpan(2)
                    ->schema([
                        TextInput::make('title')
                            ->required()
                            ->maxLength(255)
                            ->live(onBlur: true)
                            ->afterStateUpdated(fn (string $operation, ?string $state, Set $set) => $operation === 'create' ? $set('slug', Str::slug($state)) : null),
                        TextInput::make('slug')
                            ->required()
                            ->unique(ignoreRecord: true),
                        Textarea::make('excerpt')
                            ->rows(2)
                            ->maxLength(500),
                        RichEditor::make('body')
                            ->fileAttachmentsDisk('public')
                            ->fileAttachmentsDirectory('posts/attachments')
                            ->fileAttachmentsAcceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                            ->fileAttachmentsMaxSize(5120),
                    ]),
                Section::make()
                    ->columnSpan(1)
                    ->schema([
                        FileUpload::make('cover_image')
                            ->image()->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])->maxSize(5120)
                            ->disk('public')
                            ->directory('posts')
                            ->imageAspectRatio('3:2')->automaticallyCropImagesToAspectRatio()->automaticallyResizeImagesMode('contain')->automaticallyResizeImagesToWidth('2000')
                            ->helperText('Landscape 3:2, at least 2000 × 1333 px.')
                            ->imageEditor(),
                        TextInput::make('topic')->placeholder('Lifestyle & Inspiration'),
                        Toggle::make('is_published')->label('Published')->helperText('Off keeps it as a draft: hidden from the site, but you can still preview it.'),
                        DateTimePicker::make('published_at')
                            ->label('Publish date')
                            ->default(now())
                            ->helperText('Pick a future date to schedule it. It appears on the site automatically at that time.'),
                    ]),
                SeoSection::make(),
            ]);
    }
}
