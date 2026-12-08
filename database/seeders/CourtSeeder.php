<?php

namespace Database\Seeders;

use App\Enums\CourtTier;
use App\Models\Court;
use Illuminate\Database\Seeder;

class CourtSeeder extends Seeder
{
    /**
     * Seed four standard courts and two VIP courts.
     */
    public function run(): void
    {
        $courts = [
            ['code' => 'C1', 'name' => 'Court 1', 'surface_type' => 'PVC', 'tier' => CourtTier::Standard, 'sort_order' => 1],
            ['code' => 'C2', 'name' => 'Court 2', 'surface_type' => 'PVC', 'tier' => CourtTier::Standard, 'sort_order' => 2],
            ['code' => 'C3', 'name' => 'Court 3', 'surface_type' => 'PVC', 'tier' => CourtTier::Standard, 'sort_order' => 3],
            ['code' => 'C4', 'name' => 'Court 4', 'surface_type' => 'PVC', 'tier' => CourtTier::Standard, 'sort_order' => 4],
            ['code' => 'VIP1', 'name' => 'VIP Court 1', 'surface_type' => 'PVC Pro', 'tier' => CourtTier::Vip, 'sort_order' => 5],
            ['code' => 'VIP2', 'name' => 'VIP Court 2', 'surface_type' => 'PVC Pro', 'tier' => CourtTier::Vip, 'sort_order' => 6],
        ];

        foreach ($courts as $court) {
            Court::query()->updateOrCreate(['code' => $court['code']], [...$court, 'is_active' => true]);
        }
    }
}
