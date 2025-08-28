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
            $table->string('registrar')->nullable();
            $table->datetime('creation_date')->nullable();
            $table->string('domain_age')->nullable();
            $table->string('ip_address')->nullable();
            $table->text('name_servers')->nullable();
            $table->boolean('ssl_valid')->default(false);
            $table->string('ssl_issuer')->nullable();
            $table->datetime('ssl_valid_from')->nullable();
            $table->datetime('ssl_valid_until')->nullable();
            $table->string('uptime_status')->nullable();
            $table->string('response_time')->nullable();
            $table->json('dns_records')->nullable();
            $table->json('whois_data')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('domains', function (Blueprint $table) {
            $table->dropColumn([
                'registrar',
                'creation_date',
                'domain_age',
                'ip_address',
                'name_servers',
                'ssl_valid',
                'ssl_issuer',
                'ssl_valid_from',
                'ssl_valid_until',
                'uptime_status',
                'response_time',
                'dns_records',
                'whois_data',
            ]);
        });
    }
};
