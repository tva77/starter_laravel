<?php

namespace App\Models;

use Filament\Models\Contracts\FilamentUser;
use Filament\Models\Contracts\HasTenants;
use Filament\Panel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Traits\ChangeLogTrait;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Collection;
use Laravel\Fortify\TwoFactorAuthenticatable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable implements FilamentUser, HasTenants
{
    use HasApiTokens;
    use HasFactory;
    use ChangeLogTrait;
    use HasRoles;
    use Notifiable;
    use TwoFactorAuthenticatable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'current_unit_id',
        'frontpage_id',
        'active',
        'accepted_term_policy',
        'two_factor_enabled',
        'two_factor_type',
        'two_factor_secret',
    ];

    protected $hidden = [
        'password',
        'remember_token',
        'two_factor_secret',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'active' => 'boolean',
        'accepted_term_policy' => 'boolean',
        'two_factor_enabled' => 'boolean',
    ];

    public function canAccessPanel(Panel $panel): bool
    {
        return $this->active && $this->hasVerifiedEmail();
    }

    public function getTenants(Panel $panel): Collection
    {
        return $this->units;
    }

    public function canAccessTenant(
        Model $tenant
    ): bool {
        return $this->units->contains($tenant);
    }

    public function currentTenant(): ?Unit
    {
        return $this->currentUnit;
    }

    public function units(): BelongsToMany
    {
        return $this->belongsToMany(Unit::class, 'system_user_unit', 'user_id', 'system_unit_id');
    }

    public function currentUnit(): BelongsTo
    {
        return $this->belongsTo(Unit::class, 'current_unit_id');
    }

    public function logs(): HasMany
    {
        return $this->hasMany(SystemLog::class);
    }

    public function scopeActive($query)
    {
        return $query->where('active', true);
    }

    public function canAccessProgram(string $controller): bool
    {
        return $this->hasPermissionTo("access:{$controller}") ||
               $this->roles->flatMap->permissions->contains('name', "access:{$controller}");
    }
}
