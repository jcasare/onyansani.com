<?php

namespace App\Filament\Resources\Users\Pages;

use App\Filament\Resources\Users\UserResource;
use App\Support\PasswordResetLink;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Str;

class CreateUser extends CreateRecord
{
    protected static string $resource = UserResource::class;

    protected bool $sendInvite = false;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        // No password given: set an unguessable one and email an invite link instead.
        if (blank($data['password'] ?? null)) {
            $data['password'] = Str::password(40);
            $this->sendInvite = true;
        }

        return $data;
    }

    protected function afterCreate(): void
    {
        if ($this->sendInvite) {
            PasswordResetLink::send($this->record);

            Notification::make()->success()
                ->title('Invite sent')
                ->body("{$this->record->email} will get a link to choose their password.")
                ->send();
        }
    }
}
