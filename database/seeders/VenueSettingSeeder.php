<?php

namespace Database\Seeders;

use App\Models\VenueSetting;
use Illuminate\Database\Seeder;

class VenueSettingSeeder extends Seeder
{
    /**
     * Seed the venue's single configuration row.
     */
    public function run(): void
    {
        VenueSetting::query()->updateOrCreate(['id' => 1], [
            'venue_name' => 'Apex Badminton Arena',
            'timezone' => 'Asia/Kuala_Lumpur',
            'currency' => 'MYR',
            'open_time' => '08:00:00',
            'close_time' => '23:00:00',
            'max_advance_days' => 14,
            'min_cutoff_minutes' => 15,
            'lock_duration_minutes' => 10,
            'free_cancel_hours' => 24,
            'max_slots_per_booking' => 4,
        ]);
    }
}
