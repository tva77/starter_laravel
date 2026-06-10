<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SystemRequestLog extends Model
{
    use HasFactory;

    protected $table = 'system_request_logs';

    protected $fillable = [
        'endpoint',
        'logdate',
        'log_year',
        'log_month',
        'log_day',
        'session_id',
        'user_id',
        'login',
        'access_ip',
        'class_name',
        'http_host',
        'server_port',
        'request_uri',
        'request_method',
        'query_string',
        'request_headers',
        'request_body',
        'request_duration',
        'php_sapi',
    ];

    protected $casts = [
        'logdate' => 'datetime',
        'request_headers' => 'array',
        'request_body' => 'array',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
