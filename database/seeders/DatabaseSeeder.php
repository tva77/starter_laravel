<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            PermissionSeeder::class,
            UfSeeder::class,
            CidadeSeeder::class,
            UserSeeder::class,
        ]);
    }
}
