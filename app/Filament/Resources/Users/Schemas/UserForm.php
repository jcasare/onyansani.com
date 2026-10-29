<?php

namespace App\Filament\Resources\Users\Schemas;

use App\Enums\Role;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
use Illuminate\Validation\Rules\Password;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->components([
                TextInput::make('name')->required()->maxLength(255),
                TextInput::make('email')->email()->required()->unique(ignoreRecord: true),
                Select::make('role')
                    ->options(Role::class)
                    ->helperText(fn ($state) => ($state instanceof Role ? $state : Role::tryFrom((string) $state))?->getDescription())
                    ->live()
                    ->default(Role::Admin)
                    ->required()
                    ->disabled(fn ($record) => $record?->is(auth()->user())),
                TextInput::make('password')
                    ->password()
                    ->revealable()
                    ->rule(Password::defaults())
                    ->dehydrated(fn (?string $state) => filled($state))
                    ->helperText(fn (string $operation) => $operation === 'edit'
                        ? 'Leave blank to keep the current password.'
                        : 'Leave blank to email them a link to choose their own password.'),
                Toggle::make('is_active')
                    ->label('Can sign in')
                    ->default(true)
                    ->disabled(fn ($record) => $record?->is(auth()->user())),
            ]);
    }
}
