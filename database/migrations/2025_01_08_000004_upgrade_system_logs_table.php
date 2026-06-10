<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('system_logs', function (Blueprint $table) {
            $table->string('column_name')->nullable()->after('row_id');
            $table->text('old_value')->nullable()->after('column_name');
            $table->text('new_value')->nullable()->after('old_value');
            $table->string('transaction_id')->nullable()->after('user_agent');
            $table->text('log_trace')->nullable()->after('transaction_id');
            $table->string('class_name')->nullable()->after('log_trace');
            $table->string('php_sapi', 20)->nullable()->after('class_name');

            $table->index('transaction_id');
            $table->index('column_name');
            $table->index(['table_name', 'row_id']);
        });
    }

    public function down(): void
    {
        Schema::table('system_logs', function (Blueprint $table) {
            $table->dropIndex(['transaction_id']);
            $table->dropIndex(['column_name']);
            $table->dropIndex(['table_name', 'row_id']);

            $table->dropColumn([
                'column_name',
                'old_value',
                'new_value',
                'transaction_id',
                'log_trace',
                'class_name',
                'php_sapi',
            ]);
        });
    }
};
