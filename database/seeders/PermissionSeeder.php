<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class PermissionSeeder extends Seeder
{
    public function run(): void
    {
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        $permissions = [
            'access:UserResource',
            'create:UserResource',
            'edit:UserResource',
            'delete:UserResource',
            
            'access:UnitResource',
            'create:UnitResource',
            'edit:UnitResource',
            'delete:UnitResource',
            
            'access:SystemProgramResource',
            'create:SystemProgramResource',
            'edit:SystemProgramResource',
            'delete:SystemProgramResource',
            
            'access:UfResource',
            'create:UfResource',
            'edit:UfResource',
            'delete:UfResource',
            
            'access:CidadeResource',
            'create:CidadeResource',
            'edit:CidadeResource',
            'delete:CidadeResource',
            
            'access:SystemLogResource',
            'view:SystemLogResource',
        ];

        foreach ($permissions as $permission) {
            Permission::create(['name' => $permission]);
        }

        $adminRole = Role::create(['name' => 'Administrador']);
        $userRole = Role::create(['name' => 'Usuário']);
        $viewerRole = Role::create(['name' => 'Visualizador']);

        $adminRole->givePermissionTo(Permission::all());
        
        $userRole->givePermissionTo([
            'access:UfResource',
            'access:CidadeResource',
        ]);

        $viewerRole->givePermissionTo([
            'access:UserResource',
            'access:UnitResource',
            'access:UfResource',
            'access:CidadeResource',
        ]);
    }
}
