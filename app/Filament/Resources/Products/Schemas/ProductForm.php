<?php

namespace App\Filament\Resources\Products\Schemas;

use App\Filament\Forms\SeoSection;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class ProductForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(3)
            ->components([
                Section::make('Details')
                    ->columnSpan(2)
                    ->columns(2)
                    ->schema([
                        TextInput::make('name')
                            ->required()
                            ->maxLength(255)
                            ->live(onBlur: true)
                            ->afterStateUpdated(fn (string $operation, ?string $state, Set $set) => $operation === 'create' ? $set('slug', Str::slug($state)) : null),
                        TextInput::make('slug')
                            ->required()
                            ->unique(ignoreRecord: true),
                        Select::make('category_id')
                            ->relationship('category', 'name')
                            ->searchable()
                            ->preload()
                            ->columnSpanFull(),
                        Textarea::make('summary')
                            ->rows(2)
                            ->maxLength(255)
                            ->columnSpanFull(),
                        RichEditor::make('description')
                            ->fileAttachmentsDisk('public')
                            ->fileAttachmentsDirectory('products/attachments')
                            ->fileAttachmentsAcceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                            ->fileAttachmentsMaxSize(5120)
                            ->columnSpanFull(),
                    ]),
                Section::make('Visibility')
                    ->columnSpan(1)
                    ->schema([
                        Toggle::make('is_published')->label('Published')->default(true)->helperText('Off keeps it as a draft: hidden from the site, but you can still preview it.'),
                        Toggle::make('is_featured')->label('Feature on homepage'),
                        Toggle::make('show_price')->label('Show price')->live(),
                        TextInput::make('price')
                            ->numeric()
                            ->prefix('GH₵')
                            ->visible(fn (Get $get) => $get('show_price')),
                    ]),
                Section::make('Variations')
                    ->description('Colours, fabrics or styles of this piece. Shown in the Lookbook pop-up and on the product page.')
                    ->columnSpanFull()
                    ->collapsible()
                    ->schema([
                        Repeater::make('variations')
                            ->hiddenLabel()
                            ->grid(3)
                            ->reorderable()
                            ->collapsible()
                            ->itemLabel(fn (array $state): ?string => $state['label'] ?? null)
                            ->addActionLabel('Add variation')
                            ->maxItems(12)
                            ->schema([
                                TextInput::make('label')->required()->placeholder('Kente blue')->maxLength(60),
                                FileUpload::make('image')
                                    ->image()->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])->maxSize(5120)
                                    ->disk('public')
                                    ->directory('products/variations')
                                    ->imageAspectRatio('4:5')->automaticallyCropImagesToAspectRatio()->automaticallyResizeImagesMode('contain')->automaticallyResizeImagesToWidth('1200')
                                    ->required(),
                                TextInput::make('note')->placeholder('Also available in silk')->maxLength(120),
                            ]),
                    ]),
                Section::make('Images')
                    ->columnSpanFull()
                    ->columns(2)
                    ->schema([
                        FileUpload::make('image')
                            ->label('Main image')
                            ->image()->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])->maxSize(5120)
                            ->disk('public')
                            ->directory('products')
                            ->imageAspectRatio('4:5')->automaticallyCropImagesToAspectRatio()->automaticallyResizeImagesMode('contain')->automaticallyResizeImagesToWidth('1600')
                            ->helperText('Portrait 4:5, at least 1600 × 2000 px. Uploads are cropped to fit.')
                            ->imageEditor()
                            ->required(),
                        FileUpload::make('gallery')
                            ->image()->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])->maxSize(5120)
                            ->multiple()
                            ->reorderable()
                            ->disk('public')
                            ->directory('products/gallery')
                            ->imageAspectRatio('4:5')->automaticallyCropImagesToAspectRatio()->automaticallyResizeImagesMode('contain')->automaticallyResizeImagesToWidth('1600')
                            ->maxFiles(12),
                    ]),
                SeoSection::make(),
            ]);
    }
}
