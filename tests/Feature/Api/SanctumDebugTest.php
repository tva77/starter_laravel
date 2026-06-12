<?php

namespace Tests\Feature\Api;

use App\Models\PersonalAccessToken;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class SanctumDebugTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Regression test: the token ID embedded in plainTextToken must match the
     * actual row written to personal_access_tokens. On SQLite, a query-logging
     * listener can clobber PDO::lastInsertId(), causing a mismatch and making
     * every token look invalid to Sanctum.
     */
    public function test_created_token_id_matches_database_row(): void
    {
        $user = User::factory()->create(['active' => true, 'email_verified_at' => now()]);

        $newToken = $user->createToken('test');
        $prefix = (int) explode('|', $newToken->plainTextToken)[0];

        $this->assertNotNull(
            PersonalAccessToken::find($prefix),
            "Token ID {$prefix} not found in personal_access_tokens — lastInsertId mismatch detected"
        );
    }

    public function test_sanctum_token_auth(): void
    {
        $user = User::factory()->create(['active' => true, 'email_verified_at' => now()]);

        Sanctum::actingAs($user);

        $this->getJson('/api/user')->assertOk();
    }
}
