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
        Schema::table('system_logs', function (Blueprint $table) {
            $indexes = collect(DB::select("PRAGMA index_list('system_logs')"))->pluck('name');
            if ($indexes->contains('system_logs_column_name_index')) {
                $table->dropIndex('system_logs_column_name_index');
            }
            $table->dropColumn('column_name');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('system_logs', function (Blueprint $table) {
            $table->string('column_name')->nullable();
        });
    }
};
