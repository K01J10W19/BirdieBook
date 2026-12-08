<?php

namespace Database\Factories;

use App\Enums\CourtTier;
use App\Enums\DayType;
use App\Models\PricingRule;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<PricingRule>
 */
class PricingRuleFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'court_tier' => CourtTier::Standard,
            'day_type' => DayType::Weekday,
            'start_time' => '08:00:00',
            'end_time' => '18:00:00',
            'price_cents' => 2000,
            'is_active' => true,
        ];
    }
}
