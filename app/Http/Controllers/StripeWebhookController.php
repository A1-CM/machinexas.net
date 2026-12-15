<?php

namespace App\Http\Controllers;

use App\Models\Subscription;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;

class StripeWebhookController extends Controller
{
    public function __invoke(Request $request): Response
    {
        $payload = $request->getContent();
        $webhookSecret = config('services.stripe.webhook_secret');

        if (! is_string($webhookSecret) || ! str_starts_with($webhookSecret, 'whsec_') || ! $this->hasValidSignature($payload, $request->header('Stripe-Signature'), $webhookSecret)) {
            return response('Invalid Stripe signature.', 400);
        }

        try {
            $event = json_decode($payload, true, 512, JSON_THROW_ON_ERROR);
        } catch (\JsonException) {
            return response('Invalid event payload.', 400);
        }

        if (! is_array($event)
            || ! is_string($event['id'] ?? null)
            || ! str_starts_with($event['id'], 'evt_')
            || ! is_string($event['type'] ?? null)
            || ($event['livemode'] ?? null) !== false
            || ! is_int($event['created'] ?? null)
        ) {
            return response('Invalid test-mode event.', 400);
        }

        if (DB::table('stripe_webhook_events')->where('event_id', $event['id'])->exists()) {
            return response('Event already received.', 200);
        }

        DB::transaction(function () use ($event): void {
            DB::table('stripe_webhook_events')->insert([
                'event_id' => $event['id'],
                'event_type' => $event['type'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            $stripeObject = $event['data']['object'] ?? null;

            if (! is_array($stripeObject)) {
                return;
            }

            switch ($event['type']) {
                case 'checkout.session.completed':
                case 'checkout.session.async_payment_succeeded':
                    $this->completeCheckoutSession($stripeObject, $event['created']);
                    break;
                case 'checkout.session.async_payment_failed':
                    $this->updateCheckoutSession($stripeObject, 'past_due', $event['created']);
                    break;
                case 'customer.subscription.created':
                case 'customer.subscription.updated':
                case 'customer.subscription.deleted':
                    $this->updateStripeSubscription($stripeObject, $event['type'], $event['created']);
                    break;
                case 'invoice.paid':
                    $this->updateInvoiceSubscription($stripeObject, 'active', $event['created']);
                    break;
                case 'invoice.payment_failed':
                    $this->updateInvoiceSubscription($stripeObject, 'past_due', $event['created']);
                    break;
            }
        });

        return response('Event received.', 200);
    }

    private function hasValidSignature(string $payload, ?string $signatureHeader, string $secret): bool
    {
        if (! is_string($signatureHeader) || $signatureHeader === '') {
            return false;
        }

        $timestamp = null;
        $signatures = [];

        foreach (explode(',', $signatureHeader) as $component) {
            [$key, $value] = array_pad(explode('=', trim($component), 2), 2, '');

            if ($key === 't' && ctype_digit($value)) {
                $timestamp = (int) $value;
            } elseif ($key === 'v1' && preg_match('/^[a-f0-9]{64}$/i', $value) === 1) {
                $signatures[] = $value;
            }
        }

        if (! is_int($timestamp) || abs(now()->timestamp - $timestamp) > 300 || $signatures === []) {
            return false;
        }

        $expectedSignature = hash_hmac('sha256', $timestamp.'.'.$payload, $secret);

        foreach ($signatures as $signature) {
            if (hash_equals($expectedSignature, $signature)) {
                return true;
            }
        }

        return false;
    }

    /** @param array<string, mixed> $stripeObject */
    private function completeCheckoutSession(array $stripeObject, int $eventCreatedAt): void
    {
        if (($stripeObject['mode'] ?? null) !== 'subscription') {
            return;
        }

        $selection = $this->selectionFromMetadata($stripeObject['metadata'] ?? null);

        if (! $selection instanceof Subscription) {
            return;
        }

        $checkoutSessionId = $this->stripeId($stripeObject['id'] ?? null);
        $subscriptionId = $this->stripeId($stripeObject['subscription'] ?? null);
        $customerId = $this->stripeId($stripeObject['customer'] ?? null);

        if (! is_string($checkoutSessionId) || $selection->stripe_checkout_session_id !== $checkoutSessionId) {
            return;
        }

        $status = ($stripeObject['payment_status'] ?? null) === 'paid' && is_string($subscriptionId)
            ? 'active'
            : 'pending_payment';

        $this->updateSelection($selection, [
            'stripe_checkout_session_id' => $checkoutSessionId,
            'stripe_customer_id' => $customerId ?? $selection->stripe_customer_id,
            'stripe_subscription_id' => $subscriptionId ?? $selection->stripe_subscription_id,
            'status' => $status,
        ], $eventCreatedAt);
    }

    /** @param array<string, mixed> $stripeObject */
    private function updateCheckoutSession(array $stripeObject, string $status, int $eventCreatedAt): void
    {
        $selection = $this->selectionFromMetadata($stripeObject['metadata'] ?? null);

        if (! $selection instanceof Subscription) {
            return;
        }

        $checkoutSessionId = $this->stripeId($stripeObject['id'] ?? null);

        if (! is_string($checkoutSessionId) || $selection->stripe_checkout_session_id !== $checkoutSessionId) {
            return;
        }

        $this->updateSelection($selection, ['status' => $status], $eventCreatedAt);
    }

    /** @param array<string, mixed> $stripeObject */
    private function updateStripeSubscription(array $stripeObject, string $eventType, int $eventCreatedAt): void
    {
        $selection = $this->selectionFromMetadata($stripeObject['metadata'] ?? null);

        if (! $selection instanceof Subscription) {
            return;
        }

        $status = $eventType === 'customer.subscription.deleted'
            ? 'canceled'
            : ($stripeObject['status'] ?? null);

        if (! is_string($status) || ! in_array($status, [
            'active',
            'trialing',
            'past_due',
            'unpaid',
            'canceled',
            'incomplete',
            'incomplete_expired',
            'paused',
        ], true)) {
            return;
        }

        $this->updateSelection($selection, [
            'stripe_customer_id' => $this->stripeId($stripeObject['customer'] ?? null) ?? $selection->stripe_customer_id,
            'stripe_subscription_id' => $this->stripeId($stripeObject['id'] ?? null) ?? $selection->stripe_subscription_id,
            'status' => $status,
        ], $eventCreatedAt);
    }

    /** @param array<string, mixed> $stripeObject */
    private function updateInvoiceSubscription(array $stripeObject, string $status, int $eventCreatedAt): void
    {
        $subscriptionId = $this->stripeId($stripeObject['subscription'] ?? null)
            ?? $this->stripeId($stripeObject['parent']['subscription_details']['subscription'] ?? null);

        if (! is_string($subscriptionId)) {
            return;
        }

        $selection = Subscription::query()->where('stripe_subscription_id', $subscriptionId)->first();

        if ($selection instanceof Subscription && ! ($selection->status === 'canceled' && $status === 'active')) {
            $this->updateSelection($selection, ['status' => $status], $eventCreatedAt);
        }
    }

    private function selectionFromMetadata(mixed $metadata): ?Subscription
    {
        if (! is_array($metadata)
            || ! is_string($metadata['local_subscription_id'] ?? null)
            || ! ctype_digit($metadata['local_subscription_id'])
            || ! in_array($metadata['billing_interval'] ?? null, ['month', 'year'], true)
        ) {
            return null;
        }

        $selection = Subscription::query()->find((int) $metadata['local_subscription_id']);

        if (! $selection instanceof Subscription
            || (string) $selection->user_id !== (string) ($metadata['user_id'] ?? '')
            || $selection->plan_key !== ($metadata['plan_key'] ?? null)
            || $selection->billing_interval !== ($metadata['billing_interval'] === 'year' ? 'yearly' : 'monthly')
        ) {
            return null;
        }

        return $selection;
    }

    private function stripeId(mixed $value): ?string
    {
        if (is_string($value)) {
            return $value;
        }

        if (is_array($value) && is_string($value['id'] ?? null)) {
            return $value['id'];
        }

        return null;
    }

    /** @param array<string, mixed> $attributes */
    private function updateSelection(Subscription $selection, array $attributes, int $eventCreatedAt): void
    {
        $selection->refresh();

        if (is_numeric($selection->stripe_event_created_at) && (int) $selection->stripe_event_created_at > $eventCreatedAt) {
            return;
        }

        $selection->forceFill([
            ...$attributes,
            'stripe_event_created_at' => $eventCreatedAt,
        ])->save();
    }
}
