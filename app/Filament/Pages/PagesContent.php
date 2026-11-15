<?php

namespace App\Filament\Pages;

use App\Support\MediaLibrary;
use BackedEnum;
use Filament\Forms\Components\Field;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use UnitEnum;

class PagesContent extends SettingsPage
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedDocumentText;

    protected static string|UnitEnum|null $navigationGroup = 'Content';

    protected static ?int $navigationSort = 2;

    protected static ?string $navigationLabel = 'Page Text & SEO';

    protected static ?string $title = 'Page Text & SEO';

    protected static ?string $slug = 'pages';

    protected static function settingsKey(): string
    {
        return 'pages';
    }

    protected static function previewPage(): string
    {
        return 'contact';
    }

    /**
     * Heading fields for a listing page.
     *
     * @return array<Field>
     */
    protected static function header(string $page): array
    {
        return [
            TextInput::make("{$page}.eyebrow")->label('Small heading'),
            TextInput::make("{$page}.title")->label('Heading')->required(),
            Textarea::make("{$page}.text")->label('Intro text')->rows(2)->columnSpanFull(),
        ];
    }

    protected static function seo(string $page, string $defaultTitle): Section
    {
        return Section::make('Search engines & sharing')
            ->description('How this page appears on Google and when shared on WhatsApp or social media. Leave blank to use the defaults.')
            ->columnSpanFull()
            ->collapsible()
            ->columns(2)
            ->schema([
                TextInput::make("{$page}.seo_title")
                    ->label('Page title')
                    ->placeholder($defaultTitle)
                    ->maxLength(60)
                    ->helperText('Up to 60 characters. “| Onyansani” is added after it.'),
                Textarea::make("{$page}.seo_description")
                    ->label('Description')
                    ->rows(2)
                    ->maxLength(160)
                    ->helperText('Up to 160 characters, shown under the title on Google.'),
                FileUpload::make("{$page}.seo_image")
                    ->label('Share image')
                    ->image()->acceptedFileTypes(MediaLibrary::IMAGE_TYPES)->maxSize(5120)
                    ->disk('public')->directory('seo')
                    ->imageAspectRatio('1.91:1')->automaticallyCropImagesToAspectRatio()
                    ->automaticallyResizeImagesMode('contain')->automaticallyResizeImagesToWidth('1200')
                    ->helperText('1200 × 630 px. Shown in link previews.')
                    ->columnSpanFull(),
            ]);
    }

    public function form(Schema $schema): Schema
    {
        return $schema->components([
            Tabs::make()
                ->persistTabInQueryString()
                ->columnSpanFull()
                ->tabs(array_filter([
                    Tab::make('Home')->schema([static::seo('home', 'Onyansani | '.config('onyansani.site.tagline'))]),
                    Tab::make('About')->schema([static::seo('about', 'About')]),
                    Tab::make('Collections')->columns(2)->schema([...static::header('collections'), static::seo('collections', 'Collections')]),
                    Tab::make('Contact')->columns(2)->schema([...static::header('contact'), static::seo('contact', 'Contact')]),
                    config('onyansani.features.journal')
                        ? Tab::make('Journal')->columns(2)->schema([...static::header('journal'), static::seo('journal', 'Journal')])
                        : null,
                ])),
        ]);
    }
}
