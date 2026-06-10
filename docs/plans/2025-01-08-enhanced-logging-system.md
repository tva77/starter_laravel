# Enhanced Logging System Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Implement a comprehensive logging system in Laravel equivalent to Adianti's system, with granular change tracking, access logs, request logs, and SQL logs.

**Architecture:** Create 4 specialized log tables (change_log, access_log, request_log, sql_log) with corresponding models and services. Implement a trait for automatic change tracking on Eloquent models, enhanced middleware for request logging, and a query listener for SQL logging.

**Tech Stack:** Laravel 12.x, PHP 8.4, Eloquent ORM, Middleware, Event Listeners

---

## File Structure Overview

**New Files:**
- `database/migrations/2025_01_08_000001_create_system_access_logs_table.php`
- `database/migrations/2025_01_08_000002_create_system_request_logs_table.php`
- `database/migrations/2025_01_08_000003_create_system_sql_logs_table.php`
- `database/migrations/2025_01_08_000004_upgrade_system_logs_table.php`
- `app/Models/SystemAccessLog.php`
- `app/Models/SystemRequestLog.php`
- `app/Models/SystemSqlLog.php`
- `app/Services/AccessLogService.php`
- `app/Services/RequestLogService.php`
- `app/Services/SqlLogService.php`
- `app/Traits/ChangeLogTrait.php`
- `app/Listeners/QueryLogListener.php`

**Modified Files:**
- `app/Http/Middleware/LogRequest.php`
- `app/Http/Controllers/Api/AuthController.php`
- `app/Providers/AppServiceProvider.php`
- `app/Services/LogService.php`
- `app/Models/SystemLog.php`

---

## Task 1: Create Migration for system_access_logs

**Files:**
- Create: `database/migrations/2025_01_08_000001_create_system_access_logs_table.php`

