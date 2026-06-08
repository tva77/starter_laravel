<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('current_unit_id')->nullable()->constrained('system_units')->onDelete('set null');
            $table->foreignId('frontpage_id')->nullable()->constrained('system_programs')->onDelete('set null');
            $table->boolean('active')->default(true);
            $table->boolean('accepted_term_policy')->default(false);
            $table->boolean('two_factor_enabled')->default(false);
            $table->string('two_factor_type')->nullable();
            $table->string('two_factor_secret')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['current_unit_id']);
            $table->dropForeign(['frontpage_id']);
            $table->dropColumn([
                'current_unit_id', 'frontpage_id', 'active',
                'accepted_term_policy', 'two_factor_enabled',
                'two_factor_type', 'two_factor_secret'
            ]);
        });
    }
};
