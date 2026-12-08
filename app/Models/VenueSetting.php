<?php

namespace App\Models;

use Carbon\CarbonImmutable;
use Database\Factories\VenueSettingFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\WithoutIncrementing;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property string $venue_name
 * @property string $timezone
 * @property string $currency
 * @property string $open_time
 * @property string $close_time
 * @property int $max_advance_days
 * @property int $min_cutoff_minutes
 * @property int $lock_duration_minutes
 * @property int $free_cancel_hours
 * @property int $max_slots_per_booking
 * @property CarbonImmutable $updated_at
 */
#[Fillable([
    'venue_name',
    'timezone',
    'currency',
    'open_time',
    'close_time',
    'max_advance_days',
    'min_cutoff_minutes',
    'lock_duration_minutes',
    'free_cancel_hours',
    'max_slots_per_booking',
])]
#[WithoutIncrementing]
class VenueSetting extends Model
{
    /** @use HasFactory<VenueSettingFactory> */
    use HasFactory;

    /**
     * The single settings row is only ever updated, so the table has no creation timestamp.
     *
     * @var string|null
     */
    public const CREATED_AT = null;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'max_advance_days' => 'integer',
            'min_cutoff_minutes' => 'integer',
            'lock_duration_minutes' => 'integer',
            'free_cancel_hours' => 'integer',
            'max_slots_per_booking' => 'integer',
            'updated_at' => 'immutable_datetime',
        ];
    }

    /**
     * Get the venue's configuration, which the database limits to the row with ID 1.
     */
    public static function current(): self
    {
        return self::query()->findOrFail(1);
    }
}
