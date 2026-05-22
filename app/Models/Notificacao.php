<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Notificacao extends Model
{
    protected $table = 'notificacoes';

    protected $fillable = [
        'aluno_id',
        'destinatario_id',
        'tipo',
        'canal',
        'assunto',
        'conteudo',
        'status',
        'erro',
        'enviado_em',
    ];

    protected $casts = [
        'enviado_em' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function aluno(): BelongsTo
    {
        return $this->belongsTo(Aluno::class);
    }

    public function destinatario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'destinatario_id');
    }

    public function scopeEnviadas($query)
    {
        return $query->where('status', 'enviado');
    }

    public function scopeFalhas($query)
    {
        return $query->where('status', 'falha');
    }

    public function scopePorCanal($query, string $canal)
    {
        return $query->where('canal', $canal);
    }

    public function scopeHoje($query)
    {
        return $query->whereDate('created_at', today());
    }
}