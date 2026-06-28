<?php

namespace App\Models;

use App\Traits\ChangeLogTrait;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Multitenancy\Models\Tenant;

class Unit extends Tenant
{
    use HasFactory, ChangeLogTrait;

    protected $table = 'system_units';

    protected $fillable = [
        'name',
        'connection_name',
        'uuid',
        'active',
    ];

    protected $casts = [
        'active' => 'boolean',
    ];

    protected static function booted(): void
    {
        static::creating(function ($unit) {
            if (empty($unit->uuid)) {
                $unit->uuid = \Illuminate\Support\Str::uuid();
            }
        });
    }

    public function users()
    {
        return $this->belongsToMany(User::class, 'system_user_unit', 'system_unit_id', 'user_id');
    }

    public function logs()
    {
        return $this->hasMany(SystemLog::class, 'system_unit_id');
    }
}
