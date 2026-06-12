<?php

namespace App\Models;

use Laravel\Sanctum\PersonalAccessToken as SanctumPersonalAccessToken;

/**
 * Custom PersonalAccessToken that works correctly when SQLite query-logging
 * middleware is active.
 *
 * On SQLite, PDO::lastInsertId() returns the rowid of the very last INSERT
 * on the connection. The QueryLogListener inserts a system_sql_logs row
 * synchronously inside the QueryExecuted event – which fires between the
 * real INSERT and Eloquent's lastInsertId() read – so the returned ID
 * belongs to system_sql_logs, not to this token.
 *
 * The fix: after the model is persisted, re-fetch the real primary key by
 * querying the unique `token` hash that was just written.
 */
class PersonalAccessToken extends SanctumPersonalAccessToken
{
    protected static function booted(): void
    {
        static::created(function (self $model): void {
            $real = static::where('token', $model->token)->value('id');

            if ($real && $real !== $model->id) {
                $model->id = $real;
            }
        });
    }
}
