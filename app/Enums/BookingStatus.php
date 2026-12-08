<?php

namespace App\Enums;

/**
 * The lifecycle of a booking. Every move between states is one-way.
 */
enum BookingStatus: string
{
    case PendingPayment = 'PENDING_PAYMENT';
    case Confirmed = 'CONFIRMED';
    case Completed = 'COMPLETED';
    case Expired = 'EXPIRED';
    case Cancelled = 'CANCELLED';
    case RefundPending = 'REFUND_PENDING';
    case Refunded = 'REFUNDED';

    /**
     * Get the statuses a booking in this status may move to next.
     *
     * @return list<self>
     */
    public function allowedTransitions(): array
    {
        return match ($this) {
            self::PendingPayment => [self::Confirmed, self::Expired, self::Cancelled],
            self::Confirmed => [self::Completed, self::RefundPending, self::Cancelled],
            self::RefundPending => [self::Refunded],
            self::Completed, self::Expired, self::Cancelled, self::Refunded => [],
        };
    }

    /**
     * Determine whether a booking in this status may move to the given status.
     */
    public function canTransitionTo(self $next): bool
    {
        return in_array($next, $this->allowedTransitions(), true);
    }

    /**
     * Determine whether the booking lifecycle has ended in this status.
     */
    public function isTerminal(): bool
    {
        return $this->allowedTransitions() === [];
    }
}
