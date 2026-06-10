<?php

namespace Tests\Feature\Api;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Laravel\Sanctum\PersonalAccessToken;
use Tests\TestCase;

class SanctumDebugTest extends TestCase
{
    use RefreshDatabase;

    public function test_sanctum_token_auth()
    {
        $user = User::factory()->create(['active' => true, 'email_verified_at' => now()]);

        echo "\nDB: ".DB::connection()->getDatabaseName()."\n";
        echo 'Created user ID: '.$user->id."\n";
        echo 'PAT count: '.PersonalAccessToken::count()."\n";

        $token = $user->createToken('test')->plainTextToken;
        echo 'Token: '.substr($token, 0, 15)."...\n";
        echo 'PAT after: '.PersonalAccessToken::count()."\n";

        $response = $this->withToken($token)->getJson('/api/user');
        echo 'HTTP Status: '.$response->getStatusCode()."\n";
        echo 'Response: '.$response->getContent()."\n";
    }
}
