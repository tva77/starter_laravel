<?php

namespace App\Traits;

use App\Models\SystemLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

trait ChangeLogTrait
{
    private ?array $lastState = null;

    private ?string $transactionId = null;

    public static function bootChangeLogTrait(): void
    {
        static::saving(function (Model $model) {
            if ($model->exists) {
                $original = static::find($model->getKey());
                if ($original) {
                    $model->lastState = $original->toArray();
                }
            }
            $model->transactionId = Str::uuid()->toString();
        });

        static::saved(function (Model $model) {
            $model->registerChangeLog();
        });

        static::deleted(function (Model $model) {
            $model->registerDeletionLog();
        });
    }

    private function registerChangeLog(): void
    {
        $user = Auth::user();
        $currentState = $this->toArray();
        $lastState = $this->lastState ?? [];
        $ignored = ['created_at', 'updated_at', 'deleted_at'];

        if (empty($lastState)) {
            foreach ($currentState as $column => $value) {
                if (in_array($column, $ignored)) {
                    continue;
                }
                $this->createLogEntry($user, 'created', $column, '', $value);
            }

            return;
        }

        foreach ($currentState as $column => $value) {
            if (in_array($column, $ignored)) {
                continue;
            }
            $oldValue = $lastState[$column] ?? null;

            if (isset($lastState[$column]) && $value != $oldValue) {
                $this->createLogEntry($user, 'changed', $column, $oldValue, $value);
            }
        }
    }

    private function registerDeletionLog(): void
    {
        $user = Auth::user();
        foreach ($this->toArray() as $column => $value) {
            if (! empty($value)) {
                $this->createLogEntry($user, 'deleted', $column, $value, '');
            }
        }
    }

    private function createLogEntry($user, string $operation, string $column, mixed $oldValue, mixed $newValue): void
    {
        $trace = debug_backtrace(DEBUG_BACKTRACE_IGNORE_ARGS, 10);
        $traceString = '';
        foreach ($trace as $i => $frame) {
            $file = $frame['file'] ?? 'unknown';
            $line = $frame['line'] ?? '0';
            $traceString .= "#{$i} {$file}({$line})\n";
        }

        SystemLog::create([
            'user_id' => $user?->id,
            'system_unit_id' => $user?->current_unit_id ?? null,
            'action' => $operation,
            'table_name' => $this->getTable(),
            'row_id' => $this->getKey(),
            'column_name' => $column,
            'old_value' => is_scalar($oldValue) ? (string) $oldValue : serialize($oldValue),
            'new_value' => is_scalar($newValue) ? (string) $newValue : serialize($newValue),
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'transaction_id' => $this->transactionId,
            'log_trace' => $traceString,
            'class_name' => request()->route()?->getControllerClass() ?? '',
            'php_sapi' => php_sapi_name(),
        ]);
    }
}
