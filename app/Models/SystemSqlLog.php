<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SystemSqlLog extends Model
{
    use HasFactory;

    protected $table = 'system_sql_logs';

    public $timestamps = false;

    protected $fillable = [
        'logdate',
        'login',
        'sql_command',
        'access_ip',
        'transaction_id',
        'session_id',
        'class_name',
        'php_sapi',
    ];

    protected $casts = [
        'logdate' => 'datetime',
    ];
}
