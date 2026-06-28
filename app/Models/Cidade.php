<?php

namespace App\Models;

use App\Traits\ChangeLogTrait;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Cidade extends Model
{
    use HasFactory, ChangeLogTrait;

    protected $table = 'cidades';

    protected $fillable = [
        'nome',
        'uf_id',
        'ibge_code',
    ];

    public function uf(): BelongsTo
    {
        return $this->belongsTo(Uf::class);
    }

    public function getDisplayNameAttribute(): string
    {
        return "{$this->nome} - {$this->uf->sigla}";
    }
}
