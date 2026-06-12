<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use App\Http\Resources\UserResource;
use App\Models\User;
use App\Services\AccessLogService;
use App\Services\LogService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function __construct(
        private LogService $logService,
        private AccessLogService $accessLogService
    ) {}

    public function login(LoginRequest $request)
    {
        $user = User::where('email', $request->email)
            ->where('active', true)
            ->first();

        if (! $user || ! Hash::check($request->password, $user->password)) {
            throw ValidationException::withMessages([
                'email' => ['As credenciais fornecidas estão incorretas.'],
            ]);
        }

        $deviceName = $request->device_name ?? 'API Client';
        $token = $user->createToken($deviceName)->plainTextToken;

        // Register access log
        $this->accessLogService->registerLogin(
            user: $user,
            login: $user->email
        );

        // Also log to system_logs for compatibility
        $this->logService->log(
            user: $user,
            action: 'api_login',
            ipAddress: $request->ip(),
            userAgent: $request->userAgent()
        );

        $user->load(['currentUnit', 'units', 'roles', 'permissions']);

        return response()->json([
            'token' => $token,
            'token_type' => 'Bearer',
            'user' => new UserResource($user),
        ]);
    }

    public function user(Request $request)
    {
        $user = $request->user();
        $user->load(['currentUnit', 'units', 'roles', 'permissions']);

        return new UserResource($user);
    }

    public function logout(Request $request)
    {
        // Delete current access token if it exists
        if ($request->user()->currentAccessToken()) {
            $request->user()->currentAccessToken()->delete();
        }

        // Register logout in access log (skip if no session)
        try {
            $this->accessLogService->registerLogout(userId: $request->user()->id);
        } catch (\Exception $e) {
            // Ignore logging errors during logout
        }

        // Also log to system_logs for compatibility (skip if error)
        try {
            $this->logService->log(
                user: $request->user(),
                action: 'api_logout',
                ipAddress: $request->ip(),
                userAgent: $request->userAgent()
            );
        } catch (\Exception $e) {
            // Ignore logging errors during logout
        }

        return response()->json([
            'message' => 'Logout realizado com sucesso.',
        ]);
    }

    public function refresh(Request $request)
    {
        $user = $request->user();

        $request->user()->currentAccessToken()->delete();

        $token = $user->createToken('API Client')->plainTextToken;

        return response()->json([
            'token' => $token,
            'token_type' => 'Bearer',
        ]);
    }
}
