<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use App\Notifications\ContactMessageReceived;
use App\Settings\ContactSettings;
use App\Settings\GeneralSettings;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Notification;
use Illuminate\Validation\Rule;

class ContactController extends Controller
{
    public function store(Request $request, ContactSettings $contact, GeneralSettings $general): RedirectResponse
    {
        $name = 'A name, a nickname, anything works.';
        $email = 'That email looks a little shy. Try again?';
        $message = 'A few more words, please — at least 10 characters.';

        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email:rfc', 'max:190'],
            'topic' => ['required', Rule::in($contact->topics)],
            'timing' => ['required', Rule::in($contact->when_options)],
            'message' => ['required', 'string', 'min:10', 'max:800'],
        ], [
            'name.required' => $name,
            'email.required' => $email,
            'email.email' => $email,
            'email.max' => $email,
            'message.required' => $message,
            'message.min' => $message,
        ]);

        $saved = ContactMessage::create($data);

        Notification::route('mail', $general->notify_email ?: $general->email)
            ->notify(new ContactMessageReceived($saved));

        return back();
    }
}
