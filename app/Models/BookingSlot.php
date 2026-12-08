<?php

namespace App\Models;

use Carbon\CarbonImmutable;
use Database\Factories\BookingSlotFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int $booking_id
 * @property int $court_id
 * @property CarbonImmutable $play_date
 * @property string $slot_start
 * @property string $slot_end
 * @property int $unit_price_cents
 * @property CarbonImmutable|null $released_at
 * @property CarbonImmutable $created_at
 */
#[Fillable(['booking_id', 'court_id', 'play_date', 'slot_start', 'slot_end', 'unit_price_cents', 'released_at'])]
class BookingSlot extends Model
{
    /** @use HasFactory<BookingSlotFactory> */
    use HasFactory;

    /**
     * A slot only ever gains a release time after it is created, so the table has no update timestamp.
     *
     * @var string|null
     */
    public const UPDATED_AT = null;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'play_date' => 'immutable_date:Y-m-d',
            'unit_price_cents' => 'integer',
            'released_at' => 'immutable_datetime',
            'created_at' => 'immutable_datetime',
        ];
    }

    /**
     * Get the booking that holds the slot.
     *
     * @return BelongsTo<Booking, $this>
     */
    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }

    /**
     * Get the court the slot is on.
     *
     * @return BelongsTo<Court, $this>
     */
    public function court(): BelongsTo
    {
        return $this->belongsTo(Court::class);
    }
}
