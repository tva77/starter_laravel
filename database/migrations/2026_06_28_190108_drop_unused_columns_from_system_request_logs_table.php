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
        Schema::table('system_request_logs', function (Blueprint $table) {
            $table->dropColumn(['log_year', 'log_month', 'log_day', 'request_duration', 'php_sapi', 'created_at', 'updated_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('system_request_logs', function (Blueprint $table) {
            $table->string('log_year', 4)->nullable();
            $table->string('log_month', 2)->nullable();
            $table->string('log_day', 2)->nullable();
            $table->integer('request_duration')->nullable();
            $table->string('php_sapi', 20)->nullable();
            $table->timestamps();
        });
    }
};
