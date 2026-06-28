<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SystemLog extends Model
{
    use HasFactory;

    protected $table = 'system_logs';

    protected $fillable = [
        'user_id',
        'system_unit_id',
        'action',
        'table_name',
        'row_id',
        'old_value',
        'new_value',
        'ip_address',
        'user_agent',
        'transaction_id',
    ];

    protected $casts = [];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function unit(): BelongsTo
    {
        return $this->belongsTo(Unit::class, 'system_unit_id');
    }

    public function scopeForUser($query, int $userId)
    {
        return $query->where('user_id', $userId);
    }

    public function scopeForUnit($query, int $unitId)
    {
        return $query->where('system_unit_id', $unitId);
    }

    public function scopeOfAction($query, string $action)
    {
        return $query->where('action', $action);
    }
}
