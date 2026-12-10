<?php

namespace Tests\Feature;

use App\Models\Subscription;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class CheckoutTest extends TestCase
{
    use RefreshDatabase;

    public function test_landing_page_discloses_the_local_plan_selection_flow_and_offers_annual_pricing(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Annual', false)
            ->assertSee('$10', false)
            ->assertSee('$19', false)
            ->assertSee('No payment is processed', false)
            ->assertSee('Open test checkout', false)
            ->assertDontSee('Stripe', false);
    }

    public function test_test_checkout_validates_card_format_without_persisting_card_data_or_granting_access(): void
    {
        $user = User::factory()->create();
        $expiry = now()->addYear()->format('Y-m');

        $this->actingAs($user)
            ->get(route('checkout.test', ['plan' => 'plus', 'interval' => 'year']))
            ->assertOk()
            ->assertViewIs('billing.checkout-simulator')
            ->assertSee('never sent to a payment gateway')
            ->assertSee('name="card_number"', false);

        $this->post(route('checkout.test.complete', ['plan' => 'plus', 'interval' => 'year']), [
            'cardholder_name' => 'Test User',
            'card_number' => '4242 4242 4242 4242',
            'expiry' => $expiry,
            'security_code' => '123',
        ])->assertRedirect();

        $selection = Subscription::query()->firstOrFail();
        $this->assertSame('test_completed', $selection->status);
        $this->assertArrayNotHasKey('card_number', $selection->getAttributes());
        $this->assertArrayNotHasKey('security_code', $selection->getAttributes());
        $this->assertFalse(Schema::hasColumn('subscriptions', 'card_number'));

        $this->get(route('checkout.confirmation', ['subscriptionId' => $selection->id]))
            ->assertOk()
            ->assertSee('Test checkout completed')
            ->assertSee('No payment was processed')
            ->assertSee('plan access did not change');
    }

    public function test_test_checkout_rejects_invalid_luhn_numbers_without_flashing_card_data(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->from(route('checkout.test', ['plan' => 'family', 'interval' => 'month']))
            ->post(route('checkout.test.complete', ['plan' => 'family', 'interval' => 'month']), [
                'cardholder_name' => 'Test User',
                'card_number' => '4242 4242 4242 4241',
                'expiry' => now()->addYear()->format('Y-m'),
                'security_code' => '123',
            ])
            ->assertRedirect(route('checkout.test', ['plan' => 'family', 'interval' => 'month']))
            ->assertSessionHasErrors('card_number')
            ->assertSessionMissing('_old_input');

        $this->assertDatabaseCount('subscriptions', 0);
    }

    public function test_test_checkout_is_unavailable_outside_local_and_testing_environments(): void
    {
        $user = User::factory()->create();
        config(['app.env' => 'production']);

        $this->actingAs($user)
            ->get(route('checkout.test', ['plan' => 'plus', 'interval' => 'month']))
            ->assertNotFound();

        $this->get(route('home'))
            ->assertOk()
            ->assertDontSee('Open test checkout');

        $this->assertDatabaseCount('subscriptions', 0);
    }

    public function test_authenticated_user_can_save_a_plan_selection_without_processing_a_payment(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post(route('checkout.store', ['plan' => 'plus', 'interval' => 'year']))
            ->assertRedirect();

        $selection = Subscription::query()->firstOrFail();

        $this->assertSame($user->id, $selection->user_id);
        $this->assertSame('plus', $selection->plan_key);
        $this->assertSame('yearly', $selection->billing_interval);
        $this->assertSame('pending_setup', $selection->status);

        $this->actingAs($user)
            ->get(route('checkout.confirmation', ['subscriptionId' => $selection->id]))
            ->assertOk()
            ->assertViewIs('billing.checkout-confirmation')
            ->assertSee('Your plan selection is saved')
            ->assertSee('No payment was processed')
            ->assertSee('your current plan access has not changed');
    }

    public function test_checkout_requires_authentication_and_only_accepts_known_plan_choices(): void
    {
        $this->post(route('checkout.store', ['plan' => 'plus', 'interval' => 'month']))
            ->assertRedirect(route('login'));

        $user = User::factory()->create();

        $this->actingAs($user)
            ->post('/checkout/unknown/month')
            ->assertNotFound();

        $this->assertDatabaseCount('subscriptions', 0);
    }

    public function test_plan_selection_confirmation_is_scoped_to_its_owner(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();
        $selection = $owner->subscriptions()->create([
            'plan_key' => 'family',
            'billing_interval' => 'monthly',
            'status' => 'pending_setup',
        ]);

        $this->actingAs($otherUser)
            ->get(route('checkout.confirmation', ['subscriptionId' => $selection->id]))
            ->assertNotFound();
    }
}
