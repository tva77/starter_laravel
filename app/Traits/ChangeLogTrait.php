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
            $newValues = array_diff_key($currentState, array_flip($ignored));
            $this->createLogEntry($user, 'created', [], $newValues);
            return;
        }

        $oldValues = [];
        $newValues = [];
        foreach ($currentState as $column => $value) {
            if (in_array($column, $ignored)) {
                continue;
            }
            $oldValue = $lastState[$column] ?? null;
            if (isset($lastState[$column]) && $value != $oldValue) {
                $oldValues[$column] = $oldValue;
                $newValues[$column] = $value;
            }
        }

        if (empty($newValues)) {
            return;
        }

        $this->createLogEntry($user, 'changed', $oldValues, $newValues);
    }

    private function registerDeletionLog(): void
    {
        $user = Auth::user();
        $ignored = ['created_at', 'updated_at', 'deleted_at'];
        $values = array_diff_key($this->toArray(), array_flip($ignored));
        $this->createLogEntry($user, 'deleted', $values, []);
    }

    private function createLogEntry($user, string $operation, array $oldValues, array $newValues): void
    {
        $userId = $user?->id && \App\Models\User::where('id', $user->id)->exists() ? $user->id : null;

        SystemLog::create([
            'user_id' => $userId,
            'system_unit_id' => $userId ? ($user->current_unit_id ?? null) : null,
            'action' => $operation,
            'table_name' => $this->getTable(),
            'row_id' => $this->getKey(),
            'old_value' => empty($oldValues) ? null : json_encode($oldValues),
            'new_value' => empty($newValues) ? null : json_encode($newValues),
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'transaction_id' => $this->transactionId,
        ]);
    }
}
