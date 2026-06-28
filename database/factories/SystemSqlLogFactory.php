<?php

namespace Database\Factories;

use App\Models\SystemSqlLog;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<SystemSqlLog>
 */
class SystemSqlLogFactory extends Factory
{
    public function definition(): array
    {
        $now = now();
        $type = fake()->randomElement(['SELECT', 'INSERT', 'UPDATE', 'DELETE']);
        $tables = ['ufs', 'cidades', 'users', 'permissions', 'personal_access_tokens'];
        $table = fake()->randomElement($tables);

        $sql = match ($type) {
            'SELECT' => "select * from \"{$table}\" where \"id\" = ?",
            'INSERT' => "insert into \"{$table}\" (\"name\", \"created_at\") values (?, ?)",
            'UPDATE' => "update \"{$table}\" set \"updated_at\" = ? where \"id\" = ?",
            'DELETE' => "delete from \"{$table}\" where \"id\" = ?",
        };

        return [
            'logdate' => $now,
            'login' => fake()->optional()->safeEmail(),
            'sql_command' => $sql,
            'access_ip' => fake()->ipv4(),
            'transaction_id' => fake()->uuid(),
            'session_id' => fake()->uuid(),
            'class_name' => '',
            'php_sapi' => 'fpm-fcgi',
        ];
    }
}
