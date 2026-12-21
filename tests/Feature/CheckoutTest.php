<?php

namespace Tests\Feature;

use App\Models\Subscription;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request as ClientRequest;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class CheckoutTest extends TestCase
{
    use RefreshDatabase;

    public function test_landing_page_uses_stripe_checkout_and_does_not_show_cookie_settings_pill(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertDontSee('Checkout is hosted by Stripe', false)
            ->assertDontSee('test-mode keys only', false)
            ->assertSee('AI Guide', false)
            ->assertSee('Start a conversation', false)
            ->assertSee('data-public-chat-form', false)
            ->assertSee('data-chat-suggestion', false)
            ->assertSee('Choose Household Plus', false)
            ->assertSee('Set monthly category budgets', false)
            ->assertSee('Additional household budget reports', false)
            ->assertSee('data-section-nav-link="pricing"', false)
            ->assertSee('Illustrative walkthrough', false)
            ->assertSee('$3,200 monthly income', false)
            ->assertSee('$450 entered for groceries is 75%', false)
            ->assertSee('Find your first step', false)
            ->assertSee('For students planning a month', false)
            ->assertSee('For early careers and new goals', false)
            ->assertSee('For organizing household expenses', false)
            ->assertSee('Know what you enter, what is calculated, and what the guide can answer.', false)
            ->assertSee('Bank connections are not included.', false)
            ->assertSee('It cannot see your account records', false)
            ->assertDontSee('Keep the numbers you enter, the totals the app calculates', false)
            ->assertDontSee('Chat with Machinexas', false)
            ->assertDontSee('Open test checkout', false)
            ->assertDontSee('Cookie settings', false)
            ->assertDontSee('data-cookie-settings', false);

        $this->get(route('privacy'))
            ->assertOk()
            ->assertDontSee('Cookie settings control', false);
    }

    public function test_authenticated_user_is_redirected_to_stripe_test_checkout_without_sending_card_details(): void
    {
        config(['services.stripe.secret_key' => 'sk_test_checkout_key']);
        Http::fake([
            'https://api.stripe.com/v1/checkout/sessions' => Http::response([
                'id' => 'cs_test_checkout_123',
                'url' => 'https://checkout.stripe.com/c/pay/cs_test_checkout_123',
            ], 200),
        ]);
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post(route('checkout.store', ['plan' => 'plus', 'interval' => 'year']))
            ->assertRedirect('https://checkout.stripe.com/c/pay/cs_test_checkout_123');

        $selection = Subscription::query()->firstOrFail();
        $this->assertSame($user->id, $selection->user_id);
        $this->assertSame('plus', $selection->plan_key);
        $this->assertSame('yearly', $selection->billing_interval);
        $this->assertSame('pending_payment', $selection->status);
        $this->assertSame('cs_test_checkout_123', $selection->stripe_checkout_session_id);
        $this->assertFalse(Schema::hasColumn('subscriptions', 'card_number'));
        $this->assertFalse(Schema::hasColumn('subscriptions', 'security_code'));

        Http::assertSent(fn (ClientRequest $request): bool => $request->url() === 'https://api.stripe.com/v1/checkout/sessions'
            && $request->hasHeader('Authorization', 'Bearer sk_test_checkout_key')
            && $request['mode'] === 'subscription'
            && $request['line_items'][0]['price_data']['currency'] === 'usd'
            && $request['line_items'][0]['price_data']['unit_amount'] === 12000
            && $request['line_items'][0]['price_data']['recurring']['interval'] === 'year'
            && $request['line_items'][0]['price_data']['product_data']['name'] === 'Household Plus'
            && $request['metadata']['local_subscription_id'] === (string) $selection->id
            && ! array_key_exists('card_number', $request->data())
            && ! array_key_exists('security_code', $request->data()));

        $this->actingAs($user)
            ->get(route('checkout.confirmation', ['subscriptionId' => $selection->id]).'?session_id=cs_test_checkout_123')
            ->assertOk()
            ->assertSee('Confirming your checkout')
            ->assertSee('No real payment will be made');
    }

    public function test_checkout_fails_closed_without_a_test_mode_secret_key(): void
    {
        config(['services.stripe.secret_key' => 'sk_live_not_allowed']);
        Http::preventStrayRequests();
        $user = User::factory()->create();

        $this->actingAs($user)
            ->from(route('home').'#pricing')
            ->post(route('checkout.store', ['plan' => 'plus', 'interval' => 'month']))
            ->assertRedirect(route('home').'#pricing')
            ->assertSessionHasErrors('checkout');

        $this->assertDatabaseCount('subscriptions', 0);
    }

    public function test_stripe_api_failure_is_not_reported_as_a_successful_checkout(): void
    {
        config(['services.stripe.secret_key' => 'sk_test_checkout_key']);
        Http::fake([
            'https://api.stripe.com/v1/checkout/sessions' => Http::response(['error' => ['message' => 'Unavailable']], 503),
        ]);
        $user = User::factory()->create();

        $this->actingAs($user)
            ->from(route('home').'#pricing')
            ->post(route('checkout.store', ['plan' => 'family', 'interval' => 'month']))
            ->assertRedirect(route('home').'#pricing')
            ->assertSessionHasErrors('checkout');

        $this->assertDatabaseHas('subscriptions', [
            'user_id' => $user->id,
            'plan_key' => 'family',
            'status' => 'checkout_failed',
        ]);
    }

    public function test_checkout_requires_authentication_and_only_accepts_known_plan_choices(): void
    {
        $this->post(route('checkout.store', ['plan' => 'plus', 'interval' => 'month']))
            ->assertRedirect(route('login'));

        $this->actingAs(User::factory()->create())
            ->post('/checkout/unknown/month')
            ->assertNotFound();

        $this->assertDatabaseCount('subscriptions', 0);
    }

    public function test_checkout_confirmation_and_cancel_route_are_scoped_to_the_owner(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();
        $selection = $owner->subscriptions()->create([
            'plan_key' => 'family',
            'billing_interval' => 'monthly',
            'status' => 'pending_payment',
        ]);

        $this->actingAs($otherUser)
            ->get(route('checkout.confirmation', ['subscriptionId' => $selection->id]))
            ->assertNotFound();

        $this->actingAs($otherUser)
            ->get(route('checkout.cancel', ['subscriptionId' => $selection->id]))
            ->assertNotFound();

        $this->assertSame('pending_payment', $selection->fresh()->status);
    }

    public function test_owner_can_cancel_a_pending_checkout_without_claiming_payment(): void
    {
        $user = User::factory()->create();
        $selection = $user->subscriptions()->create([
            'plan_key' => 'plus',
            'billing_interval' => 'monthly',
            'status' => 'pending_payment',
        ]);

        $this->actingAs($user)
            ->get(route('checkout.cancel', ['subscriptionId' => $selection->id]))
            ->assertRedirect(route('home'))
            ->assertSessionHas('checkout_cancelled');

        $this->assertSame('checkout_cancelled', $selection->fresh()->status);
    }
}
