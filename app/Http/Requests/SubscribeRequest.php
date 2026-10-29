<?php

namespace App\Http\Requests;

class SubscribeRequest extends SpamProtectedRequest
{
    protected $errorBag = 'newsletter';

    public function rules(): array
    {
        return [
            'email' => ['required', app()->isProduction() ? 'email:rfc,dns' : 'email:rfc', 'max:190'],
        ];
    }
}
