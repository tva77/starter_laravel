<?php

namespace Tests\Feature\Api;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class AuthControllerTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_user_can_login_with_valid_credentials()
    {
        $user = User::where('email', 'admin@starter.local')->first();

        $response = $this->postJson('/api/auth/login', [
            'email' => 'admin@starter.local',
            'password' => 'admin123',
        ]);

        $response->assertStatus(200)
            ->assertJsonStructure([
                'token',
                'token_type',
                'user' => ['id', 'name', 'email'],
            ]);
    }

    public function test_user_cannot_login_with_invalid_credentials()
    {
        $response = $this->postJson('/api/auth/login', [
            'email' => 'invalid@example.com',
            'password' => 'wrongpassword',
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['email']);
    }

    public function test_authenticated_user_can_get_profile()
    {
        $user = User::factory()->create(['active' => true]);
        Sanctum::actingAs($user);

        $response = $this->getJson('/api/user');

        $response->assertStatus(200)
            ->assertJsonPath('data.id', $user->id)
            ->assertJsonPath('data.name', $user->name)
            ->assertJsonPath('data.email', $user->email);
    }

    public function test_authenticated_user_can_logout()
    {
        $user = User::factory()->create(['active' => true]);
        Sanctum::actingAs($user);

        $response = $this->postJson('/api/auth/logout');

        $response->assertStatus(200)
            ->assertJson(['message' => 'Logout realizado com sucesso.']);
    }

    public function test_authenticated_user_can_refresh_token()
    {
        $user = User::factory()->create(['active' => true]);

        Sanctum::actingAs($user);
        // Create a token so currentAccessToken() is not null in the controller
        $user->createToken('API Client');

        $response = $this->postJson('/api/auth/refresh');

        $response->assertStatus(200)
            ->assertJsonStructure(['token', 'token_type'])
            ->assertJsonPath('token_type', 'Bearer');
    }

    public function test_refresh_creates_a_new_token()
    {
        $user = User::factory()->create(['active' => true]);

        Sanctum::actingAs($user);

        $response = $this->postJson('/api/auth/refresh');

        $response->assertStatus(200);

        // A new token was issued for the user
        $newToken = $response->json('token');
        $this->assertNotEmpty($newToken);

        // A token was issued for the user in the database
        $this->assertGreaterThan(0, $user->tokens()->count());
    }

    public function test_unauthenticated_user_cannot_access_protected_routes()
    {
        $this->getJson('/api/user')->assertStatus(401);
        $this->postJson('/api/auth/logout')->assertStatus(401);
        $this->postJson('/api/auth/refresh')->assertStatus(401);
    }

    public function test_login_fails_for_inactive_user()
    {
        $user = User::factory()->create([
            'email' => 'inactive@example.com',
            'password' => bcrypt('password'),
            'active' => false,
        ]);

        $response = $this->postJson('/api/auth/login', [
            'email' => 'inactive@example.com',
            'password' => 'password',
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['email']);
    }
}
