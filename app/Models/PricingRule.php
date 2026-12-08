<?php

namespace App\Models;

use App\Enums\CourtTier;
use App\Enums\DayType;
use Carbon\CarbonImmutable;
use Database\Factories\PricingRuleFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property CourtTier $court_tier
 * @property DayType $day_type
 * @property string $start_time
 * @property string $end_time
 * @property int $price_cents
 * @property bool $is_active
 * @property CarbonImmutable $created_at
 * @property CarbonImmutable $updated_at
 */
#[Fillable(['court_tier', 'day_type', 'start_time', 'end_time', 'price_cents', 'is_active'])]
class PricingRule extends Model
{
    /** @use HasFactory<PricingRuleFactory> */
    use HasFactory;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'court_tier' => CourtTier::class,
            'day_type' => DayType::class,
            'price_cents' => 'integer',
            'is_active' => 'boolean',
            'created_at' => 'immutable_datetime',
            'updated_at' => 'immutable_datetime',
        ];
    }
}
