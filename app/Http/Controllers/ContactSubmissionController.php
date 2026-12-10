<?php

namespace App\Http\Controllers;

use App\Models\ContactSubmission;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Mail\Message;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\ValidationException;

class ContactSubmissionController extends Controller
{
    public function show(): RedirectResponse
    {
        return redirect()->to(route('home').'#contact');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:255'],
            'subject' => ['required', 'string', 'max:160'],
            'message' => ['required', 'string', 'max:5000'],
            'website' => ['nullable', 'max:0'],
            'cf-turnstile-response' => ['required', 'string', 'max:2048'],
        ]);

        $secret = config('services.turnstile.secret_key');

        if (! is_string($secret) || $secret === '') {
            throw ValidationException::withMessages([
                'cf-turnstile-response' => 'Contact verification is not configured yet. Please email hello@machinexas.net.',
            ]);
        }

        try {
            $verification = Http::asForm()->timeout(10)->post('https://challenges.cloudflare.com/turnstile/v0/siteverify', [
                'secret' => $secret,
                'response' => $validated['cf-turnstile-response'],
                'remoteip' => $request->ip(),
            ])->throw()->json();
        } catch (ConnectionException|RequestException $exception) {
            report($exception);

            throw ValidationException::withMessages([
                'cf-turnstile-response' => 'We could not verify your request. Please try again or email hello@machinexas.net.',
            ]);
        }

        if (! is_array($verification) || ! ($verification['success'] ?? false)) {
            throw ValidationException::withMessages([
                'cf-turnstile-response' => 'Please complete the verification and try again.',
            ]);
        }

        $submission = ContactSubmission::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'subject' => $validated['subject'],
            'message' => $validated['message'],
        ]);

        $inbox = config('services.contact.inbox');

        if (is_string($inbox) && $inbox !== '') {
            Mail::raw($submission->message, function (Message $mail) use ($submission, $inbox): void {
                $mail->to($inbox)
                    ->replyTo($submission->email, $submission->name)
                    ->subject('[Machinexas contact] '.$submission->subject);
            });
        }

        return back()->with('contact_status', 'Thanks for reaching out. Your message has been sent.');
    }
}
