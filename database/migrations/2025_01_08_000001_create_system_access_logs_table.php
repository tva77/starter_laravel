<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('system_access_logs', function (Blueprint $table) {
            $table->id();
            $table->string('session_id')->nullable();
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('set null');
            $table->string('login')->nullable();
            $table->timestamp('login_time')->nullable();
            $table->string('login_year', 4)->nullable();
            $table->string('login_month', 2)->nullable();
            $table->string('login_day', 2)->nullable();
            $table->timestamp('logout_time')->nullable();
            $table->char('impersonated', 1)->default('N');
            $table->string('access_ip', 45)->nullable();
            $table->string('impersonated_by')->nullable();
            $table->timestamps();

            $table->index('session_id');
            $table->index('login_time');
            $table->index('user_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('system_access_logs');
    }
};
