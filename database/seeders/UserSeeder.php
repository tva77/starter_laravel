<?php

namespace Database\Seeders;

use App\Models\Unit;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $unit = Unit::create([
            'name' => 'Matriz',
            'active' => true,
        ]);

        $admin = User::create([
            'name' => 'Administrador',
            'email' => 'admin@starter.local',
            'password' => Hash::make('admin'),
            'active' => true,
            'email_verified_at' => now(),
            'accepted_term_policy' => true,
            'current_unit_id' => $unit->id,
        ]);

        $admin->units()->attach($unit->id);
        $admin->assignRole('Administrador');

        $user = User::create([
            'name' => 'Usuário Teste',
            'email' => 'user@starter.local',
            'password' => Hash::make('user'),
            'active' => true,
            'email_verified_at' => now(),
            'accepted_term_policy' => true,
            'current_unit_id' => $unit->id,
        ]);

        $user->units()->attach($unit->id);
        $user->assignRole('Usuário');
    }
}
