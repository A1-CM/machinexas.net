<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'user_id',
    'plan_key',
    'billing_interval',
    'status',
    'stripe_checkout_session_id',
    'stripe_customer_id',
    'stripe_subscription_id',
    'stripe_event_created_at',
])]
class Subscription extends Model
{
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
