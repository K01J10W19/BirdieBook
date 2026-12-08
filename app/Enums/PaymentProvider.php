<?php

namespace App\Enums;

enum PaymentProvider: string
{
    case Stripe = 'STRIPE';
    case OfflineCash = 'OFFLINE_CASH';
    case OfflineQr = 'OFFLINE_QR';
}
