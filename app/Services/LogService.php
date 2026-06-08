<?php

namespace App\Services;

use App\Models\SystemLog;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class LogService
{
    public function log(
        ?User $user = null,
        string $action,
        ?string $tableName = null,
        ?int $rowId = null,
        ?array $oldValues = null,
        ?array $newValues = null,
        ?string $ipAddress = null,
        ?string $userAgent = null
    ): SystemLog {
        return SystemLog::create([
            'user_id' => $user?->id,
            'system_unit_id' => $user?->current_unit_id,
            'action' => $action,
            'table_name' => $tableName,
            'row_id' => $rowId,
            'old_values' => $oldValues,
            'new_values' => $newValues,
            'ip_address' => $ipAddress,
            'user_agent' => $userAgent,
        ]);
    }

    public function logModelChange(
        User $user,
        string $action,
        Model $model,
        ?array $oldValues = null,
        ?array $newValues = null,
        ?string $ipAddress = null,
        ?string $userAgent = null
    ): SystemLog {
        return $this->log(
            user: $user,
            action: $action,
            tableName: $model->getTable(),
            rowId: $model->getKey(),
            oldValues: $oldValues,
            newValues: $newValues,
            ipAddress: $ipAddress,
            userAgent: $userAgent
        );
    }
}
