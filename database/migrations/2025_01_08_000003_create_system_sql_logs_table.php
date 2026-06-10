<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('system_sql_logs', function (Blueprint $table) {
            $table->id();
            $table->timestamp('logdate');
            $table->string('log_year', 4)->nullable();
            $table->string('log_month', 2)->nullable();
            $table->string('log_day', 2)->nullable();
            $table->string('login')->nullable();
            $table->string('database_name')->nullable();
            $table->text('sql_command');
            $table->string('statement_type', 20)->nullable();
            $table->string('access_ip', 45)->nullable();
            $table->string('transaction_id')->nullable();
            $table->text('log_trace')->nullable();
            $table->string('session_id')->nullable();
            $table->string('class_name')->nullable();
            $table->string('php_sapi', 20)->nullable();
            $table->string('request_id')->nullable();
            $table->float('execution_time')->nullable();
            $table->timestamps();

            $table->index('logdate');
            $table->index('transaction_id');
            $table->index('session_id');
            $table->index('statement_type');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('system_sql_logs');
    }
};
