<?php

namespace App\Filament\Resources\Testimonials\Schemas;

use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class TestimonialForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->components([
                Textarea::make('quote')->required()->rows(4)->columnSpanFull(),
                TextInput::make('author')->required(),
                TextInput::make('location')->placeholder('Accra'),
                Toggle::make('is_published')->label('Published')->default(true),
            ]);
    }
}
