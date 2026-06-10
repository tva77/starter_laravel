<?php

namespace Database\Factories;

use App\Models\Cidade;
use App\Models\Uf;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Cidade>
 */
class CidadeFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nome' => fake()->city(),
            'uf_id' => Uf::inRandomOrder()->first() ?? Uf::factory(),
            'ibge_code' => fake()->unique()->numerify('######'),
        ];
    }
}
