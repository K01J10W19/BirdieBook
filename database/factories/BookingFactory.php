<?php

namespace Database\Factories;

use App\Enums\BookingSource;
use App\Enums\BookingStatus;
use App\Models\Booking;
use App\Models\Court;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Booking>
 */
class BookingFactory extends Factory
{
    /**
     * The timezone of the venue's clock, matching the venue_settings default.
     */
    private const VENUE_TIMEZONE = 'Asia/Kuala_Lumpur';

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $slotCount = fake()->numberBetween(1, 4);
        $startsAt = CarbonImmutable::today(self::VENUE_TIMEZONE)
            ->addDays(fake()->numberBetween(1, 14))
            ->setTime(fake()->numberBetween(8, 23 - $slotCount), 0);

        return [
            'booking_no' => 'BK-'.$startsAt->format('Ymd').'-'.fake()->unique()->regexify('[A-Z0-9]{4}'),
            'user_id' => User::factory(),
            'guest_name' => null,
            'guest_phone' => null,
            'booking_source' => BookingSource::Online,
            'court_id' => Court::factory(),
            'play_date' => $startsAt->toDateString(),
            'start_time' => $startsAt->format('H:i:s'),
            'end_time' => $startsAt->addHours($slotCount)->format('H:i:s'),
            'start_at' => $startsAt->utc(),
            'slot_count' => $slotCount,
            'currency' => 'MYR',
            'total_cents' => $slotCount * 2000,
            'status' => BookingStatus::PendingPayment,
            'expires_at' => now()->addMinutes(10),
            'created_by' => fn (array $attributes) => $attributes['user_id'] ?? User::factory()->admin(),
        ];
    }

    /**
     * Indicate that staff entered the booking at the counter for a guest without an account.
     */
    public function walkIn(): static
    {
        return $this->state(fn (array $attributes) => [
            'user_id' => null,
            'guest_name' => fake()->name(),
            'guest_phone' => fake()->numerify('+601########'),
            'booking_source' => BookingSource::WalkIn,
        ]);
    }

    /**
     * Indicate that the booking has been paid for.
     */
    public function confirmed(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => BookingStatus::Confirmed,
            'expires_at' => null,
        ]);
    }
}
