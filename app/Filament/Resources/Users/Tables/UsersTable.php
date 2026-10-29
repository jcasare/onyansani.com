<?php

namespace App\Filament\Resources\Users\Tables;

use App\Models\User;
use App\Support\PasswordResetLink;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Notifications\Notification;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Password;

class UsersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->searchable()->sortable(),
                TextColumn::make('email')->searchable(),
                TextColumn::make('role')->badge(),
                IconColumn::make('is_active')->label('Active')->boolean(),
                IconColumn::make('app_authentication_secret')
                    ->label('Two-factor')
                    ->state(fn (User $record) => filled($record->app_authentication_secret))
                    ->boolean(),
                TextColumn::make('created_at')->label('Added')->date('j M Y')->sortable(),
            ])
            ->filters([
                SelectFilter::make('role')->options(\App\Enums\Role::class),
            ])
            ->recordActions([
                EditAction::make(),
                ActionGroup::make([
                    Action::make('sendResetLink')
                        ->label('Send password reset link')
                        ->icon(Heroicon::OutlinedKey)
                        ->requiresConfirmation()
                        ->modalDescription(fn (User $record) => "Email {$record->email} a link to choose a new password. Their current password keeps working until they do.")
                        ->action(function (User $record) {
                            $status = PasswordResetLink::send($record);

                            $status === Password::RESET_LINK_SENT
                                ? Notification::make()->success()->title('Reset link sent')->send()
                                : Notification::make()->warning()->title('Not sent')->body(__($status))->send();
                        }),
                    Action::make('resetTwoFactor')
                        ->label('Reset two-factor')
                        ->icon(Heroicon::OutlinedDevicePhoneMobile)
                        ->color('danger')
                        ->requiresConfirmation()
                        ->modalDescription('Use this when someone has lost their phone. They will set up two-factor again at their next sign-in.')
                        ->visible(fn (User $record) => filled($record->app_authentication_secret))
                        ->action(function (User $record) {
                            $record->saveAppAuthenticationSecret(null);
                            $record->saveAppAuthenticationRecoveryCodes(null);

                            Notification::make()->success()->title('Two-factor reset')->send();
                        }),
                    DeleteAction::make()->hidden(fn (User $record) => $record->is(auth()->user())),
                ]),
            ]);
    }
}
