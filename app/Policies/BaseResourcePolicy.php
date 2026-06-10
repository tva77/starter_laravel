<?php

namespace App\Policies;

use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class BaseResourcePolicy
{
    use HandlesAuthorization;

    protected string $resourceName;

    public function __construct(string $resourceName)
    {
        $this->resourceName = $resourceName;
    }

    public function viewAny(User $user): bool
    {
        return $user->hasPermissionTo("access:{$this->resourceName}");
    }

    public function view(User $user, $model): bool
    {
        return $user->hasPermissionTo("access:{$this->resourceName}");
    }

    public function create(User $user): bool
    {
        return $user->hasPermissionTo("create:{$this->resourceName}");
    }

    public function update(User $user, $model): bool
    {
        return $user->hasPermissionTo("edit:{$this->resourceName}");
    }

    public function delete(User $user, $model): bool
    {
        return $user->hasPermissionTo("delete:{$this->resourceName}");
    }

    public function restore(User $user, $model): bool
    {
        return $user->hasPermissionTo("edit:{$this->resourceName}");
    }

    public function forceDelete(User $user, $model): bool
    {
        return $user->hasPermissionTo("delete:{$this->resourceName}");
    }
}
