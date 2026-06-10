<?php

namespace Tests\Feature\Api;

use App\Models\Uf;
use App\Models\User;
use Database\Seeders\UfSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class UfControllerTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->artisan('migrate:fresh', ['--seed' => true]);
    }

    public function test_can_list_ufs()
    {
        $user = User::factory()->create(['active' => true]);
        Sanctum::actingAs($user);

        $response = $this->getJson('/api/ufs?per_page=100');

        $response->assertStatus(200)
            ->assertJsonCount(27, 'data');
    }

    public function test_can_search_ufs()
    {
        $user = User::factory()->create(['active' => true]);
        Sanctum::actingAs($user);

        $response = $this->getJson('/api/ufs?search=São');

        $response->assertStatus(200)
            ->assertJsonPath('data.0.sigla', 'SP');
    }

    public function test_can_show_single_uf()
    {
        $user = User::factory()->create(['active' => true]);
        Sanctum::actingAs($user);

        $uf = Uf::where('sigla', 'SP')->first();

        $response = $this->getJson("/api/ufs/{$uf->id}");

        $response->assertStatus(200)
            ->assertJsonPath('data.id', $uf->id)
            ->assertJsonPath('data.sigla', 'SP')
            ->assertJsonPath('data.nome', 'São Paulo');
    }

    public function test_unauthenticated_user_cannot_access_ufs()
    {
        $response = $this->getJson('/api/ufs');
        $response->assertStatus(401);
    }
}
