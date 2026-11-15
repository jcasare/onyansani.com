<?php

namespace App\Filament\Resources\Categories\Schemas;

use App\Filament\Forms\SeoSection;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class CategoryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(3)
            ->components([
                Section::make()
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
                        TextInput::make('tagline')
                            ->placeholder('Made For You')
                            ->helperText('Short line shown beside the name on the homepage.')
                            ->columnSpanFull(),
                        Textarea::make('description')
                            ->rows(4)
                            ->columnSpanFull(),
                    ]),
                Section::make()
                    ->columnSpan(1)
                    ->schema([
                        FileUpload::make('image')
                            ->image()->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])->maxSize(5120)
                            ->disk('public')
                            ->directory('categories')
                            ->imageAspectRatio('4:5')->automaticallyCropImagesToAspectRatio()->automaticallyResizeImagesMode('contain')->automaticallyResizeImagesToWidth('1400')
                            ->helperText('Portrait 4:5, at least 1400 × 1750 px.')
                            ->imageEditor(),
                        Toggle::make('is_published')->label('Published')->default(true)->helperText('Off keeps it as a draft: hidden from the site, but you can still preview it.'),
                        Toggle::make('is_featured')->label('Show on homepage'),
                    ]),
                SeoSection::make(),
            ]);
    }
}
