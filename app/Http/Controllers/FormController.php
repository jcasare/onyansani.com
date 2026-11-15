<?php

namespace App\Http\Controllers;

use App\Http\Requests\SubscribeRequest;
use App\Models\Subscriber;
use Illuminate\Http\RedirectResponse;

class FormController extends Controller
{
    public function subscribe(SubscribeRequest $request): RedirectResponse
    {
        // Same response whether or not the address already exists, so the form
        // cannot be used to discover who is subscribed.
        Subscriber::updateOrCreate(
            ['email' => strtolower($request->validated('email'))],
            ['unsubscribed_at' => null],
        );

        return back()->with('newsletter', 'You are on the list. Watch your inbox.');
    }
}
