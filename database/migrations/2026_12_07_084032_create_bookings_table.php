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
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->string('booking_no', 32)->unique();
            $table->foreignId('user_id')->nullable()->constrained()->restrictOnDelete();
            $table->string('guest_name', 100)->nullable();
            $table->string('guest_phone', 30)->nullable();
            $table->string('booking_source', 20)->default('ONLINE');
            $table->foreignId('court_id')->constrained()->restrictOnDelete();
            $table->date('play_date');
            $table->time('start_time');
            $table->time('end_time');
            $table->timestampTz('start_at');
            $table->smallInteger('slot_count');
            $table->char('currency', 3)->default('MYR');
            $table->integer('total_cents');
            $table->string('status', 24)->default('PENDING_PAYMENT');
            $table->timestampTz('expires_at')->nullable();
            $table->string('idempotency_key', 64)->nullable();
            $table->timestampTz('checked_in_at')->nullable();
            $table->timestampTz('cancelled_at')->nullable();
            $table->foreignId('cancelled_by')->nullable()->constrained('users')->restrictOnDelete();
            $table->text('cancel_reason')->nullable();
            $table->foreignId('created_by')->constrained('users')->restrictOnDelete();
            $table->timestampTz('created_at');
            $table->timestampTz('updated_at');
        });

        DB::statement(<<<'SQL'
            ALTER TABLE bookings
                ADD CONSTRAINT bookings_booking_source_check CHECK (booking_source IN ('ONLINE', 'WALK_IN')),
                ADD CONSTRAINT bookings_slot_count_check CHECK (slot_count BETWEEN 1 AND 4),
                ADD CONSTRAINT bookings_total_cents_check CHECK (total_cents >= 0),
                ADD CONSTRAINT bookings_status_check CHECK (status IN ('PENDING_PAYMENT', 'CONFIRMED', 'COMPLETED', 'EXPIRED', 'CANCELLED', 'REFUND_PENDING', 'REFUNDED')),
                ADD CONSTRAINT bookings_time_range_check CHECK (start_time < end_time),
                ADD CONSTRAINT bookings_online_requires_user_check CHECK (booking_source <> 'ONLINE' OR user_id IS NOT NULL)
            SQL);

        DB::statement("CREATE UNIQUE INDEX uq_one_pending_booking_per_user ON bookings (user_id) WHERE status = 'PENDING_PAYMENT' AND user_id IS NOT NULL");
        DB::statement('CREATE UNIQUE INDEX uq_bookings_user_idempotency ON bookings (user_id, idempotency_key) WHERE idempotency_key IS NOT NULL');
        DB::statement("CREATE INDEX idx_bookings_pending_expiry ON bookings (expires_at) WHERE status = 'PENDING_PAYMENT'");
        DB::statement('CREATE INDEX idx_bookings_user_list ON bookings (user_id, created_at DESC)');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
