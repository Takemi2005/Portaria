<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AutorizacaoSaida extends Model
{
    protected $table = 'autorizacoes_saida';

    protected $fillable = [
        'aluno_id',
        'solicitado_por',
        'aprovado_professor',
        'validado_portaria',
        'motivo',
        'status',
        'data_solicitacao',
        'data_saida',
    ];

    protected $casts = [
        'aprovado_professor' => 'boolean',
        'validado_portaria' => 'boolean',
        'data_solicitacao' => 'datetime',
        'data_saida' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function aluno(): BelongsTo
    {
        return $this->belongsTo(Aluno::class);
    }

    public function solicitante(): BelongsTo
    {
        return $this->belongsTo(User::class, 'solicitado_por');
    }

    public function scopePendentesProfessor($query)
    {
        return $query->where('status', 'pendente')
                     ->where('aprovado_professor', false);
    }

    public function scopeAguardandoPortaria($query)
    {
        return $query->where('status', 'aprovado')
                     ->where('aprovado_professor', true)
                     ->where('validado_portaria', false);
    }

    public function scopeFinalizadas($query)
    {
        return $query->where('status', 'finalizado')
                     ->where('validado_portaria', true);
    }

    public function estaAprovada(): bool
    {
        return $this->aprovado_professor && $this->status === 'aprovado';
    }

    public function estaValidada(): bool
    {
        return $this->validado_portaria && $this->status === 'finalizado';
    }
}