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
        Schema::create('venue_settings', function (Blueprint $table) {
            $table->smallInteger('id')->default(1)->primary();
            $table->string('venue_name', 120);
            $table->string('timezone', 64)->default('Asia/Kuala_Lumpur');
            $table->char('currency', 3)->default('MYR');
            $table->time('open_time')->default('08:00:00');
            $table->time('close_time')->default('23:00:00');
            $table->smallInteger('max_advance_days')->default(14);
            $table->smallInteger('min_cutoff_minutes')->default(15);
            $table->smallInteger('lock_duration_minutes')->default(10);
            $table->smallInteger('free_cancel_hours')->default(24);
            $table->smallInteger('max_slots_per_booking')->default(4);
            $table->timestampTz('updated_at')->useCurrent();
        });

        DB::statement(<<<'SQL'
            ALTER TABLE venue_settings
                ADD CONSTRAINT venue_settings_id_check CHECK (id = 1),
                ADD CONSTRAINT venue_settings_max_advance_days_check CHECK (max_advance_days BETWEEN 1 AND 90),
                ADD CONSTRAINT venue_settings_min_cutoff_minutes_check CHECK (min_cutoff_minutes >= 0),
                ADD CONSTRAINT venue_settings_lock_duration_minutes_check CHECK (lock_duration_minutes BETWEEN 5 AND 30),
                ADD CONSTRAINT venue_settings_free_cancel_hours_check CHECK (free_cancel_hours >= 0),
                ADD CONSTRAINT venue_settings_max_slots_per_booking_check CHECK (max_slots_per_booking BETWEEN 1 AND 8),
                ADD CONSTRAINT venue_settings_opening_hours_check CHECK (open_time < close_time)
            SQL);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('venue_settings');
    }
};
