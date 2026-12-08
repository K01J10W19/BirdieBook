<?php

use App\Enums\BookingStatus;
use App\Models\Booking;
use App\Models\BookingSlot;
use App\Models\Court;
use App\Models\Payment;
use App\Models\StripeWebhookEvent;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;

/**
 * Assert that PostgreSQL rejects the callback through the named constraint.
 *
 * The callback runs inside a savepoint because PostgreSQL aborts the whole
 * RefreshDatabase transaction after a failed statement. Rolling back to the
 * savepoint keeps the transaction usable for the rest of the test.
 */
function expectConstraintViolation(string $sqlState, string $constraint, Closure $callback): void
{
    expect(fn () => DB::transaction($callback))->toThrow(function (QueryException $exception) use ($sqlState, $constraint) {
        expect($exception->getCode())->toBe($sqlState);
        expect($exception->getMessage())->toContain("\"{$constraint}\"");
    });
}

/**
 * Insert a booking row without the model, so only the database judges the values.
 *
 * @param  array<string, mixed>  $overrides
 */
function insertBookingRow(array $overrides): void
{
    DB::table('bookings')->insert([
        ...Booking::factory()->raw($overrides),
        'created_at' => now(),
        'updated_at' => now(),
    ]);
}

test('a court slot cannot be held by two active bookings at once', function () {
    $court = Court::factory()->create();
    $slot = ['court_id' => $court->id, 'play_date' => '2026-12-20', 'slot_start' => '19:00:00', 'slot_end' => '20:00:00'];
    BookingSlot::factory()->create($slot);

    expectConstraintViolation('23505', 'uq_active_court_slot', fn () => BookingSlot::factory()->create($slot));
});

test('a released court slot can be booked again while the released row is kept', function () {
    $court = Court::factory()->create();
    $slot = ['court_id' => $court->id, 'play_date' => '2026-12-20', 'slot_start' => '19:00:00', 'slot_end' => '20:00:00'];
    $releasedSlot = BookingSlot::factory()->create($slot);
    $releasedSlot->update(['released_at' => now()]);

    $replacementSlot = BookingSlot::factory()->create($slot);

    expect($court->bookingSlots()->whereNull('released_at')->pluck('id')->all())->toBe([$replacementSlot->id]);
    expect($court->bookingSlots()->whereNotNull('released_at')->pluck('id')->all())->toBe([$releasedSlot->id]);
});

test('a player cannot hold two bookings awaiting payment', function () {
    $player = User::factory()->create();
    Booking::factory()->for($player)->create();

    expectConstraintViolation('23505', 'uq_one_pending_booking_per_user', fn () => Booking::factory()->for($player)->create());
});

test('a player can start a new booking once the pending one is confirmed', function () {
    $player = User::factory()->create();
    $firstBooking = Booking::factory()->for($player)->create();
    $firstBooking->transitionTo(BookingStatus::Confirmed)->save();

    Booking::factory()->for($player)->create();

    expect($player->bookings()->orderBy('id')->pluck('status')->all())
        ->toBe([BookingStatus::Confirmed, BookingStatus::PendingPayment]);
});

test('walk-in bookings without a player are not limited to one awaiting payment', function () {
    Booking::factory()->walkIn()->count(2)->create();

    expect(Booking::query()->whereNull('user_id')->where('status', BookingStatus::PendingPayment)->count())->toBe(2);
});

test('a player cannot reuse an idempotency key', function () {
    $player = User::factory()->create();
    Booking::factory()->for($player)->confirmed()->create(['idempotency_key' => 'checkout-7f3a']);

    expectConstraintViolation(
        '23505',
        'uq_bookings_user_idempotency',
        fn () => Booking::factory()->for($player)->confirmed()->create(['idempotency_key' => 'checkout-7f3a']),
    );
});

test('a player can make another booking with a new idempotency key', function () {
    $player = User::factory()->create();
    Booking::factory()->for($player)->confirmed()->create(['idempotency_key' => 'checkout-7f3a']);

    Booking::factory()->for($player)->confirmed()->create(['idempotency_key' => 'checkout-9c1d']);

    expect($player->bookings()->orderBy('id')->pluck('idempotency_key')->all())->toBe(['checkout-7f3a', 'checkout-9c1d']);
});

test('a court with bookings cannot be hard deleted', function () {
    $court = Court::factory()->create();
    Booking::factory()->for($court)->create();

    expectConstraintViolation('23503', 'bookings_court_id_foreign', fn () => $court->delete());
});

test('a player with bookings cannot be hard deleted', function () {
    $player = User::factory()->create();
    Booking::factory()->for($player)->for(User::factory()->admin(), 'creator')->create();

    expectConstraintViolation('23503', 'bookings_user_id_foreign', fn () => $player->forceDelete());
});

test('the venue can only have one settings row', function () {
    expectConstraintViolation('23514', 'venue_settings_id_check', fn () => DB::table('venue_settings')->insert([
        'id' => 2,
        'venue_name' => 'Second Venue',
    ]));
});

test('the database rejects bookings that break a domain rule', function (array $overrides, string $constraint) {
    expectConstraintViolation('23514', $constraint, fn () => insertBookingRow($overrides));
})->with([
    'negative total' => [['total_cents' => -100], 'bookings_total_cents_check'],
    'more than four slots' => [['slot_count' => 5], 'bookings_slot_count_check'],
    'unknown status' => [['status' => 'HACKED'], 'bookings_status_check'],
    'online booking without a player' => [['booking_source' => 'ONLINE', 'user_id' => null], 'bookings_online_requires_user_check'],
]);

test('a stripe event can only be recorded once', function () {
    StripeWebhookEvent::factory()->create(['stripe_event_id' => 'evt_1QxYz']);

    expectConstraintViolation(
        '23505',
        'stripe_webhook_events_stripe_event_id_unique',
        fn () => StripeWebhookEvent::factory()->create(['stripe_event_id' => 'evt_1QxYz']),
    );
});

test('a booking loads its player, court, slots and payments', function () {
    $booking = Booking::factory()
        ->has(BookingSlot::factory(), 'slots')
        ->has(Payment::factory())
        ->create();

    $loadedBooking = Booking::query()->with(['user', 'court', 'slots', 'payments'])->findOrFail($booking->id);

    expect($loadedBooking->user->id)->toBe($booking->user_id);
    expect($loadedBooking->court->id)->toBe($booking->court_id);
    expect($loadedBooking->slots)->toHaveCount(1);
    expect($loadedBooking->payments)->toHaveCount(1);
});

test('deleting a player account keeps their bookings linked to them', function () {
    $player = User::factory()->create();
    $booking = Booking::factory()->for($player)->create();

    $player->delete();

    $this->assertSoftDeleted($player);
    expect($booking->fresh()->user->id)->toBe($player->id);
});

test('booking start times are stored as the instant shown on the venue clock', function () {
    $venueStart = CarbonImmutable::parse('2026-12-20 19:00', 'Asia/Kuala_Lumpur');

    $booking = Booking::factory()->create(['start_at' => $venueStart->utc()]);

    expect(DB::scalar(
        "SELECT to_char(start_at AT TIME ZONE 'Asia/Kuala_Lumpur', 'YYYY-MM-DD HH24:MI') FROM bookings WHERE id = ?",
        [$booking->id],
    ))->toBe('2026-12-20 19:00');
});
