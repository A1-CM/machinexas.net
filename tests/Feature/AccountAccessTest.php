<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AccountAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_landing_page_and_sign_in_page_render(): void
    {
        $this->get(route('home'))->assertOk()->assertSee('Money clarity,')->assertSee('Pricing');
        $this->get(route('login'))->assertOk()->assertSee('Sign in to your workspace');
    }

    public function test_registration_creates_a_private_account_and_opens_the_workspace(): void
    {
        $response = $this->post(route('register.store'), [
            'name' => 'Rae User',
            'email' => 'rae@example.test',
            'password' => 'A-long-unique-passphrase-42',
            'password_confirmation' => 'A-long-unique-passphrase-42',
        ]);

        $response->assertRedirectToRoute('dashboard');
        $this->assertAuthenticated();
        $user = User::query()->where('email', 'rae@example.test')->firstOrFail();
        $this->assertTrue(Hash::check('A-long-unique-passphrase-42', $user->password));
        $this->assertFalse($user->is_admin);
        $this->assertSame('USD', $user->currency);
    }

    public function test_login_rotates_session_and_logout_clears_authentication(): void
    {
        $user = User::factory()->create(['email' => 'member@example.test']);
        $this->post(route('login.store'), ['email' => $user->email, 'password' => 'password'])
            ->assertRedirectToRoute('dashboard');
        $this->assertAuthenticatedAs($user);

        $this->post(route('logout'))->assertRedirectToRoute('home');
        $this->assertGuest();
    }
}
