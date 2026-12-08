<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_id')->constrained()->restrictOnDelete();
            $table->string('provider', 20);
            $table->string('stripe_checkout_session_id', 128)->nullable()->unique();
            $table->string('stripe_payment_intent_id', 128)->nullable()->unique();
            $table->string('stripe_refund_id', 128)->nullable()->unique();
            $table->integer('amount_cents');
            $table->char('currency', 3)->default('MYR');
            $table->string('status', 24)->default('INITIATED');
            $table->timestampTz('paid_at')->nullable();
            $table->timestampTz('refunded_at')->nullable();
            $table->timestampTz('created_at');
            $table->timestampTz('updated_at');

            $table->index('booking_id', 'idx_payments_booking');
        });

        DB::statement(<<<'SQL'
            ALTER TABLE payments
                ADD CONSTRAINT payments_provider_check CHECK (provider IN ('STRIPE', 'OFFLINE_CASH', 'OFFLINE_QR')),
                ADD CONSTRAINT payments_amount_cents_check CHECK (amount_cents >= 0),
                ADD CONSTRAINT payments_status_check CHECK (status IN ('INITIATED', 'SUCCEEDED', 'EXPIRED', 'REFUND_PENDING', 'REFUNDED', 'FAILED'))
            SQL);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
