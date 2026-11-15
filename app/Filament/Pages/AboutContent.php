<?php

namespace App\Filament\Pages;

use App\Support\Icons;
use BackedEnum;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use UnitEnum;

class AboutContent extends SettingsPage
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedIdentification;

    protected static string|UnitEnum|null $navigationGroup = 'Content';

    protected static ?int $navigationSort = 1;

    protected static ?string $navigationLabel = 'About Page';

    protected static ?string $title = 'About Page';

    protected static ?string $slug = 'about-page';

    protected static function settingsKey(): string
    {
        return 'about';
    }

    protected static function previewPage(): string
    {
        return 'about';
    }

    protected static function iconList(string $name, string $label, bool $withText = false): Repeater
    {
        return Repeater::make($name)
            ->label($label)
            ->columnSpanFull()
            ->grid(2)
            ->reorderable()
            ->collapsible()
            ->itemLabel(fn (array $state): ?string => $state['title'] ?? null)
            ->schema(array_filter([
                Select::make('icon')->options(Icons::options())->required(),
                TextInput::make('title')->required(),
                $withText ? Textarea::make('text')->rows(2) : null,
            ]));
    }

    public function form(Schema $schema): Schema
    {
        return $schema->components([
            Tabs::make()
                ->persistTabInQueryString()
                ->columnSpanFull()
                ->tabs([
                    Tab::make('Introduction')->columns(2)->schema([
                        TextInput::make('eyebrow')->label('Small heading'),
                        TextInput::make('title')->label('Heading')->required(),
                        Textarea::make('intro')->rows(2)->columnSpanFull(),
                        TextInput::make('story_title')->label('Story heading')->columnSpanFull(),
                        Textarea::make('story')->rows(6)->helperText('Leave a blank line between paragraphs.')->columnSpanFull(),
                        FileUpload::make('image')
                            ->label('Story photo')
                            ->image()->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])->maxSize(5120)
                            ->disk('public')->directory('about')
                            ->imageAspectRatio('4:5')->automaticallyCropImagesToAspectRatio()
                            ->automaticallyResizeImagesMode('contain')->automaticallyResizeImagesToWidth('1400')
                            ->helperText('Portrait 4:5.')
                            ->columnSpanFull(),
                    ]),
                    Tab::make('Vision & Values')->columns(2)->schema([
                        Textarea::make('vision')->rows(3),
                        Textarea::make('mission')->rows(3),
                        static::iconList('values', 'Core values'),
                    ]),
                    Tab::make('Services')->columns(2)->schema([
                        TextInput::make('services_eyebrow')->label('Small heading'),
                        TextInput::make('services_title')->label('Heading'),
                        static::iconList('services', 'What we do', withText: true),
                    ]),
                    Tab::make('Organisations')->columns(2)->schema([
                        TextInput::make('clients_title')->label('Heading')->columnSpanFull(),
                        Textarea::make('clients_text')->label('Text')->rows(2)->columnSpanFull(),
                        static::iconList('clients', 'Who we serve'),
                    ]),
                    Tab::make('Testimonials')->columns(2)->schema([
                        TextInput::make('testimonials_eyebrow')->label('Small heading'),
                        TextInput::make('testimonials_title')->label('Heading'),
                    ]),
                    Tab::make('Future')->columns(2)->schema([
                        TextInput::make('future_eyebrow')->label('Small heading'),
                        TextInput::make('future_title')->label('Heading'),
                        Textarea::make('future')->label('Text')->rows(3)->columnSpanFull(),
                    ]),
                ]),
        ]);
    }
}
