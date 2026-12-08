<?php

namespace App\Models;

use App\Enums\PaymentProvider;
use App\Enums\PaymentStatus;
use App\Exceptions\InvalidStateTransitionException;
use Carbon\CarbonImmutable;
use Database\Factories\PaymentFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int $booking_id
 * @property PaymentProvider $provider
 * @property string|null $stripe_checkout_session_id
 * @property string|null $stripe_payment_intent_id
 * @property string|null $stripe_refund_id
 * @property int $amount_cents
 * @property string $currency
 * @property PaymentStatus $status
 * @property CarbonImmutable|null $paid_at
 * @property CarbonImmutable|null $refunded_at
 * @property CarbonImmutable $created_at
 * @property CarbonImmutable $updated_at
 */
#[Fillable([
    'booking_id',
    'provider',
    'stripe_checkout_session_id',
    'stripe_payment_intent_id',
    'stripe_refund_id',
    'amount_cents',
    'currency',
    'status',
    'paid_at',
    'refunded_at',
])]
class Payment extends Model
{
    /** @use HasFactory<PaymentFactory> */
    use HasFactory;

    /**
     * The model's default values for attributes.
     *
     * The status mirrors the column default so a new payment can use the state
     * machine before it is refreshed from the database.
     *
     * @var array<string, mixed>
     */
    protected $attributes = [
        'status' => PaymentStatus::Initiated->value,
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'provider' => PaymentProvider::class,
            'amount_cents' => 'integer',
            'status' => PaymentStatus::class,
            'paid_at' => 'immutable_datetime',
            'refunded_at' => 'immutable_datetime',
            'created_at' => 'immutable_datetime',
            'updated_at' => 'immutable_datetime',
        ];
    }

    /**
     * Move the payment to a status the payment state machine allows.
     *
     * The change is not saved, so the caller can persist it in the same write
     * as related attributes such as paid_at.
     *
     * @throws InvalidStateTransitionException
     */
    public function transitionTo(PaymentStatus $next): static
    {
        if (! $this->status->canTransitionTo($next)) {
            throw new InvalidStateTransitionException($this->status, $next);
        }

        $this->status = $next;

        return $this;
    }

    /**
     * Get the booking the payment is for.
     *
     * @return BelongsTo<Booking, $this>
     */
    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }
}
