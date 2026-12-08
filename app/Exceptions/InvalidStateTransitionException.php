<?php

namespace App\Exceptions;

use BackedEnum;
use RuntimeException;

class InvalidStateTransitionException extends RuntimeException
{
    /**
     * Create an exception for a status change the state machine does not allow.
     */
    public function __construct(public readonly BackedEnum $from, public readonly BackedEnum $to)
    {
        parent::__construct(sprintf(
            'Cannot transition %s from [%s] to [%s].',
            class_basename($from),
            $from->value,
            $to->value,
        ));
    }
}
