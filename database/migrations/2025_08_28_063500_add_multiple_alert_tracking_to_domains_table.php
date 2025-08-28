<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('domains', function (Blueprint $table) {
            // Add tracking fields for multiple alert intervals
            $table->timestamp('last_alert_60_days')->nullable();
            $table->timestamp('last_alert_57_days')->nullable();
            $table->timestamp('last_alert_30_days')->nullable();
            $table->timestamp('last_alert_14_days')->nullable();
            $table->timestamp('last_alert_7_days')->nullable();
            $table->timestamp('last_alert_3_days')->nullable();
            $table->timestamp('last_alert_1_days')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('domains', function (Blueprint $table) {
            $table->dropColumn([
                'last_alert_60_days',
                'last_alert_57_days',
                'last_alert_30_days',
                'last_alert_14_days',
                'last_alert_7_days',
                'last_alert_3_days',
                'last_alert_1_days'
            ]);
        });
    }
};
