<?php

namespace Tests\Feature;

use App\Models\Subscription;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Testing\TestResponse;
use Tests\TestCase;

class StripeWebhookTest extends TestCase
{
    use RefreshDatabase;

    private const WEBHOOK_SECRET = 'whsec_machinexas_test_secret';

    protected function setUp(): void
    {
        parent::setUp();

        config(['services.stripe.webhook_secret' => self::WEBHOOK_SECRET]);
    }

    public function test_signed_test_checkout_event_marks_the_subscription_active_without_card_data(): void
    {
        $selection = $this->pendingSubscription();
        $event = $this->checkoutCompletedEvent($selection);

        $this->postStripeEvent($event)->assertOk();

        $selection->refresh();
        $this->assertSame('active', $selection->status);
        $this->assertSame('cs_test_checkout_123', $selection->stripe_checkout_session_id);
        $this->assertSame('cus_test_123', $selection->stripe_customer_id);
        $this->assertSame('sub_test_123', $selection->stripe_subscription_id);
        $this->assertArrayNotHasKey('card_number', $selection->getAttributes());
        $this->assertArrayNotHasKey('security_code', $selection->getAttributes());
        $this->assertDatabaseHas('stripe_webhook_events', [
            'event_id' => 'evt_checkout_completed_123',
            'event_type' => 'checkout.session.completed',
        ]);
    }

    public function test_invalid_signature_cannot_change_subscription_status_or_be_recorded(): void
    {
        $selection = $this->pendingSubscription();
        $event = $this->checkoutCompletedEvent($selection);
        $payload = json_encode($event, JSON_THROW_ON_ERROR);
        $signature = $this->signature($payload, now()->timestamp);

        $this->call('POST', route('stripe.webhook'), [], [], [], [
            'CONTENT_TYPE' => 'application/json',
            'HTTP_STRIPE_SIGNATURE' => str_replace('v1=', 'v1=00', $signature),
        ], $payload)->assertBadRequest();

        $this->assertSame('pending_payment', $selection->fresh()->status);
        $this->assertDatabaseCount('stripe_webhook_events', 0);
    }

    public function test_live_mode_events_are_rejected_even_with_a_valid_test_webhook_signature(): void
    {
        $selection = $this->pendingSubscription();
        $event = $this->checkoutCompletedEvent($selection);
        $event['livemode'] = true;

        $this->postStripeEvent($event)->assertBadRequest();

        $this->assertSame('pending_payment', $selection->fresh()->status);
        $this->assertDatabaseCount('stripe_webhook_events', 0);
    }

    public function test_duplicate_events_are_acknowledged_without_duplicate_processing(): void
    {
        $selection = $this->pendingSubscription();
        $event = $this->checkoutCompletedEvent($selection);

        $this->postStripeEvent($event)->assertOk();
        $this->postStripeEvent($event)->assertOk()->assertSeeText('already received');

        $this->assertSame('active', $selection->fresh()->status);
        $this->assertDatabaseCount('stripe_webhook_events', 1);
    }

    public function test_subscription_and_invoice_events_update_renewal_status_in_event_order(): void
    {
        $selection = $this->pendingSubscription();
        $selection->update([
            'stripe_customer_id' => 'cus_test_123',
            'stripe_subscription_id' => 'sub_test_123',
        ]);
        $createdAt = now()->timestamp;

        $this->postStripeEvent([
            'id' => 'evt_subscription_past_due_123',
            'type' => 'customer.subscription.updated',
            'livemode' => false,
            'created' => $createdAt,
            'data' => ['object' => [
                'id' => 'sub_test_123',
                'customer' => 'cus_test_123',
                'status' => 'past_due',
                'metadata' => $this->metadata($selection),
            ]],
        ])->assertOk();

        $this->assertSame('past_due', $selection->fresh()->status);

        $this->postStripeEvent([
            'id' => 'evt_invoice_paid_123',
            'type' => 'invoice.paid',
            'livemode' => false,
            'created' => $createdAt + 1,
            'data' => ['object' => [
                'id' => 'in_test_123',
                'subscription' => 'sub_test_123',
            ]],
        ])->assertOk();

        $this->assertSame('active', $selection->fresh()->status);
    }

    public function test_older_subscription_events_do_not_overwrite_a_newer_status(): void
    {
        $selection = $this->pendingSubscription();
        $selection->update([
            'status' => 'active',
            'stripe_customer_id' => 'cus_test_123',
            'stripe_subscription_id' => 'sub_test_123',
            'stripe_event_created_at' => now()->timestamp,
        ]);

        $this->postStripeEvent([
            'id' => 'evt_old_subscription_update_123',
            'type' => 'customer.subscription.updated',
            'livemode' => false,
            'created' => now()->timestamp - 10,
            'data' => ['object' => [
                'id' => 'sub_test_123',
                'customer' => 'cus_test_123',
                'status' => 'past_due',
                'metadata' => $this->metadata($selection),
            ]],
        ])->assertOk();

        $this->assertSame('active', $selection->fresh()->status);
    }

    private function pendingSubscription(): Subscription
    {
        return User::factory()->create()->subscriptions()->create([
            'plan_key' => 'plus',
            'billing_interval' => 'monthly',
            'status' => 'pending_payment',
            'stripe_checkout_session_id' => 'cs_test_checkout_123',
        ]);
    }

    /** @return array<string, mixed> */
    private function checkoutCompletedEvent(Subscription $selection): array
    {
        return [
            'id' => 'evt_checkout_completed_123',
            'type' => 'checkout.session.completed',
            'livemode' => false,
            'created' => now()->timestamp,
            'data' => ['object' => [
                'id' => 'cs_test_checkout_123',
                'mode' => 'subscription',
                'payment_status' => 'paid',
                'customer' => 'cus_test_123',
                'subscription' => 'sub_test_123',
                'metadata' => $this->metadata($selection),
            ]],
        ];
    }

    /** @return array<string, string> */
    private function metadata(Subscription $selection): array
    {
        return [
            'local_subscription_id' => (string) $selection->id,
            'user_id' => (string) $selection->user_id,
            'plan_key' => $selection->plan_key,
            'billing_interval' => 'month',
        ];
    }

    /** @param array<string, mixed> $event */
    private function postStripeEvent(array $event): TestResponse
    {
        $payload = json_encode($event, JSON_THROW_ON_ERROR);

        return $this->call('POST', route('stripe.webhook'), [], [], [], [
            'CONTENT_TYPE' => 'application/json',
            'HTTP_STRIPE_SIGNATURE' => $this->signature($payload, now()->timestamp),
        ], $payload);
    }

    private function signature(string $payload, int $timestamp): string
    {
        return 't='.$timestamp.',v1='.hash_hmac('sha256', $timestamp.'.'.$payload, self::WEBHOOK_SECRET);
    }
}
