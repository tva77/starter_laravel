<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class PermissionSeeder extends Seeder
{
    public function run(): void
    {
        // Desativa o cache durante o seeding
        config()->set('permission.cache.expiration_time', null);
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        $permissions = [
            'access:UserResource',
            'create:UserResource',
            'edit:UserResource',
            'delete:UserResource',

            'access:UnitResource',
            'create:UnitResource',
            'edit:UnitResource',
            'delete:UnitResource',

            'access:RoleResource',
            'create:RoleResource',
            'edit:RoleResource',
            'delete:RoleResource',

            'access:PermissionResource',
            'create:PermissionResource',
            'edit:PermissionResource',
            'delete:PermissionResource',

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

            'access:SystemRequestLogResource',
            'delete:SystemRequestLogResource',

            'access:SystemSqlLogResource',
            'delete:SystemSqlLogResource',
        ];

        // Cria permissões usando DB direto para evitar cache
        foreach ($permissions as $permission) {
            DB::table('permissions')->insertOrIgnore([
                'name' => $permission,
                'guard_name' => 'web',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        // Recarrega permissões do banco
        $permissionIds = DB::table('permissions')->where('guard_name', 'web')->pluck('id', 'name');

        // Cria roles usando DB direto
        $roles = [
            'Administrador',
            'Usuário',
            'Visualizador',
        ];

        foreach ($roles as $role) {
            DB::table('roles')->insertOrIgnore([
                'name' => $role,
                'guard_name' => 'web',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        // Recarrega roles do banco
        $roleIds = DB::table('roles')->where('guard_name', 'web')->pluck('id', 'name');

        // Associa permissões à role Administrador
        $adminRoleId = $roleIds['Administrador'];
        foreach ($permissionIds as $permissionId) {
            DB::table('role_has_permissions')->insertOrIgnore([
                'role_id' => $adminRoleId,
                'permission_id' => $permissionId,
            ]);
        }

        // Associa permissões à role Usuário
        $userRoleId = $roleIds['Usuário'];
        $userPermissions = ['access:UfResource', 'access:CidadeResource'];
        foreach ($userPermissions as $permName) {
            if (isset($permissionIds[$permName])) {
                DB::table('role_has_permissions')->insertOrIgnore([
                    'role_id' => $userRoleId,
                    'permission_id' => $permissionIds[$permName],
                ]);
            }
        }

        // Associa permissões à role Visualizador
        $viewerRoleId = $roleIds['Visualizador'];
        $viewerPermissions = [
            'access:UserResource',
            'access:UnitResource',
            'access:UfResource',
            'access:CidadeResource',
        ];
        foreach ($viewerPermissions as $permName) {
            if (isset($permissionIds[$permName])) {
                DB::table('role_has_permissions')->insertOrIgnore([
                    'role_id' => $viewerRoleId,
                    'permission_id' => $permissionIds[$permName],
                ]);
            }
        }

        app()[PermissionRegistrar::class]->forgetCachedPermissions();
    }
}
