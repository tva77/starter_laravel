<?php

namespace Tests\Feature\Api;

use App\Models\SystemAccessLog;
use App\Models\User;
use App\Services\AccessLogService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class AccessLogServiceTest extends TestCase
{
    use RefreshDatabase;

    private AccessLogService $svc;

    protected function setUp(): void
    {
        parent::setUp();
        $this->svc = app(AccessLogService::class);
    }

    // ── registerLogin ──────────────────────────────────────────────────────────

    public function test_register_login_creates_access_log_row(): void
    {
        $user = User::factory()->create();

        $log = $this->svc->registerLogin(user: $user, login: $user->email);

        $this->assertDatabaseHas(SystemAccessLog::class, [
            'id' => $log->id,
            'user_id' => $user->id,
            'login' => $user->email,
        ]);
        $this->assertNotNull($log->session_id);
        $this->assertNull($log->logout_time);
    }

    public function test_register_login_generates_api_session_id_when_no_php_session(): void
    {
        // PHP CLI / stateless API: session_id() returns ""
        $user = User::factory()->create();

        $log = $this->svc->registerLogin(user: $user, login: $user->email);

        // Session id must be non-empty (falls back to uniqid)
        $this->assertNotEmpty($log->session_id);
    }

    // ── registerLogout by session_id ───────────────────────────────────────────

    public function test_register_logout_by_session_id_sets_logout_time(): void
    {
        $user = User::factory()->create();
        $log = $this->svc->registerLogin(user: $user, login: $user->email);

        $result = $this->svc->registerLogout(sessionId: $log->session_id);

        $this->assertNotNull($result);
        $this->assertNotNull($result->logout_time);
        $this->assertDatabaseMissing(SystemAccessLog::class, [
            'id' => $log->id,
            'logout_time' => null,
        ]);
    }

    // ── registerLogout by user_id (API / stateless) ────────────────────────────

    /**
     * Regression: API logout must record logout_time even when session_id() is "".
     * Before the fix, registerLogout() called session_id() which returns "" for
     * stateless API requests, bailed out early, and never updated logout_time.
     */
    public function test_register_logout_by_user_id_sets_logout_time_when_no_php_session(): void
    {
        $user = User::factory()->create();

        // Simulate API login: session_id() is "" so an api_xxx id is generated.
        $log = $this->svc->registerLogin(user: $user, login: $user->email);
        $this->assertStringStartsWith('api_', $log->session_id);

        // Simulate API logout: no sessionId arg (mirrors AuthController), but userId passed.
        $result = $this->svc->registerLogout(userId: $user->id);

        $this->assertNotNull($result, 'logout_time must be recorded for API logouts');
        $this->assertNotNull($result->logout_time);
    }

    public function test_register_logout_returns_null_when_no_session_and_no_user_id(): void
    {
        $result = $this->svc->registerLogout();

        $this->assertNull($result);
    }

    public function test_register_logout_returns_null_when_user_has_no_open_session(): void
    {
        $user = User::factory()->create();
        // No login → no open session for this user

        $result = $this->svc->registerLogout(userId: $user->id);

        $this->assertNull($result);
    }

    // ── Full HTTP flow ─────────────────────────────────────────────────────────

    /**
     * End-to-end regression: POST /api/auth/logout must persist logout_time
     * in system_access_logs for a token-authenticated user.
     */
    public function test_api_logout_endpoint_records_logout_time(): void
    {
        $user = User::factory()->create(['active' => true, 'email_verified_at' => now()]);
        Sanctum::actingAs($user);

        // Manually create an open access-log row (as login would)
        $log = $this->svc->registerLogin(user: $user, login: $user->email);
        $this->assertNull($log->logout_time);

        $this->postJson('/api/auth/logout')->assertOk();

        $this->assertNotNull($log->fresh()->logout_time);
    }
}
