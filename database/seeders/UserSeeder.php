<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $driver = DB::getDriverName();

        // Desativa foreign keys para SQLite
        if ($driver === 'sqlite') {
            DB::statement('PRAGMA foreign_keys = OFF');
        }

        // Cria unidade
        $uuid = Str::uuid()->toString();
        DB::insert('INSERT INTO system_units (name, uuid, active, created_at, updated_at) VALUES (?, ?, ?, ?, ?)', [
            'Matriz',
            $uuid,
            true,
            now(),
            now(),
        ]);

        // Pega o ID da unidade criada pelo UUID
        $unitId = DB::table('system_units')->where('uuid', $uuid)->value('id');

        // Cria admin
        $adminPassword = Hash::make('admin123');
        DB::insert('INSERT INTO users (name, email, password, active, email_verified_at, accepted_term_policy, current_unit_id, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)', [
            'Administrador',
            'admin@starter.local',
            $adminPassword,
            true,
            now(),
            true,
            $unitId,
            now(),
            now(),
        ]);
        $adminId = DB::table('users')->where('email', 'admin@starter.local')->value('id');

        // Associa unidade ao admin
        DB::insert('INSERT INTO system_user_unit (user_id, system_unit_id) VALUES (?, ?)', [
            $adminId,
            $unitId,
        ]);

        // Atribui role ao admin
        $adminRoleId = DB::table('roles')->where('name', 'Administrador')->value('id');
        DB::insert('INSERT INTO model_has_roles (role_id, model_type, model_id) VALUES (?, ?, ?)', [
            $adminRoleId,
            'App\\Models\\User',
            $adminId,
        ]);

        // Cria usuário teste
        $userPassword = Hash::make('user');
        DB::insert('INSERT INTO users (name, email, password, active, email_verified_at, accepted_term_policy, current_unit_id, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)', [
            'Usuário Teste',
            'user@starter.local',
            $userPassword,
            true,
            now(),
            true,
            $unitId,
            now(),
            now(),
        ]);
        $userId = DB::table('users')->where('email', 'user@starter.local')->value('id');

        // Associa unidade ao usuário
        DB::insert('INSERT INTO system_user_unit (user_id, system_unit_id) VALUES (?, ?)', [
            $userId,
            $unitId,
        ]);

        // Atribui role ao usuário
        $userRoleId = DB::table('roles')->where('name', 'Usuário')->value('id');
        DB::insert('INSERT INTO model_has_roles (role_id, model_type, model_id) VALUES (?, ?, ?)', [
            $userRoleId,
            'App\\Models\\User',
            $userId,
        ]);

        // Reativa foreign keys para SQLite
        if ($driver === 'sqlite') {
            DB::statement('PRAGMA foreign_keys = ON');
        }
    }
}
