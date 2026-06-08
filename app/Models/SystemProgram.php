<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SystemProgram extends Model
{
    use HasFactory;

    protected $table = 'system_programs';

    protected $fillable = [
        'name',
        'controller',
        'actions',
        'icon',
        'order',
    ];

    protected $casts = [
        'actions' => 'array',
    ];

    public function usersWithFrontpage(): HasMany
    {
        return $this->hasMany(User::class, 'frontpage_id');
    }
}
