<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Aluno extends Model
{
    protected $fillable = [
        'nome',
        'matricula',
        'turma',
        'foto',
        'responsavel_id',
        'status',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function responsavel(): BelongsTo
    {
        return $this->belongsTo(User::class, 'responsavel_id');
    }

    public function autorizacoes(): HasMany
    {
        return $this->hasMany(AutorizacaoSaida::class);
    }

    public function registrosPortaria(): HasMany
    {
        return $this->hasMany(RegistroPortaria::class);
    }

    public function ultimaAutorizacaoAtiva(): ?AutorizacaoSaida
    {
        return $this->autorizacoes()
            ->where('status', 'aprovado')
            ->where('validado_portaria', false)
            ->latest()
            ->first();
    }

    public function podeSair(): bool
    {
        $autorizacao = $this->ultimaAutorizacaoAtiva();
        return $autorizacao !== null && $autorizacao->aprovado_professor;
    }

    public function gerarQrCode(): string
    {
        $dados = json_encode([
            'aluno_id' => $this->id,
            'matricula' => $this->matricula,
            'timestamp' => now()->timestamp,
        ]);
        return base64_encode($dados);
    }
}