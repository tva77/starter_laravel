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
        Schema::table('system_sql_logs', function (Blueprint $table) {
            $indexes = collect(DB::select("PRAGMA index_list('system_sql_logs')"))->pluck('name');
            if ($indexes->contains('system_sql_logs_statement_type_index')) {
                $table->dropIndex('system_sql_logs_statement_type_index');
            }
            $table->dropColumn(['statement_type', 'execution_time', 'created_at', 'updated_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('system_sql_logs', function (Blueprint $table) {
            $table->string('log_year', 4)->nullable();
            $table->string('log_month', 2)->nullable();
            $table->string('log_day', 2)->nullable();
            $table->string('database_name')->nullable();
            $table->string('statement_type', 20)->nullable();
            $table->float('execution_time')->nullable();
            $table->timestamps();
        });
    }
};
