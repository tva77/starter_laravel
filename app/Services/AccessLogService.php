<?php

namespace App\Services;

use App\Models\SystemAccessLog;
use App\Models\User;

class AccessLogService
{
    public function registerLogin(
        ?User $user = null,
        ?string $login = null,
        bool $impersonated = false,
        ?string $impersonatedBy = null
    ): SystemAccessLog {
        $sessionId = session_id() ?: uniqid('api_', true);
        $now = now();

        return SystemAccessLog::create([
            'session_id' => $sessionId,
            'user_id' => $user?->id,
            'login' => $login ?? $user?->email,
            'login_time' => $now,
            'login_year' => $now->format('Y'),
            'login_month' => $now->format('m'),
            'login_day' => $now->format('d'),
            'impersonated' => $impersonated ? 'Y' : 'N',
            'impersonated_by' => $impersonatedBy,
            'access_ip' => request()->ip(),
        ]);
    }

    public function registerLogout(?string $sessionId = null, ?int $userId = null): ?SystemAccessLog
    {
        try {
            $sessionId = $sessionId ?? session_id() ?: null;
        } catch (\Exception $e) {
            $sessionId = null;
        }

        $query = SystemAccessLog::whereNull('logout_time')->latest();

        if ($sessionId) {
            $query->where('session_id', $sessionId);
        } elseif ($userId) {
            // Stateless API requests have no PHP session; fall back to the most
            // recent open session for the authenticated user.
            $query->where('user_id', $userId);
        } else {
            return null;
        }

        $log = $query->first();

        if ($log) {
            $log->update(['logout_time' => now()]);
        }

        return $log;
    }

    public function getStatsByDay(?int $year = null, ?int $month = null): array
    {
        $year = $year ?? (int) date('Y');
        $month = $month ?? (int) date('m');

        $logs = SystemAccessLog::where('login_year', $year)
            ->where('login_month', str_pad((string) $month, 2, '0', STR_PAD_LEFT))
            ->get();

        $accesses = [];

        foreach ($logs as $log) {
            $day = $log->login_day;
            if (! isset($accesses[$day])) {
                $accesses[$day] = 0;
            }
            $accesses[$day]++;
        }

        return $accesses;
    }

    public function getActiveSessions(?int $userId = null): int
    {
        $query = SystemAccessLog::whereNull('logout_time');

        if ($userId) {
            $query->where('user_id', $userId);
        }

        return $query->distinct('session_id')->count('session_id');
    }
}
