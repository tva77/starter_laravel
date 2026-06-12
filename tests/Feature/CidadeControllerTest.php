<?php

namespace Tests\Feature;

use App\Models\Cidade;
use App\Models\Uf;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class CidadeControllerTest extends TestCase
{
    use RefreshDatabase;

    protected User $user;

    protected function setUp(): void
    {
        parent::setUp();

        $this->user = User::factory()->create();
        Sanctum::actingAs($this->user);

        $this->seed();
    }

    public function test_can_list_cidades(): void
    {
        $response = $this->getJson('/api/cidades');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    '*' => [
                        'id',
                        'nome',
                        'ibge_code',
                        'uf',
                        'display_name',
                        'created_at',
                        'updated_at',
                    ],
                ],
                'links',
                'meta',
            ]);
    }

    public function test_can_search_cidades_by_name(): void
    {
        $cidadeSaoPaulo = Cidade::where('nome', 'São Paulo')->first();

        $response = $this->getJson('/api/cidades?search=São Paulo');

        $response->assertStatus(200)
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.id', $cidadeSaoPaulo->id);
    }

    public function test_can_filter_cidades_by_uf(): void
    {
        $ufSP = Uf::where('sigla', 'SP')->first();

        $response = $this->getJson("/api/cidades?uf_id={$ufSP->id}");

        $response->assertStatus(200)
            ->assertJsonCount(5, 'data')
            ->assertJsonPath('data.0.uf.sigla', 'SP');
    }

    public function test_can_show_single_cidade(): void
    {
        $cidade = Cidade::first();

        $response = $this->getJson("/api/cidades/{$cidade->id}");

        $response->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    'id',
                    'nome',
                    'ibge_code',
                    'uf',
                    'display_name',
                    'created_at',
                    'updated_at',
                ],
            ])
            ->assertJsonPath('data.id', $cidade->id)
            ->assertJsonPath('data.nome', $cidade->nome);
    }

    public function test_show_cidade_includes_uf_data(): void
    {
        $cidade = Cidade::first();

        $response = $this->getJson("/api/cidades/{$cidade->id}");

        $response->assertStatus(200)
            ->assertJsonPath('data.uf.sigla', $cidade->uf->sigla)
            ->assertJsonPath('data.uf.nome', $cidade->uf->nome);
    }

    public function test_pagination_works(): void
    {
        $response = $this->getJson('/api/cidades?per_page=5');

        $response->assertStatus(200)
            ->assertJsonCount(5, 'data')
            ->assertJsonPath('meta.per_page', 5);
    }

    public function test_can_combine_search_and_uf_filter(): void
    {
        $ufSP = Uf::where('sigla', 'SP')->first();

        $response = $this->getJson("/api/cidades?search=São Paulo&uf_id={$ufSP->id}");

        $response->assertStatus(200)
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.nome', 'São Paulo');
    }

    public function test_show_nonexistent_cidade_returns_404(): void
    {
        // Regression: GET /api/cidades/{id} must return 404 for deleted/missing rows,
        // not a 500. Confirmed in production where id=1 (São Paulo) was deleted by a user.
        $response = $this->getJson('/api/cidades/99999');

        $response->assertStatus(404);
    }
}
