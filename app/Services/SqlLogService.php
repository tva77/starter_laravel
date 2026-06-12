<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use PDO;

class SqlLogService
{
    private static ?string $transactionId = null;

    private static bool $isLogging = false;

    /**
     * Dedicated PDO connection used exclusively for writing log rows.
     *
     * Keeping this separate from the application's main connection ensures
     * that our INSERT never touches PDO::lastInsertId() on the connection
     * that triggered the QueryExecuted event, which would otherwise corrupt
     * the primary key that Eloquent reads back for the original model.
     */
    private static ?PDO $logPdo = null;

    private static function logPdo(): ?PDO
    {
        if (self::$logPdo !== null) {
            return self::$logPdo;
        }

        $config = config('database.connections.'.config('database.default'));

        if (($config['driver'] ?? '') !== 'sqlite') {
            // For non-SQLite databases lastInsertId() is per-table, so the
            // main connection is safe to use. Fall back to the main PDO.
            return null;
        }

        try {
            self::$logPdo = new PDO('sqlite:'.$config['database']);
            self::$logPdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (\Exception) {
            self::$logPdo = null;
        }

        return self::$logPdo;
    }

    public function __construct()
    {
        if (! self::$transactionId) {
            self::$transactionId = Str::uuid()->toString();
        }
    }

    public function register(string $sql, array $bindings = [], ?float $time = null): void
    {
        // Prevent recursive logging
        if (self::$isLogging) {
            return;
        }

        if ($this->isLogQuery($sql)) {
            return;
        }

        if (str_starts_with(strtoupper(ltrim($sql)), 'SELECT')) {
            return;
        }

        // Skip logging during migrations or if table doesn't exist (testing environment)
        if (! Schema::hasTable('system_sql_logs')) {
            return;
        }

        self::$isLogging = true;

        try {
            $now = now();
            $user = auth()->user();
            $trace = debug_backtrace(DEBUG_BACKTRACE_IGNORE_ARGS, 10);

            // Write via a dedicated PDO connection (SQLite) or the main PDO
            // (other drivers). This prevents the log INSERT from changing
            // PDO::lastInsertId() on the application's main connection, which
            // would otherwise corrupt the primary key that Eloquent reads back
            // for the model that triggered the original QueryExecuted event.
            $pdo = self::logPdo() ?? DB::getPdo();
            $stmt = $pdo->prepare(
                'INSERT INTO system_sql_logs
                    (logdate, log_year, log_month, log_day, login, database_name,
                     sql_command, statement_type, access_ip, transaction_id,
                     log_trace, session_id, class_name, php_sapi, execution_time,
                     created_at, updated_at)
                 VALUES
                    (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
            );
            $stmt->execute([
                $now->toDateTimeString(),
                $now->format('Y'),
                $now->format('m'),
                $now->format('d'),
                $user?->email,
                config('database.default'),
                $sql,
                $this->detectStatementType($sql),
                request()->ip() ?? '127.0.0.1',
                self::$transactionId,
                $this->formatTrace($trace),
                session_id() ?: null,
                request()->route()?->getControllerClass() ?? '',
                php_sapi_name(),
                $time,
                $now->toDateTimeString(),
                $now->toDateTimeString(),
            ]);
        } catch (\Exception $e) {
            // Silently fail if logging fails (e.g., during testing or migrations)
            if (! app()->environment('testing')) {
                \Log::warning('Failed to log SQL query: '.$e->getMessage());
            }
        } finally {
            self::$isLogging = false;
        }
    }

    private function isLogQuery(string $sql): bool
    {
        $logTables = ['system_logs', 'system_access_logs', 'system_request_logs', 'system_sql_logs'];
        $sqlLower = strtolower($sql);
        foreach ($logTables as $table) {
            if (str_contains($sqlLower, $table)) {
                return true;
            }
        }

        return false;
    }

    private function detectStatementType(string $sql): string
    {
        $sqlUpper = strtoupper(trim($sql));
        if (str_starts_with($sqlUpper, 'SELECT')) {
            return 'SELECT';
        }
        if (str_starts_with($sqlUpper, 'INSERT')) {
            return 'INSERT';
        }
        if (str_starts_with($sqlUpper, 'UPDATE')) {
            return 'UPDATE';
        }
        if (str_starts_with($sqlUpper, 'DELETE')) {
            return 'DELETE';
        }

        return 'OTHER';
    }

    private function formatTrace(array $trace): string
    {
        $formatted = '';
        foreach ($trace as $i => $frame) {
            $file = $frame['file'] ?? 'unknown';
            $line = $frame['line'] ?? '0';
            $formatted .= "#{$i} {$file}({$line})\n";
        }

        return $formatted;
    }
}
