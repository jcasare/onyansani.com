<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Validation\ValidationException;

/**
 * Rejects bots that fill the hidden "website" field or submit faster than a person could.
 * Pair with <x-spam-guard /> inside the form.
 */
abstract class SpamProtectedRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        if (filled($this->input('website'))) {
            $this->reject();
        }

        try {
            $renderedAt = (int) Crypt::decryptString((string) $this->input('_rendered'));
        } catch (DecryptException) {
            $this->reject();
        }

        if (now()->timestamp - $renderedAt < 3) {
            $this->reject();
        }
    }

    protected function reject(): never
    {
        throw ValidationException::withMessages(['form' => 'Sorry, we could not send that. Please try again.']);
    }
}
