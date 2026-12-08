<?php

namespace Database\Factories;

use App\Enums\PaymentProvider;
use App\Enums\PaymentStatus;
use App\Models\Booking;
use App\Models\Payment;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Payment>
 */
class PaymentFactory extends Factory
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
            'provider' => PaymentProvider::Stripe,
            'stripe_checkout_session_id' => 'cs_test_'.Str::random(24),
            'stripe_payment_intent_id' => null,
            'stripe_refund_id' => null,
            'amount_cents' => fn (array $attributes): int => Booking::query()->whereKey($attributes['booking_id'])->firstOrFail()->total_cents,
            'currency' => 'MYR',
            'status' => PaymentStatus::Initiated,
            'paid_at' => null,
            'refunded_at' => null,
        ];
    }
}
