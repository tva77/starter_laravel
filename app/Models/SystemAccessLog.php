<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SystemAccessLog extends Model
{
    use HasFactory;

    protected $table = 'system_access_logs';

    protected $fillable = [
        'session_id',
        'user_id',
        'login',
        'login_time',
        'login_year',
        'login_month',
        'login_day',
        'logout_time',
        'impersonated',
        'access_ip',
        'impersonated_by',
    ];

    protected $casts = [
        'login_time' => 'datetime',
        'logout_time' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function scopeForUser($query, int $userId)
    {
        return $query->where('user_id', $userId);
    }

    public function scopeForSession($query, string $sessionId)
    {
        return $query->where('session_id', $sessionId);
    }

    public function scopeCurrentMonth($query)
    {
        return $query->where('login_year', date('Y'))
            ->where('login_month', date('m'));
    }
}
