<?php

namespace App\Models;

use App\Enums\BookingSource;
use App\Enums\BookingStatus;
use App\Exceptions\InvalidStateTransitionException;
use Carbon\CarbonImmutable;
use Database\Factories\BookingFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property int $id
 * @property string $booking_no
 * @property int|null $user_id
 * @property string|null $guest_name
 * @property string|null $guest_phone
 * @property BookingSource $booking_source
 * @property int $court_id
 * @property CarbonImmutable $play_date
 * @property string $start_time
 * @property string $end_time
 * @property CarbonImmutable $start_at
 * @property int $slot_count
 * @property string $currency
 * @property int $total_cents
 * @property BookingStatus $status
 * @property CarbonImmutable|null $expires_at
 * @property string|null $idempotency_key
 * @property CarbonImmutable|null $checked_in_at
 * @property CarbonImmutable|null $cancelled_at
 * @property int|null $cancelled_by
 * @property string|null $cancel_reason
 * @property int $created_by
 * @property CarbonImmutable $created_at
 * @property CarbonImmutable $updated_at
 */
#[Fillable([
    'booking_no',
    'user_id',
    'guest_name',
    'guest_phone',
    'booking_source',
    'court_id',
    'play_date',
    'start_time',
    'end_time',
    'start_at',
    'slot_count',
    'currency',
    'total_cents',
    'status',
    'expires_at',
    'idempotency_key',
    'checked_in_at',
    'cancelled_at',
    'cancelled_by',
    'cancel_reason',
    'created_by',
])]
class Booking extends Model
{
    /** @use HasFactory<BookingFactory> */
    use HasFactory;

    /**
     * The model's default values for attributes.
     *
     * The status mirrors the column default so a new booking can use the state
     * machine before it is refreshed from the database.
     *
     * @var array<string, mixed>
     */
    protected $attributes = [
        'status' => BookingStatus::PendingPayment->value,
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'booking_source' => BookingSource::class,
            'play_date' => 'immutable_date:Y-m-d',
            'start_at' => 'immutable_datetime',
            'slot_count' => 'integer',
            'total_cents' => 'integer',
            'status' => BookingStatus::class,
            'expires_at' => 'immutable_datetime',
            'checked_in_at' => 'immutable_datetime',
            'cancelled_at' => 'immutable_datetime',
            'created_at' => 'immutable_datetime',
            'updated_at' => 'immutable_datetime',
        ];
    }

    /**
     * Move the booking to a status the booking state machine allows.
     *
     * The change is not saved, so the caller can persist it in the same write
     * as related attributes such as cancelled_at.
     *
     * @throws InvalidStateTransitionException
     */
    public function transitionTo(BookingStatus $next): static
    {
        if (! $this->status->canTransitionTo($next)) {
            throw new InvalidStateTransitionException($this->status, $next);
        }

        $this->status = $next;

        return $this;
    }

    /**
     * Get the registered player who holds the booking, even if their account was later deleted.
     *
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class)->withTrashed();
    }

    /**
     * Get the user who created the booking, even if their account was later deleted.
     *
     * @return BelongsTo<User, $this>
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by')->withTrashed();
    }

    /**
     * Get the user who cancelled the booking, even if their account was later deleted.
     *
     * @return BelongsTo<User, $this>
     */
    public function canceller(): BelongsTo
    {
        return $this->belongsTo(User::class, 'cancelled_by')->withTrashed();
    }

    /**
     * Get the booked court.
     *
     * @return BelongsTo<Court, $this>
     */
    public function court(): BelongsTo
    {
        return $this->belongsTo(Court::class);
    }

    /**
     * Get the hourly slots the booking holds or once held.
     *
     * @return HasMany<BookingSlot, $this>
     */
    public function slots(): HasMany
    {
        return $this->hasMany(BookingSlot::class);
    }

    /**
     * Get the payment attempts for the booking.
     *
     * @return HasMany<Payment, $this>
     */
    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }
}
