<?php

namespace App\Filament\Forms;

use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;

/**
 * Optional search engine title and description for a product, category or post.
 */
class SeoSection
{
    public static function make(): Section
    {
        return Section::make('Search engines')
            ->description('How this page appears on Google. Leave blank to use the name and summary.')
            ->columnSpanFull()
            ->collapsible()
            ->collapsed()
            ->columns(2)
            ->schema([
                TextInput::make('seo_title')
                    ->label('Page title')
                    ->maxLength(60)
                    ->helperText('Up to 60 characters. “| Onyansani” is added after it.'),
                Textarea::make('seo_description')
                    ->label('Description')
                    ->rows(2)
                    ->maxLength(160)
                    ->helperText('Up to 160 characters, shown under the title on Google.'),
            ]);
    }
}
