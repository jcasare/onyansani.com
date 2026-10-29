<?php

namespace App\Filament\Pages;

use App\Support\Icons;
use BackedEnum;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Components\Text;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use UnitEnum;

class HomepageContent extends SettingsPage
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedHome;

    protected static string|UnitEnum|null $navigationGroup = 'Content';

    protected static ?int $navigationSort = 0;

    protected static ?string $title = 'Homepage';

    protected static ?string $slug = 'homepage';

    protected static function settingsKey(): string
    {
        return 'home';
    }

    /**
     * Eyebrow + heading + text fields shared by most sections.
     *
     * @return array<\Filament\Schemas\Components\Component|\Filament\Forms\Components\Field>
     */
    protected static function heading(string $prefix, bool $withText = true): array
    {
        return array_filter([
            TextInput::make("{$prefix}.eyebrow")->label('Small heading'),
            TextInput::make("{$prefix}.title")->label('Heading')->required(),
            $withText ? Textarea::make("{$prefix}.text")->label('Text')->rows(3)->columnSpanFull() : null,
        ]);
    }

    protected static function button(string $prefix, string $label = 'Button'): Grid
    {
        return Grid::make(2)->schema([
            TextInput::make("{$prefix}.label")->label("{$label} label"),
            TextInput::make("{$prefix}.url")->label("{$label} link")->placeholder('/collections'),
        ])->columnSpanFull();
    }

    /**
     * Uploads are cropped to the shape the section displays and resized, so they always fit.
     */
    protected static function image(string $name, string $label = 'Image', ?string $ratio = null, int $width = 2000, ?string $help = null): FileUpload
    {
        return FileUpload::make($name)
            ->imageAspectRatio($ratio)
            ->automaticallyCropImagesToAspectRatio(filled($ratio))
            ->automaticallyResizeImagesMode('contain')
            ->automaticallyResizeImagesToWidth((string) $width)
            ->helperText($help)
            ->label($label)
            ->image()->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])->maxSize(5120)
            ->disk('public')
            ->directory('home')
            ->imageEditor()
            ->columnSpanFull();
    }

    public function form(Schema $schema): Schema
    {
        return $schema->components([
            Tabs::make()
                ->persistTabInQueryString()
                ->columnSpanFull()
                ->tabs([
                    Tab::make('Hero')->columns(2)->schema([
                        Repeater::make('hero.slides')
                            ->label('Slides')
                            ->columnSpanFull()
                            ->minItems(1)
                            ->maxItems(6)
                            ->reorderable()
                            ->collapsible()
                            ->itemLabel(fn (array $state): ?string => $state['title'] ?? null)
                            ->addActionLabel('Add slide')
                            ->schema([
                                static::image('image', 'Photo', '16:9', 2400, 'Landscape, at least 2400 × 1350 px. Keep the subject near the centre, as phones show the middle of the photo.')
                                    ->required(),
                                Select::make('focus')
                                    ->label('Keep in view')
                                    ->options(['center' => 'Centre', 'far_left' => 'Far left (photo moves right on desktop)', 'left' => 'Left third (photo moves right on desktop)', 'right' => 'Right third', 'top' => 'Top (faces in upright photos)', 'bottom' => 'Bottom'])
                                    ->default('center')
                                    ->selectablePlaceholder(false)
                                    ->helperText('Which part of the photo stays visible when the screen crops it.'),
                                TextInput::make('title')->required(),
                                Textarea::make('text')->rows(2),
                            ]),
                        Select::make('hero.interval')
                            ->label('Time per slide')
                            ->options([4 => '4 seconds', 6 => '6 seconds', 8 => '8 seconds', 10 => '10 seconds'])
                            ->default(6),
                        static::button('hero.primary', 'Primary button'),
                        static::button('hero.secondary', 'Secondary button'),
                    ]),
                    Tab::make('Season’s Edit')->columns(2)->schema([
                        ...static::heading('edit'),
                        static::button('edit.button'),
                        TextInput::make('edit.caption')->label('Image caption'),
                        static::image('edit.image', 'Image', '4:3', 1800, 'A cut-out on a plain light background works best. Cropped to 4:3.'),
                    ]),
                    Tab::make('Statement')->columns(2)->schema([
                        TextInput::make('statement.title')->label('Statement')->required()->columnSpanFull(),
                        static::image('statement.image', 'Photo', '2:1', 2400, 'Wide 2:1 photo with the subject in the left quarter; the statement sits on the right. Phones show a portrait crop of that left quarter.'),
                    ]),
                    Tab::make('Lookbook')->columns(2)->schema([
                        ...static::heading('lookbook'),
                        static::button('lookbook.button'),
                        Text::make('Pieces marked “Feature on homepage” appear first, followed by the newest (up to 8). Add variations on each product.')->columnSpanFull(),
                    ]),
                    Tab::make('Difference')->columns(2)->schema([
                        ...static::heading('difference'),
                        Repeater::make('difference.items')
                            ->label('Cards')
                            ->columnSpanFull()
                            ->grid(2)
                            ->maxItems(4)
                            ->schema([
                                Select::make('icon')
                                    ->options(Icons::options())
                                    ->required(),
                                TextInput::make('title')->required(),
                                Textarea::make('text')->rows(2),
                            ]),
                        Textarea::make('difference.footer')->label('Text under cards')->rows(2)->columnSpanFull(),
                        static::button('difference.button'),
                    ]),
                    Tab::make('Occasions')->columns(2)->schema([
                        ...static::heading('occasions'),
                        static::button('occasions.button'),
                    ]),
                    Tab::make('Journal')->columns(2)->schema([
                        ...static::heading('journal'),
                        static::button('journal.button'),
                    ]),
                    Tab::make('Testimonials')->columns(2)->schema([
                        ...static::heading('testimonials'),
                    ]),
                    Tab::make('Call to action')->columns(2)->schema([
                        ...static::heading('cta'),
                        static::button('cta.button'),
                        static::image('cta.image', 'Background photo', '16:9', 2400, 'Shown darkened behind the text.'),
                    ]),
                    Tab::make('Footer')->columns(2)->schema([
                        Textarea::make('footer.newsletter')->label('Newsletter line')->rows(2)->columnSpanFull(),
                    ]),
                ]),
        ]);
    }
}
