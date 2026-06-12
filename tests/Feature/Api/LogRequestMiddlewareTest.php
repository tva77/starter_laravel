<?php

namespace Tests\Feature\Api;

use App\Models\SystemRequestLog;
use App\Models\User;
use App\Services\RequestLogService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Laravel\Sanctum\Sanctum;
use Mockery;
use Tests\TestCase;

class LogRequestMiddlewareTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_middleware_calls_request_log_service(): void
    {
        $user = User::factory()->create(['active' => true]);

        $mock = Mockery::mock(RequestLogService::class);
        $mock->shouldReceive('register')
            ->once()
            ->withArgs(function ($request, $userArg, $endpoint, $duration) {
                return $request instanceof Request
                    && $endpoint !== null
                    && is_float($duration);
            });

        $this->app->instance(RequestLogService::class, $mock);

        Sanctum::actingAs($user);
        $this->getJson('/api/user');
    }

    public function test_middleware_passes_authenticated_user_to_service(): void
    {
        $user = User::factory()->create(['active' => true]);

        $capturedUser = null;

        $mock = Mockery::mock(RequestLogService::class);
        $mock->shouldReceive('register')
            ->once()
            ->withArgs(function ($request, $userArg, $endpoint, $duration) use (&$capturedUser) {
                $capturedUser = $userArg;

                return true;
            })
            ->andReturn(new SystemRequestLog);

        $this->app->instance(RequestLogService::class, $mock);

        Sanctum::actingAs($user);
        $this->getJson('/api/user');

        $this->assertNotNull($capturedUser);
        assert($capturedUser !== null);
        $this->assertEquals($user->id, $capturedUser->id);
    }

    public function test_middleware_passes_null_user_for_unauthenticated_request(): void
    {
        $capturedUser = 'NOT_SET';

        $mock = Mockery::mock(RequestLogService::class);
        $mock->shouldReceive('register')
            ->once()
            ->withArgs(function ($request, $userArg, $endpoint, $duration) use (&$capturedUser) {
                $capturedUser = $userArg;

                return true;
            })
            ->andReturn(new SystemRequestLog);

        $this->app->instance(RequestLogService::class, $mock);

        $this->postJson('/api/auth/login', [
            'email' => 'admin@starter.local',
            'password' => 'admin123',
        ]);

        $this->assertNull($capturedUser);
    }

    public function test_middleware_passes_correct_endpoint_to_service(): void
    {
        $user = User::factory()->create(['active' => true]);
        $capturedEndpoint = null;

        $mock = Mockery::mock(RequestLogService::class);
        $mock->shouldReceive('register')
            ->once()
            ->withArgs(function ($request, $userArg, $endpoint, $duration) use (&$capturedEndpoint) {
                $capturedEndpoint = $endpoint;

                return true;
            })
            ->andReturn(new SystemRequestLog);

        $this->app->instance(RequestLogService::class, $mock);

        Sanctum::actingAs($user);
        $this->getJson('/api/ufs');

        $this->assertNotNull($capturedEndpoint);
        assert($capturedEndpoint !== null);
        $this->assertStringContainsString('ufs', $capturedEndpoint);
    }

    public function test_middleware_passes_duration_greater_than_zero(): void
    {
        $user = User::factory()->create(['active' => true]);
        $capturedDuration = null;

        $mock = Mockery::mock(RequestLogService::class);
        $mock->shouldReceive('register')
            ->once()
            ->withArgs(function ($request, $userArg, $endpoint, $duration) use (&$capturedDuration) {
                $capturedDuration = $duration;

                return true;
            })
            ->andReturn(new SystemRequestLog);

        $this->app->instance(RequestLogService::class, $mock);

        Sanctum::actingAs($user);
        $this->getJson('/api/user');

        $this->assertIsFloat($capturedDuration);
        $this->assertGreaterThan(0, $capturedDuration);
    }

    public function test_middleware_logs_request_even_when_route_returns_404(): void
    {
        $user = User::factory()->create(['active' => true]);

        $mock = Mockery::mock(RequestLogService::class);
        $mock->shouldReceive('register')
            ->once();

        $this->app->instance(RequestLogService::class, $mock);

        Sanctum::actingAs($user);
        $this->getJson('/api/rota-inexistente');
    }

    public function test_middleware_does_not_break_app_when_service_throws(): void
    {
        $user = User::factory()->create(['active' => true]);

        $mock = Mockery::mock(RequestLogService::class);
        $mock->shouldReceive('register')
            ->andThrow(new \RuntimeException('Log service failed'));

        $this->app->instance(RequestLogService::class, $mock);

        Sanctum::actingAs($user);
        $response = $this->getJson('/api/user');

        // Application should still return a valid response
        $response->assertStatus(200);
    }

    public function test_request_log_service_stores_correct_fields_in_db(): void
    {
        $service = new RequestLogService;
        $request = Request::create('/api/ufs', 'GET', [], [], [], [
            'HTTP_HOST' => 'testhost.local',
            'SERVER_PORT' => '80',
            'REMOTE_ADDR' => '192.168.1.1',
        ]);

        // Use a seeded user to avoid FK constraint issues in test environment
        $user = User::first();

        $log = $service->register(
            request: $request,
            user: $user,
            endpoint: 'api.ufs.index',
            duration: 0.123
        );

        $this->assertNotNull($log->id);
        $this->assertEquals('api.ufs.index', $log->endpoint);
        $this->assertEquals($user->id, $log->user_id);
        $this->assertEquals($user->email, $log->login);
        $this->assertEquals(123, $log->request_duration);
        $this->assertNotNull($log->logdate);
        $this->assertEquals(now()->format('Y'), $log->log_year);
        $this->assertEquals(now()->format('m'), $log->log_month);
        $this->assertEquals(now()->format('d'), $log->log_day);
    }

    public function test_request_log_service_handles_null_user(): void
    {
        $service = new RequestLogService;
        $request = Request::create('/api/auth/login', 'POST');

        $log = $service->register(
            request: $request,
            user: null,
            endpoint: 'api/auth/login',
            duration: 0.05
        );

        $this->assertNotNull($log->id);
        $this->assertNull($log->user_id);
        $this->assertNull($log->login);
    }

    public function test_request_log_service_stores_request_body(): void
    {
        $service = new RequestLogService;
        $request = Request::create('/api/auth/login', 'POST', [
            'email' => 'test@example.com',
            'password' => 'secret',
        ]);

        $log = $service->register(
            request: $request,
            user: null,
            endpoint: 'api/auth/login',
            duration: 0.01
        );

        $this->assertIsArray($log->request_body);
        $this->assertEquals('test@example.com', $log->request_body['email']);
    }
}
