<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class CheckoutTest extends TestCase
{
    use RefreshDatabase;

    public function test_landing_page_discloses_test_mode_and_offers_annual_pricing(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Annual', false)
            ->assertSee('$10', false)
            ->assertSee('$19', false)
            ->assertSee('Stripe test mode', false)
            ->assertSee('paid plan features are not enabled yet', false);
    }

    public function test_checkout_creates_a_stripe_hosted_test_session_for_the_selected_plan_and_interval(): void
    {
        config(['services.stripe.secret_key' => 'sk_test_machinexas']);
        Http::fake([
            'https://api.stripe.com/v1/checkout/sessions' => Http::response([
                'id' => 'cs_test_session',
                'url' => 'https://checkout.stripe.com/c/pay/cs_test_session',
            ], 200),
        ]);
        $user = User::factory()->create();

        $this->actingAs($user)->get(route('checkout.start', ['plan' => 'plus', 'interval' => 'year']))
            ->assertRedirect('https://checkout.stripe.com/c/pay/cs_test_session');

        Http::assertSent(fn (Request $request): bool => $request->url() === 'https://api.stripe.com/v1/checkout/sessions'
            && $request['mode'] === 'subscription'
            && $request['line_items[0][price_data][unit_amount]'] === 12000
            && $request['line_items[0][price_data][recurring][interval]'] === 'year'
            && $request['client_reference_id'] === (string) $user->id);
    }

    public function test_checkout_will_not_start_without_a_stripe_test_mode_key(): void
    {
        config(['services.stripe.secret_key' => 'sk_live_disabled']);
        $user = User::factory()->create();

        $this->actingAs($user)->get(route('checkout.start', ['plan' => 'plus', 'interval' => 'month']))
            ->assertRedirect(route('home').'#pricing')
            ->assertSessionHasErrors('checkout');
    }

    public function test_success_page_requires_stripe_to_confirm_the_completed_test_subscription(): void
    {
        config(['services.stripe.secret_key' => 'sk_test_machinexas']);
        $user = User::factory()->create();
        Http::fake([
            'https://api.stripe.com/v1/checkout/sessions/cs_test_complete' => Http::response([
                'id' => 'cs_test_complete',
                'status' => 'complete',
                'payment_status' => 'paid',
                'mode' => 'subscription',
                'client_reference_id' => (string) $user->id,
                'customer' => 'cus_test_123',
                'subscription' => 'sub_test_123',
                'metadata' => ['plan_key' => 'plus', 'billing_interval' => 'monthly'],
            ], 200),
        ]);

        $this->actingAs($user)->get(route('checkout.success', ['session_id' => 'cs_test_complete']))
            ->assertOk()
            ->assertViewIs('billing.checkout-success')
            ->assertSee('No real payment was charged');

        $this->assertDatabaseHas('subscriptions', [
            'user_id' => $user->id,
            'stripe_subscription_id' => 'sub_test_123',
            'plan_key' => 'plus',
            'billing_interval' => 'monthly',
            'status' => 'active',
        ]);
    }

    public function test_success_page_does_not_claim_completion_for_an_unpaid_session(): void
    {
        config(['services.stripe.secret_key' => 'sk_test_machinexas']);
        $user = User::factory()->create();
        Http::fake([
            'https://api.stripe.com/v1/checkout/sessions/cs_test_unpaid' => Http::response([
                'id' => 'cs_test_unpaid',
                'status' => 'open',
                'payment_status' => 'unpaid',
                'mode' => 'subscription',
                'client_reference_id' => (string) $user->id,
            ], 200),
        ]);

        $this->actingAs($user)->get(route('checkout.success', ['session_id' => 'cs_test_unpaid']))
            ->assertOk()
            ->assertViewIs('billing.checkout-pending')
            ->assertSee('No plan was activated');

        $this->assertDatabaseCount('subscriptions', 0);
    }

    public function test_signed_test_mode_webhook_records_a_completed_subscription(): void
    {
        config(['services.stripe.webhook_secret' => 'whsec_test_secret']);
        $user = User::factory()->create();
        $payload = json_encode([
            'id' => 'evt_test_123',
            'type' => 'checkout.session.completed',
            'livemode' => false,
            'data' => [
                'object' => [
                    'client_reference_id' => (string) $user->id,
                    'customer' => 'cus_test_456',
                    'subscription' => 'sub_test_456',
                    'payment_status' => 'paid',
                    'metadata' => ['plan_key' => 'family', 'billing_interval' => 'yearly'],
                ],
            ],
        ], JSON_THROW_ON_ERROR);
        $timestamp = (string) now()->timestamp;
        $signature = hash_hmac('sha256', $timestamp.'.'.$payload, 'whsec_test_secret');

        $this->call(
            'POST',
            route('stripe.webhook'),
            [],
            [],
            [],
            ['CONTENT_TYPE' => 'application/json', 'HTTP_STRIPE_SIGNATURE' => 't='.$timestamp.',v1='.$signature],
            $payload,
        )->assertOk();

        $this->assertDatabaseHas('subscriptions', [
            'user_id' => $user->id,
            'stripe_subscription_id' => 'sub_test_456',
            'plan_key' => 'family',
            'billing_interval' => 'yearly',
            'status' => 'active',
        ]);
    }

    public function test_webhook_rejects_requests_without_a_valid_signature(): void
    {
        config(['services.stripe.webhook_secret' => 'whsec_test_secret']);

        $this->postJson(route('stripe.webhook'), ['livemode' => false])
            ->assertBadRequest();
    }
}
