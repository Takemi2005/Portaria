<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RegistroPortaria extends Model
{
    protected $table = 'registros_portaria';

    protected $fillable = [
        'aluno_id',
        'autorizacao_id',
        'tipo',
        'validado_por',
        'observacao',
        'data_hora',
    ];

    protected $casts = [
        'data_hora' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function aluno(): BelongsTo
    {
        return $this->belongsTo(Aluno::class);
    }

    public function autorizacao(): BelongsTo
    {
        return $this->belongsTo(AutorizacaoSaida::class, 'autorizacao_id');
    }

    public function validador(): BelongsTo
    {
        return $this->belongsTo(User::class, 'validado_por');
    }

    public function scopeEntradas($query)
    {
        return $query->where('tipo', 'entrada');
    }

    public function scopeSaidas($query)
    {
        return $query->where('tipo', 'saida');
    }

    public function scopeHoje($query)
    {
        return $query->whereDate('data_hora', today());
    }
}