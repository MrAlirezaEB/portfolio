<?php

namespace App\Http\Controllers;

use App\Models\Subscriber;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class NewsletterController extends Controller
{
    public function __invoke(Request $request): RedirectResponse
    {
        $shy = 'Hmm, that email looks a little shy. Try again?';
        $data = $request->validate(
            ['email' => ['required', 'email:rfc', 'max:190']],
            ['email.required' => $shy, 'email.email' => $shy, 'email.max' => $shy],
        );

        // Already subscribed is still a success.
        Subscriber::firstOrCreate(['email' => strtolower($data['email'])]);

        return back();
    }
}
