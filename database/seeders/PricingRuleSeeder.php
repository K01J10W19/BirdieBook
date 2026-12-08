<?php

namespace Database\Seeders;

use App\Enums\CourtTier;
use App\Enums\DayType;
use App\Models\PricingRule;
use Illuminate\Database\Seeder;

class PricingRuleSeeder extends Seeder
{
    /**
     * Seed off-peak and peak hourly prices, in MYR cents, covering 08:00 to 23:00 without gaps or overlaps.
     */
    public function run(): void
    {
        $rules = [
            [CourtTier::Standard, DayType::Weekday, '08:00:00', '18:00:00', 2000],
            [CourtTier::Standard, DayType::Weekday, '18:00:00', '23:00:00', 4000],
            [CourtTier::Standard, DayType::Weekend, '08:00:00', '18:00:00', 3000],
            [CourtTier::Standard, DayType::Weekend, '18:00:00', '23:00:00', 4500],
            [CourtTier::Vip, DayType::Weekday, '08:00:00', '18:00:00', 3500],
            [CourtTier::Vip, DayType::Weekday, '18:00:00', '23:00:00', 5500],
            [CourtTier::Vip, DayType::Weekend, '08:00:00', '18:00:00', 4500],
            [CourtTier::Vip, DayType::Weekend, '18:00:00', '23:00:00', 6000],
        ];

        foreach ($rules as [$courtTier, $dayType, $startTime, $endTime, $priceCents]) {
            PricingRule::query()->updateOrCreate(
                ['court_tier' => $courtTier, 'day_type' => $dayType, 'start_time' => $startTime, 'end_time' => $endTime],
                ['price_cents' => $priceCents, 'is_active' => true],
            );
        }
    }
}
