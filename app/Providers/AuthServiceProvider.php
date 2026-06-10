<?php

namespace App\Providers;

use App\Models\Cidade;
use App\Models\SystemLog;
use App\Models\Uf;
use App\Models\Unit;
use App\Models\User;
use App\Policies\CidadePolicy;
use App\Policies\PermissionPolicy;
use App\Policies\RolePolicy;
use App\Policies\SystemLogPolicy;
use App\Policies\UfPolicy;
use App\Policies\UnitPolicy;
use App\Policies\UserPolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The model to policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        User::class => UserPolicy::class,
        Unit::class => UnitPolicy::class,
        Uf::class => UfPolicy::class,
        Cidade::class => CidadePolicy::class,
        SystemLog::class => SystemLogPolicy::class,
        Role::class => RolePolicy::class,
        Permission::class => PermissionPolicy::class,
    ];

    /**
     * Register any authentication / authorization services.
     */
    public function boot(): void
    {
        $this->registerPolicies();

        // Implicitly grant "Super Admin" role all permissions
        // This works in the app by using gate()->before
        // but for Filament resources, we need explicit permissions
    }
}
