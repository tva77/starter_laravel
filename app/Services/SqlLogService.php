<?php

namespace App\Services;

use App\Models\SystemSqlLog;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class SqlLogService
{
    private static ?string $transactionId = null;
    private static bool $isLogging = false;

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

        // Skip logging during migrations or if table doesn't exist (testing environment)
        if (! Schema::hasTable('system_sql_logs')) {
            return;
        }

        self::$isLogging = true;

        try {
            $now = now();
            $user = auth()->user();
            $trace = debug_backtrace(DEBUG_BACKTRACE_IGNORE_ARGS, 10);

            SystemSqlLog::create([
                'logdate' => $now,
                'log_year' => $now->format('Y'),
                'log_month' => $now->format('m'),
                'log_day' => $now->format('d'),
                'login' => $user?->email,
                'database_name' => config('database.default'),
                'sql_command' => $sql,
                'statement_type' => $this->detectStatementType($sql),
                'access_ip' => request()->ip() ?? '127.0.0.1',
                'transaction_id' => self::$transactionId,
                'log_trace' => $this->formatTrace($trace),
                'session_id' => session_id() ?: null,
                'class_name' => request()->route()?->getControllerClass() ?? '',
                'php_sapi' => php_sapi_name(),
                'execution_time' => $time,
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