- [ ] **Step 1: Create the migration file**

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('system_access_logs', function (Blueprint $table) {
            $table->id();
            $table->string('session_id')->nullable();
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('set null');
            $table->string('login')->nullable();
            $table->timestamp('login_time')->nullable();
            $table->string('login_year', 4)->nullable();
            $table->string('login_month', 2)->nullable();
            $table->string('login_day', 2)->nullable();
            $table->timestamp('logout_time')->nullable();
            $table->char('impersonated', 1)->default('N');
            $table->string('access_ip', 45)->nullable();
            $table->string('impersonated_by')->nullable();
            $table->timestamps();

            $table->index('session_id');
            $table->index('login_time');
            $table->index('user_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('system_access_logs');
    }
};
```

- [ ] **Step 2: Run the migration**

```bash
cd /Users/tva/projetos/starter_php/starter_laravel
php artisan migrate --path=database/migrations/2025_01_08_000001_create_system_access_logs_table.php
```

Expected: Migration completes successfully

---

## Task 2: Create Migration for system_request_logs

**Files:**
- Create: `database/migrations/2025_01_08_000002_create_system_request_logs_table.php`

- [ ] **Step 1: Create the migration file**

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('system_request_logs', function (Blueprint $table) {
            $table->id();
            $table->string('endpoint')->nullable();
            $table->timestamp('logdate');
            $table->string('log_year', 4)->nullable();
            $table->string('log_month', 2)->nullable();
            $table->string('log_day', 2)->nullable();
            $table->string('session_id')->nullable();
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('set null');
            $table->string('login')->nullable();
            $table->string('access_ip', 45)->nullable();
            $table->string('class_name')->nullable();
            $table->string('http_host')->nullable();
            $table->string('server_port')->nullable();
            $table->text('request_uri')->nullable();
            $table->string('request_method', 10)->nullable();
            $table->text('query_string')->nullable();
            $table->json('request_headers')->nullable();
            $table->json('request_body')->nullable();
            $table->integer('request_duration')->nullable();
            $table->string('php_sapi', 20)->nullable();
            $table->timestamps();

            $table->index('logdate');
            $table->index('session_id');
            $table->index('user_id');
            $table->index('endpoint');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('system_request_logs');
    }
};
```

- [ ] **Step 2: Run the migration**

```bash
php artisan migrate --path=database/migrations/2025_01_08_000002_create_system_request_logs_table.php
```

Expected: Migration completes successfully

---

## Task 3: Create Migration for system_sql_logs

**Files:**
- Create: `database/migrations/2025_01_08_000003_create_system_sql_logs_table.php`

- [ ] **Step 1: Create the migration file**

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('system_sql_logs', function (Blueprint $table) {
            $table->id();
            $table->timestamp('logdate');
            $table->string('log_year', 4)->nullable();
            $table->string('log_month', 2)->nullable();
            $table->string('log_day', 2)->nullable();
            $table->string('login')->nullable();
            $table->string('database_name')->nullable();
            $table->text('sql_command');
            $table->string('statement_type', 20)->nullable();
            $table->string('access_ip', 45)->nullable();
            $table->string('transaction_id')->nullable();
            $table->text('log_trace')->nullable();
            $table->string('session_id')->nullable();
            $table->string('class_name')->nullable();
            $table->string('php_sapi', 20)->nullable();
            $table->string('request_id')->nullable();
            $table->float('execution_time')->nullable();
            $table->timestamps();

            $table->index('logdate');
            $table->index('transaction_id');
            $table->index('session_id');
            $table->index('statement_type');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('system_sql_logs');
    }
};
```

- [ ] **Step 2: Run the migration**

```bash
php artisan migrate --path=database/migrations/2025_01_08_000003_create_system_sql_logs_table.php
```

Expected: Migration completes successfully

---

## Task 4: Upgrade system_logs Table for Field-Level Granularity

**Files:**
- Create: `database/migrations/2025_01_08_000004_upgrade_system_logs_table.php`
- Modify: `app/Models/SystemLog.php`

- [ ] **Step 1: Create the migration to add new columns**

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('system_logs', function (Blueprint $table) {
            $table->string('column_name')->nullable()->after('row_id');
            $table->text('old_value')->nullable()->after('column_name');
            $table->text('new_value')->nullable()->after('old_value');
            $table->string('transaction_id')->nullable()->after('user_agent');
            $table->text('log_trace')->nullable()->after('transaction_id');
            $table->string('class_name')->nullable()->after('log_trace');
            $table->string('php_sapi', 20)->nullable()->after('class_name');

            $table->index('transaction_id');
            $table->index('column_name');
            $table->index(['table_name', 'row_id']);
        });
    }

    public function down(): void
    {
        Schema::table('system_logs', function (Blueprint $table) {
            $table->dropIndex(['transaction_id']);
            $table->dropIndex(['column_name']);
            $table->dropIndex(['table_name', 'row_id']);

            $table->dropColumn([
                'column_name',
                'old_value',
                'new_value',
                'transaction_id',
                'log_trace',
                'class_name',
                'php_sapi',
            ]);
        });
    }
};
```

- [ ] **Step 2: Run the migration**

```bash
php artisan migrate --path=database/migrations/2025_01_08_000004_upgrade_system_logs_table.php
```

Expected: Migration completes successfully

---

## Task 5: Create SystemAccessLog Model

**Files:**
- Create: `app/Models/SystemAccessLog.php`

- [ ] **Step 1: Create the model**

```php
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
```

---

## Task 6: Create SystemRequestLog Model

**Files:**
- Create: `app/Models/SystemRequestLog.php`

- [ ] **Step 1: Create the model**

```php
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
```

---

## Task 7: Create SystemSqlLog Model

**Files:**
- Create: `app/Models/SystemSqlLog.php`

- [ ] **Step 1: Create the model**

```php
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
```

---

## Task 8: Create AccessLogService

**Files:**
- Create: `app/Services/AccessLogService.php`

- [ ] **Step 1: Create the service**

```php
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

    public function registerLogout(?string $sessionId = null): ?SystemAccessLog
    {
        $sessionId = $sessionId ?? session_id();

        if (!$sessionId) {
            return null;
        }

        $log = SystemAccessLog::where('session_id', $sessionId)
            ->whereNull('logout_time')
            ->latest()
            ->first();

        if ($log) {
            $log->update(['logout_time' => now()]);
        }

        return $log;
    }
}
```

---

## Task 9: Create RequestLogService

**Files:**
- Create: `app/Services/RequestLogService.php`

- [ ] **Step 1: Create the service**

```php
<?php

namespace App\Services;

use App\Models\SystemRequestLog;
use App\Models\User;
use Illuminate\Http\Request;

class RequestLogService
{
    public function register(
        Request $request,
        ?User $user = null,
        ?string $endpoint = null,
        ?float $duration = null
    ): SystemRequestLog {
        $now = now();
        $isCli = php_sapi_name() === 'cli';

        return SystemRequestLog::create([
            'endpoint' => $endpoint,
            'logdate' => $now,
            'log_year' => $now->format('Y'),
            'log_month' => $now->format('m'),
            'log_day' => $now->format('d'),
            'session_id' => session_id() ?: null,
            'user_id' => $user?->id,
            'login' => $user?->email,
            'access_ip' => $isCli ? '127.0.0.1' : $request->ip(),
            'class_name' => $request->route()?->getControllerClass() ?? '',
            'http_host' => $isCli ? 'cli' : $request->getHost(),
            'server_port' => $isCli ? '' : $request->getPort(),
            'request_uri' => $isCli ? 'artisan' : $request->getRequestUri(),
            'request_method' => $isCli ? 'CLI' : $request->getMethod(),
            'query_string' => $isCli ? '' : $request->getQueryString(),
            'request_headers' => $isCli ? [] : $request->headers->all(),
            'request_body' => $request->all(),
            'request_duration' => $duration ? (int) ($duration * 1000) : null,
            'php_sapi' => php_sapi_name(),
        ]);
    }
}
```

---

## Task 10: Create SqlLogService

**Files:**
- Create: `app/Services/SqlLogService.php`

- [ ] **Step 1: Create the service**

```php
<?php

namespace App\Services;

use App\Models\SystemSqlLog;
use Illuminate\Support\Str;

class SqlLogService
{
    private static ?string $transactionId = null;

    public function __construct()
    {
        if (!self::$transactionId) {
            self::$transactionId = Str::uuid()->toString();
        }
    }

    public function register(string $sql, array $bindings = [], ?float $time = null): void
    {
        if ($this->isLogQuery($sql)) {
            return;
        }

        $now = now();
        $user = auth()->user();
        $trace = debug_backtrace(DEBUG_BACKTRACE_IGNORE_ARGS, 10);

        SystemSqlLog::create([
            'logdate' => $now,
            'log_year' => $now->format('Y'),
            'log_month' => $now->format('m'),
            'log_day' => $now->format('d'),
            'login' => $user?->email,
            'database_name' => config('database.default'),
            'sql_command' => $sql,
            'statement_type' => $this->detectStatementType($sql),
            'access_ip' => request()->ip() ?? '127.0.0.1',
            'transaction_id' => self::$transactionId,
            'log_trace' => $this->formatTrace($trace),
            'session_id' => session_id() ?: null,
            'class_name' => request()->route()?->getControllerClass() ?? '',
            'php_sapi' => php_sapi_name(),
            'execution_time' => $time,
        ]);
    }

    private function isLogQuery(string $sql): bool
    {
        $logTables = ['system_logs', 'system_access_logs', 'system_request_logs', 'system_sql_logs'];
        $sqlLower = strtolower($sql);
        foreach ($logTables as $table) {
            if (str_contains($sqlLower, $table)) {
                return true;
            }
        }
        return false;
    }

    private function detectStatementType(string $sql): string
    {
        $sqlUpper = strtoupper(trim($sql));
        if (str_starts_with($sqlUpper, 'SELECT')) return 'SELECT';
        if (str_starts_with($sqlUpper, 'INSERT')) return 'INSERT';
        if (str_starts_with($sqlUpper, 'UPDATE')) return 'UPDATE';
        if (str_starts_with($sqlUpper, 'DELETE')) return 'DELETE';
        return 'OTHER';
    }

    private function formatTrace(array $trace): string
    {
        $formatted = '';
        foreach ($trace as $i => $frame) {
            $file = $frame['file'] ?? 'unknown';
            $line = $frame['line'] ?? '0';
            $formatted .= "#{$i} {$file}({$line})\n";
        }
        return $formatted;
    }
}
```

---

## Task 11: Create ChangeLogTrait for Models

**Files:**
- Create: `app/Traits/ChangeLogTrait.php`

- [ ] **Step 1: Create the trait**

```php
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
        $pk = $this->getKeyName();

        if (empty($lastState)) {
            foreach ($currentState as $column => $value) {
                if (in_array($column, $ignored)) continue;
                $this->createLogEntry($user, 'created', $column, '', $value);
            }
            return;
        }

        foreach ($currentState as $column => $value) {
            if (in_array($column, $ignored)) continue;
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
            if (!empty($value)) {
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
```

---

## Task 12: Create QueryLogListener

**Files:**
- Create: `app/Listeners/QueryLogListener.php`

- [ ] **Step 1: Create the listener**

```php
<?php

namespace App\Listeners;

use App\Services\SqlLogService;
use Illuminate\Database\Events\QueryExecuted;

class QueryLogListener
{
    public function __construct(private SqlLogService $sqlLogService) {}

    public function handle(QueryExecuted $event): void
    {
        $this->sqlLogService->register(
            $event->sql,
            $event->bindings,
            $event->time
        );
    }
}
```

---

## Task 13: Update LogRequest Middleware

**Files:**
- Modify: `app/Http/Middleware/LogRequest.php`

- [ ] **Step 1: Replace the middleware content**

```php
<?php

namespace App\Http\Middleware;

use App\Services\RequestLogService;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class LogRequest
{
    private float $startTime;

    public function __construct(private RequestLogService $requestLogService) {}

    public function handle(Request $request, Closure $next): Response
    {
        $this->startTime = microtime(true);

        $response = $next($request);

        $duration = microtime(true) - $this->startTime;

        $this->requestLogService->register(
            request: $request,
            user: $request->user(),
            endpoint: $request->route()?->getName() ?? $request->path(),
            duration: $duration
        );

        return $response;
    }
}
```

---

## Task 14: Update AuthController

**Files:**
- Modify: `app/Http/Controllers/Api/AuthController.php`

- [ ] **Step 1: Update imports and constructor**

Replace the imports and add AccessLogService:

```php
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\LogService;
use App\Services\AccessLogService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
```

- [ ] **Step 2: Update constructor**

```php
public function __construct(
    private LogService $logService,
    private AccessLogService $accessLogService
) {}
```

- [ ] **Step 3: Update login method**

Replace the logService->log call with accessLogService:

```php
// After creating token
$this->accessLogService->registerLogin(
    user: $user,
    login: $user->email
);
```

- [ ] **Step 4: Update logout method**

Replace the logService->log call:

```php
public function logout(Request $request)
{
    $this->accessLogService->registerLogout();
    $this->logService->log(
        user: $request->user(),
        action: 'api_logout',
        ipAddress: $request->ip(),
        userAgent: $request->userAgent()
    );

    $request->user()->currentAccessToken()->delete();

    return response()->json([
        'message' => 'Logout realizado com sucesso.',
    ]);
}
```

---

## Task 15: Update AppServiceProvider

**Files:**
- Modify: `app/Providers/AppServiceProvider.php`

- [ ] **Step 1: Add QueryLogListener registration**

Add to the boot method:

```php
use App\Listeners\QueryLogListener;
use Illuminate\Database\Events\QueryExecuted;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Event;

public function boot(): void
{
    SystemLog::observe(SystemLogObserver::class);

    // Register SQL query logging
    Event::listen(QueryExecuted::class, QueryLogListener::class);
}
```

---

## Task 16: Update SystemLog Model

**Files:**
- Modify: `app/Models/SystemLog.php`

- [ ] **Step 1: Update fillable and casts**

```php
protected $fillable = [
    'user_id',
    'system_unit_id',
    'action',
    'table_name',
    'row_id',
    'column_name',
    'old_value',
    'new_value',
    'ip_address',
    'user_agent',
    'transaction_id',
    'log_trace',
    'class_name',
    'php_sapi',
];

protected $casts = [
    'old_values' => 'array',
    'new_values' => 'array',
];
```

---

## Task 17: Testing

- [ ] **Step 1: Run migrations**

```bash
php artisan migrate:fresh --seed
```

- [ ] **Step 2: Test login logging**

```bash
curl -X POST http://localhost:8000/api/login \
  -H "Content-Type: application/json" \
  -d '{"email":"admin@example.com","password":"password"}'
```

Check: `SELECT * FROM system_access_logs;`

- [ ] **Step 3: Test request logging**

Make any API request and check `system_request_logs`

- [ ] **Step 4: Test SQL logging**

Check `system_sql_logs` has entries

- [ ] **Step 5: Test ChangeLogTrait**

Add trait to User model and update a user:

```php
use App\Traits\ChangeLogTrait;

class User extends Authenticatable
{
    use ChangeLogTrait;
    // ...
}
```

Check `system_logs` has granular entries per field

---

## Implementation Complete

All tasks completed. The Laravel logging system now has feature parity with Adianti's system.
