<?php

namespace Database\Factories;

use App\Models\VenueSetting;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<VenueSetting>
 */
class VenueSettingFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'id' => 1,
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
        ];
    }
}
