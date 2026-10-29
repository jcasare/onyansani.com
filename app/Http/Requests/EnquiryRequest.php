<?php

namespace App\Http\Requests;

class EnquiryRequest extends SpamProtectedRequest
{
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', app()->isProduction() ? 'email:rfc,dns' : 'email:rfc', 'max:190'],
            'phone' => ['nullable', 'string', 'max:30', 'regex:/^[0-9+()\-\s]+$/'],
            'subject' => ['nullable', 'string', 'max:150'],
            'message' => ['required', 'string', 'min:10', 'max:3000'],
            'product_id' => ['nullable', 'integer', 'exists:products,id'],
        ];
    }
}
