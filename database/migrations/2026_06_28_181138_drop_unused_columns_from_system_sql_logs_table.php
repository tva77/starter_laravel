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
        Schema::table('system_sql_logs', function (Blueprint $table) {
            $table->dropColumn(['log_trace', 'request_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('system_sql_logs', function (Blueprint $table) {
            $table->text('log_trace')->nullable()->after('transaction_id');
            $table->string('request_id')->nullable()->after('php_sapi');
        });
    }
};
