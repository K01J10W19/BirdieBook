<?php

namespace Database\Factories;

use App\Models\Booking;
use App\Models\BookingSlot;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<BookingSlot>
 */
class BookingSlotFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'booking_id' => Booking::factory(),
            'court_id' => fn (array $attributes): int => $this->booking($attributes)->court_id,
            'play_date' => fn (array $attributes): string => $this->booking($attributes)->play_date->toDateString(),
            'slot_start' => fn (array $attributes): string => $this->booking($attributes)->start_time,
            'slot_end' => fn (array $attributes): string => CarbonImmutable::parse($attributes['slot_start'])->addHour()->format('H:i:s'),
            'unit_price_cents' => 2000,
            'released_at' => null,
        ];
    }

    /**
     * Get the booking the slot belongs to, so the slot sits on the booking's court and date.
     *
     * @param  array<string, mixed>  $attributes
     */
    private function booking(array $attributes): Booking
    {
        return Booking::query()->whereKey($attributes['booking_id'])->firstOrFail();
    }
}
