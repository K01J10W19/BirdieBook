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
        Schema::create('pricing_rules', function (Blueprint $table) {
            $table->id();
            $table->string('court_tier', 20);
            $table->string('day_type', 20);
            $table->time('start_time');
            $table->time('end_time');
            $table->integer('price_cents');
            $table->boolean('is_active')->default(true);
            $table->timestampTz('created_at');
            $table->timestampTz('updated_at');

            $table->index(['court_tier', 'day_type', 'is_active'], 'idx_pricing_rules_match');
        });

        DB::statement(<<<'SQL'
            ALTER TABLE pricing_rules
                ADD CONSTRAINT pricing_rules_court_tier_check CHECK (court_tier IN ('STANDARD', 'VIP')),
                ADD CONSTRAINT pricing_rules_day_type_check CHECK (day_type IN ('WEEKDAY', 'WEEKEND')),
                ADD CONSTRAINT pricing_rules_price_cents_check CHECK (price_cents >= 0),
                ADD CONSTRAINT pricing_rules_time_range_check CHECK (start_time < end_time)
            SQL);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pricing_rules');
    }
};
