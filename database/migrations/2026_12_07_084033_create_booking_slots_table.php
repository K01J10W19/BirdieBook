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
        Schema::create('booking_slots', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_id')->constrained()->restrictOnDelete();
            $table->foreignId('court_id')->constrained()->restrictOnDelete();
            $table->date('play_date');
            $table->time('slot_start');
            $table->time('slot_end');
            $table->integer('unit_price_cents');
            $table->timestampTz('released_at')->nullable();
            $table->timestampTz('created_at')->useCurrent();
        });

        DB::statement(<<<'SQL'
            ALTER TABLE booking_slots
                ADD CONSTRAINT booking_slots_unit_price_cents_check CHECK (unit_price_cents >= 0),
                ADD CONSTRAINT booking_slots_time_range_check CHECK (slot_start < slot_end)
            SQL);

        DB::statement('CREATE UNIQUE INDEX uq_active_court_slot ON booking_slots (court_id, play_date, slot_start) WHERE released_at IS NULL');
        DB::statement('CREATE INDEX idx_active_slots_by_date ON booking_slots (play_date, court_id) WHERE released_at IS NULL');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('booking_slots');
    }
};
