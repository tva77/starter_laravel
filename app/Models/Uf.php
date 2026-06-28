<?php

namespace App\Models;

use App\Traits\ChangeLogTrait;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Uf extends Model
{
    use HasFactory, ChangeLogTrait;

    protected $table = 'ufs';

    protected $fillable = [
        'sigla',
        'nome',
    ];

    public function cidades(): HasMany
    {
        return $this->hasMany(Cidade::class);
    }

    public function getDisplayNameAttribute(): string
    {
        return "{$this->sigla} - {$this->nome}";
    }
}
