<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('system_request_logs', function (Blueprint $table) {
            $table->id();
            $table->string('endpoint')->nullable();
            $table->timestamp('logdate');
            $table->string('log_year', 4)->nullable();
            $table->string('log_month', 2)->nullable();
            $table->string('log_day', 2)->nullable();
            $table->string('session_id')->nullable();
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('set null');
            $table->string('login')->nullable();
            $table->string('access_ip', 45)->nullable();
            $table->string('class_name')->nullable();
            $table->string('http_host')->nullable();
            $table->string('server_port')->nullable();
            $table->text('request_uri')->nullable();
            $table->string('request_method', 10)->nullable();
            $table->text('query_string')->nullable();
            $table->json('request_headers')->nullable();
            $table->json('request_body')->nullable();
            $table->integer('request_duration')->nullable();
            $table->string('php_sapi', 20)->nullable();
            $table->timestamps();

            $table->index('logdate');
            $table->index('session_id');
            $table->index('user_id');
            $table->index('endpoint');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('system_request_logs');
    }
};
