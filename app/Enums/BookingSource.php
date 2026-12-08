<?php

namespace App\Enums;

enum BookingSource: string
{
    case Online = 'ONLINE';
    case WalkIn = 'WALK_IN';
}
