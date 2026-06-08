<?php

namespace Tests\Feature\Api;

use App\Models\Uf;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UfControllerTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(\Database\Seeders\UfSeeder::class);
    }

    public function test_can_list_ufs()
    {
        $user = User::factory()->create(['active' => true]);
        $token = $user->createToken('test')->plainTextToken;

        $response = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->getJson('/api/ufs');

        $response->assertStatus(200)
            ->assertJsonCount(27, 'data');
    }

    public function test_can_search_ufs()
    {
        $user = User::factory()->create(['active' => true]);
        $token = $user->createToken('test')->plainTextToken;

        $response = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->getJson('/api/ufs?search=São');

        $response->assertStatus(200)
            ->assertJsonPath('data.0.sigla', 'SP');
    }

    public function test_can_show_single_uf()
    {
        $user = User::factory()->create(['active' => true]);
        $token = $user->createToken('test')->plainTextToken;
        
        $uf = Uf::where('sigla', 'SP')->first();

        $response = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->getJson("/api/ufs/{$uf->id}");

        $response->assertStatus(200)
            ->assertJson([
                'id' => $uf->id,
                'sigla' => 'SP',
                'nome' => 'São Paulo',
            ]);
    }

    public function test_unauthenticated_user_cannot_access_ufs()
    {
        $response = $this->getJson('/api/ufs');
        $response->assertStatus(401);
    }
}
