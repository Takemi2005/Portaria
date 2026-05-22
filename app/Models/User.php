<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'telefone',
        'tipo',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    // Relacionamentos
    public function alunos(): HasMany
    {
        return $this->hasMany(Aluno::class, 'responsavel_id');
    }

    public function autorizacoesSolicitadas(): HasMany
    {
        return $this->hasMany(AutorizacaoSaida::class, 'solicitado_por');
    }

    public function registrosValidados(): HasMany
    {
        return $this->hasMany(RegistroPortaria::class, 'validado_por');
    }

    public function notificacoesRecebidas(): HasMany
    {
        return $this->hasMany(Notificacao::class, 'destinatario_id');
    }

    // Verificações de tipo
    public function isResponsavel(): bool
    {
        return $this->tipo === 'responsavel';
    }

    public function isProfessor(): bool
    {
        return $this->tipo === 'professor';
    }

    public function isPortaria(): bool
    {
        return $this->tipo === 'portaria';
    }

    public function isAdmin(): bool
    {
        return $this->tipo === 'admin';
    }
}