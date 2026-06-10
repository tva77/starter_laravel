<?php

namespace Database\Seeders;

use App\Models\Cidade;
use App\Models\Uf;
use Illuminate\Database\Seeder;

class CidadeSeeder extends Seeder
{
    public function run(): void
    {
        $cidadesPorUf = [
            'SP' => [
                ['nome' => 'São Paulo', 'ibge_code' => '3550308'],
                ['nome' => 'Campinas', 'ibge_code' => '3509502'],
                ['nome' => 'Guarulhos', 'ibge_code' => '3510808'],
                ['nome' => 'São Bernardo do Campo', 'ibge_code' => '3548708'],
                ['nome' => 'Santo André', 'ibge_code' => '3547809'],
            ],
            'RJ' => [
                ['nome' => 'Rio de Janeiro', 'ibge_code' => '3304557'],
                ['nome' => 'Niterói', 'ibge_code' => '3303302'],
                ['nome' => 'Duque de Caxias', 'ibge_code' => '3301702'],
                ['nome' => 'Nova Iguaçu', 'ibge_code' => '3303500'],
                ['nome' => 'Petrópolis', 'ibge_code' => '3303906'],
            ],
            'MG' => [
                ['nome' => 'Belo Horizonte', 'ibge_code' => '3106200'],
                ['nome' => 'Uberlândia', 'ibge_code' => '3170206'],
                ['nome' => 'Contagem', 'ibge_code' => '3118601'],
                ['nome' => 'Juiz de Fora', 'ibge_code' => '3136702'],
                ['nome' => 'Betim', 'ibge_code' => '3106705'],
            ],
            'BA' => [
                ['nome' => 'Salvador', 'ibge_code' => '2927408'],
                ['nome' => 'Feira de Santana', 'ibge_code' => '2910800'],
                ['nome' => 'Vitória da Conquista', 'ibge_code' => '2933307'],
                ['nome' => 'Camaçari', 'ibge_code' => '2905701'],
                ['nome' => 'Itabuna', 'ibge_code' => '2914802'],
            ],
            'RS' => [
                ['nome' => 'Porto Alegre', 'ibge_code' => '4314902'],
                ['nome' => 'Caxias do Sul', 'ibge_code' => '4305108'],
                ['nome' => 'Gravataí', 'ibge_code' => '4309209'],
                ['nome' => 'Canoas', 'ibge_code' => '4304606'],
                ['nome' => 'Bagé', 'ibge_code' => '4301602'],
            ],
        ];

        foreach ($cidadesPorUf as $sigla => $cidades) {
            $uf = Uf::where('sigla', $sigla)->first();

            if (! $uf) {
                continue;
            }

            foreach ($cidades as $cidade) {
                Cidade::create([
                    'nome' => $cidade['nome'],
                    'uf_id' => $uf->id,
                    'ibge_code' => $cidade['ibge_code'],
                ]);
            }
        }
    }
}
