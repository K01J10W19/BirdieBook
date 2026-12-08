<?php

use App\Enums\BookingStatus;
use App\Enums\PaymentStatus;
use App\Exceptions\InvalidStateTransitionException;
use App\Models\Booking;
use App\Models\Payment;

/**
 * Yield every pair of statuses, keeping either the allowed moves or all the others.
 *
 * @template TStatus of BookingStatus|PaymentStatus
 *
 * @param  list<TStatus>  $statuses
 * @param  list<array{TStatus, TStatus}>  $allowedMoves
 * @return Generator<string, array{TStatus, TStatus}>
 */
function statusMoves(array $statuses, array $allowedMoves, bool $allowed): Generator
{
    foreach ($statuses as $from) {
        foreach ($statuses as $to) {
            if (in_array([$from, $to], $allowedMoves, true) === $allowed) {
                yield "{$from->value} to {$to->value}" => [$from, $to];
            }
        }
    }
}

$allowedBookingMoves = [
    [BookingStatus::PendingPayment, BookingStatus::Confirmed],
    [BookingStatus::PendingPayment, BookingStatus::Expired],
    [BookingStatus::PendingPayment, BookingStatus::Cancelled],
    [BookingStatus::Confirmed, BookingStatus::Completed],
    [BookingStatus::Confirmed, BookingStatus::RefundPending],
    [BookingStatus::Confirmed, BookingStatus::Cancelled],
    [BookingStatus::RefundPending, BookingStatus::Refunded],
];

$allowedPaymentMoves = [
    [PaymentStatus::Initiated, PaymentStatus::Succeeded],
    [PaymentStatus::Initiated, PaymentStatus::Expired],
    [PaymentStatus::Initiated, PaymentStatus::Failed],
    [PaymentStatus::Succeeded, PaymentStatus::RefundPending],
    [PaymentStatus::RefundPending, PaymentStatus::Refunded],
    [PaymentStatus::RefundPending, PaymentStatus::Failed],
];

test('a booking can make each move the booking lifecycle defines', function (BookingStatus $from, BookingStatus $to) {
    $booking = new Booking(['status' => $from]);

    $booking->transitionTo($to);

    expect($from->canTransitionTo($to))->toBeTrue();
    expect($booking->status)->toBe($to);
})->with(fn () => statusMoves(BookingStatus::cases(), $allowedBookingMoves, true));

test('a booking refuses every other move and keeps its status', function (BookingStatus $from, BookingStatus $to) {
    $booking = new Booking(['status' => $from]);

    expect(fn () => $booking->transitionTo($to))->toThrow(InvalidStateTransitionException::class);
    expect($from->canTransitionTo($to))->toBeFalse();
    expect($booking->status)->toBe($from);
})->with(fn () => statusMoves(BookingStatus::cases(), $allowedBookingMoves, false));

test('completed, expired, cancelled and refunded bookings are terminal', function (BookingStatus $status, bool $isTerminal) {
    expect($status->isTerminal())->toBe($isTerminal);
})->with([
    'pending payment' => [BookingStatus::PendingPayment, false],
    'confirmed' => [BookingStatus::Confirmed, false],
    'refund pending' => [BookingStatus::RefundPending, false],
    'completed' => [BookingStatus::Completed, true],
    'expired' => [BookingStatus::Expired, true],
    'cancelled' => [BookingStatus::Cancelled, true],
    'refunded' => [BookingStatus::Refunded, true],
]);

test('a payment can make each move the payment lifecycle defines', function (PaymentStatus $from, PaymentStatus $to) {
    $payment = new Payment(['status' => $from]);

    $payment->transitionTo($to);

    expect($from->canTransitionTo($to))->toBeTrue();
    expect($payment->status)->toBe($to);
})->with(fn () => statusMoves(PaymentStatus::cases(), $allowedPaymentMoves, true));

test('a payment refuses every other move and keeps its status', function (PaymentStatus $from, PaymentStatus $to) {
    $payment = new Payment(['status' => $from]);

    expect(fn () => $payment->transitionTo($to))->toThrow(InvalidStateTransitionException::class);
    expect($from->canTransitionTo($to))->toBeFalse();
    expect($payment->status)->toBe($from);
})->with(fn () => statusMoves(PaymentStatus::cases(), $allowedPaymentMoves, false));

test('expired, refunded and failed payments are terminal', function (PaymentStatus $status, bool $isTerminal) {
    expect($status->isTerminal())->toBe($isTerminal);
})->with([
    'initiated' => [PaymentStatus::Initiated, false],
    'succeeded' => [PaymentStatus::Succeeded, false],
    'refund pending' => [PaymentStatus::RefundPending, false],
    'expired' => [PaymentStatus::Expired, true],
    'refunded' => [PaymentStatus::Refunded, true],
    'failed' => [PaymentStatus::Failed, true],
]);
