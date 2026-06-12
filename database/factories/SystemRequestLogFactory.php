<?php

namespace Database\Factories;

use App\Models\SystemRequestLog;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<SystemRequestLog>
 */
class SystemRequestLogFactory extends Factory
{
    public function definition(): array
    {
        $now = now();
        $method = fake()->randomElement(['GET', 'POST', 'PUT', 'DELETE']);
        $endpoint = fake()->randomElement(['api/ufs', 'api/cidades', 'api/user', 'api/auth/login']);

        return [
            'endpoint' => $endpoint,
            'logdate' => $now,
            'log_year' => $now->format('Y'),
            'log_month' => $now->format('m'),
            'log_day' => $now->format('d'),
            'session_id' => fake()->uuid(),
            'user_id' => null,
            'login' => fake()->optional()->safeEmail(),
            'access_ip' => fake()->ipv4(),
            'class_name' => '',
            'http_host' => '127.0.0.1',
            'server_port' => '8000',
            'request_uri' => '/'.$endpoint,
            'request_method' => $method,
            'query_string' => null,
            'request_headers' => ['Accept' => 'application/json'],
            'request_body' => null,
            'request_duration' => fake()->numberBetween(5, 500),
            'php_sapi' => 'fpm-fcgi',
        ];
    }
}
