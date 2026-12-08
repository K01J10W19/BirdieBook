<?php

namespace App\Enums;

/**
 * The lifecycle of a payment attempt. Every move between states is one-way.
 */
enum PaymentStatus: string
{
    case Initiated = 'INITIATED';
    case Succeeded = 'SUCCEEDED';
    case Expired = 'EXPIRED';
    case RefundPending = 'REFUND_PENDING';
    case Refunded = 'REFUNDED';
    case Failed = 'FAILED';

    /**
     * Get the statuses a payment in this status may move to next.
     *
     * @return list<self>
     */
    public function allowedTransitions(): array
    {
        return match ($this) {
            self::Initiated => [self::Succeeded, self::Expired, self::Failed],
            self::Succeeded => [self::RefundPending],
            self::RefundPending => [self::Refunded, self::Failed],
            self::Expired, self::Refunded, self::Failed => [],
        };
    }

    /**
     * Determine whether a payment in this status may move to the given status.
     */
    public function canTransitionTo(self $next): bool
    {
        return in_array($next, $this->allowedTransitions(), true);
    }

    /**
     * Determine whether the payment lifecycle has ended in this status.
     */
    public function isTerminal(): bool
    {
        return $this->allowedTransitions() === [];
    }
}
