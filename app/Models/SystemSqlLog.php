<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SystemSqlLog extends Model
{
    use HasFactory;

    protected $table = 'system_sql_logs';

    protected $fillable = [
        'logdate',
        'log_year',
        'log_month',
        'log_day',
        'login',
        'database_name',
        'sql_command',
        'statement_type',
        'access_ip',
        'transaction_id',
        'log_trace',
        'session_id',
        'class_name',
        'php_sapi',
        'request_id',
        'execution_time',
    ];

    protected $casts = [
        'logdate' => 'datetime',
        'execution_time' => 'float',
    ];
}
