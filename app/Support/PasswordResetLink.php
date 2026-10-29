<?php

namespace App\Support;

use App\Models\User;
use Filament\Auth\Notifications\ResetPassword as ResetPasswordNotification;
use Filament\Facades\Filament;
use Illuminate\Support\Facades\Password;

/**
 * Emails a user a link to choose a new password, using the same email and
 * reset page as the dashboard's "Forgot password?" flow.
 */
class PasswordResetLink
{
    public static function send(User $user): string
    {
        return Password::broker(Filament::getAuthPasswordBroker())->sendResetLink(
            ['email' => $user->email],
            function (User $user, string $token): void {
                $notification = app(ResetPasswordNotification::class, ['token' => $token]);
                $notification->url = Filament::getResetPasswordUrl($token, $user);
                $user->notify($notification);
            },
        );
    }
}
