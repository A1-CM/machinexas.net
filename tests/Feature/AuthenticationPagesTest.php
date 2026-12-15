<?php

namespace Tests\Feature;

use Tests\TestCase;

class AuthenticationPagesTest extends TestCase
{
    public function test_public_chat_launcher_and_conversation_are_rendered_on_site_pages(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Chat with the AI guide')
            ->assertSee('Start a conversation')
            ->assertSee('Type your question…');

        $this->get(route('login'))
            ->assertOk()
            ->assertSee('Chat with the AI guide')
            ->assertSee('public-chat-window');
    }

    public function test_sign_in_and_registration_pages_follow_the_provided_auth_design(): void
    {
        $this->get(route('login'))
            ->assertOk()
            ->assertSee('Continue with Google')
            ->assertSee('or sign in with email')
            ->assertSee('toggleAuthPassword');

        $this->get(route('register'))
            ->assertOk()
            ->assertSee('Sign up with Google')
            ->assertSee('or use email')
            ->assertSee('Confirm password');
    }

    public function test_password_recovery_pages_render_google_and_new_password_flows(): void
    {
        $this->get(route('password.request'))
            ->assertOk()
            ->assertSee('Send password reset link')
            ->assertSee('Continue with Google instead');

        $this->get(route('password.reset', ['token' => 'reset-token', 'email' => 'maya@example.com']))
            ->assertOk()
            ->assertSee('Choose a new password')
            ->assertSee('Confirm new password');
    }

    public function test_google_redirect_explains_when_provider_credentials_are_not_configured(): void
    {
        config([
            'services.google.client_id' => null,
            'services.google.client_secret' => null,
        ]);

        $this->get(route('auth.google.redirect'))
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors('email');
    }
}
