<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class ContactSubmissionTest extends TestCase
{
    use RefreshDatabase;

    public function test_contact_form_persists_a_submission_after_turnstile_accepts_it(): void
    {
        config([
            'services.turnstile.site_key' => 'site-key',
            'services.turnstile.secret_key' => 'secret-key',
            'services.contact.inbox' => null,
        ]);
        Http::fake([
            'https://challenges.cloudflare.com/turnstile/v0/siteverify' => Http::response(['success' => true], 200),
        ]);

        $this->from(route('home').'#contact')->post(route('contact.store'), [
            'name' => 'Maya Chen',
            'email' => 'maya@example.com',
            'subject' => 'Budgeting question',
            'message' => 'Could you add a lesson about saving?',
            'cf-turnstile-response' => 'valid-turnstile-token',
            'website' => '',
        ])->assertRedirect(route('home').'#contact')->assertSessionHas('contact_status');

        $this->assertDatabaseHas('contact_submissions', [
            'name' => 'Maya Chen',
            'email' => 'maya@example.com',
            'subject' => 'Budgeting question',
        ]);
        Http::assertSent(fn (Request $request): bool => $request->url() === 'https://challenges.cloudflare.com/turnstile/v0/siteverify'
            && $request['secret'] === 'secret-key'
            && $request['response'] === 'valid-turnstile-token');
    }

    public function test_contact_form_rejects_a_turnstile_token_that_cloudflare_does_not_accept(): void
    {
        config([
            'services.turnstile.site_key' => 'site-key',
            'services.turnstile.secret_key' => 'secret-key',
            'services.contact.inbox' => null,
        ]);
        Http::fake([
            'https://challenges.cloudflare.com/turnstile/v0/siteverify' => Http::response(['success' => false], 200),
        ]);

        $this->post(route('contact.store'), [
            'name' => 'Maya Chen',
            'email' => 'maya@example.com',
            'subject' => 'Budgeting question',
            'message' => 'Could you add a lesson about saving?',
            'cf-turnstile-response' => 'invalid-turnstile-token',
            'website' => '',
        ])->assertSessionHasErrors('cf-turnstile-response');

        $this->assertDatabaseCount('contact_submissions', 0);
    }
}
