<?php

namespace App\Filament\Pages;

use BackedEnum;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use UnitEnum;

class SiteSettings extends SettingsPage
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCog6Tooth;

    protected static string|UnitEnum|null $navigationGroup = 'Settings';

    protected static ?int $navigationSort = 1;

    protected static ?string $title = 'Site Settings';

    public static function canAccess(): bool
    {
        return auth()->user()?->isSuperAdmin() ?? false;
    }

    protected static function settingsKey(): string
    {
        return 'site';
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->components([
                Section::make('Brand')
                    ->columns(2)
                    ->columnSpanFull()
                    ->schema([
                        TextInput::make('name')->required(),
                        TextInput::make('tagline'),
                        FileUpload::make('logo_dark')
                            ->label('Logo (for light backgrounds)')
                            ->image()->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])->maxSize(5120)->disk('public')->directory('brand'),
                        FileUpload::make('logo_light')
                            ->label('Logo (for dark backgrounds)')
                            ->image()->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])->maxSize(5120)->disk('public')->directory('brand'),
                        Textarea::make('meta_description')
                            ->label('Search engine description')
                            ->rows(2)->maxLength(160)->columnSpanFull(),
                    ]),
                Section::make('Contact')
                    ->columns(2)
                    ->columnSpanFull()
                    ->schema([
                        TextInput::make('phone')->tel(),
                        TextInput::make('whatsapp')
                            ->tel()
                            ->helperText('International format without + or spaces, e.g. 233266255725.'),
                        TextInput::make('email')->label('Main email')->email(),
                        TextInput::make('email_secondary')
                            ->label('Second email')
                            ->email()
                            ->helperText('Shown under the main email on the contact page.'),
                        TextInput::make('announcement')
                            ->label('Top bar text')
                            ->helperText('Shown before the phone number, which links to a call, e.g. "Call Us On".')
                            ->columnSpanFull(),
                        Textarea::make('address')->rows(2),
                        TextInput::make('map_url')->label('Google Maps link')->url(),
                    ]),
                Section::make('Social')
                    ->columns(3)
                    ->columnSpanFull()
                    ->schema([
                        TextInput::make('facebook')->url(),
                        TextInput::make('instagram')->url(),
                        TextInput::make('x')->label('X (Twitter)')->url(),
                        TextInput::make('tiktok')->label('TikTok')->url(),
                    ]),
            ]);
    }
}
