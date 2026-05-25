<?php

namespace App\Mail;

use App\Models\Aluno;
use App\Models\RegistroPortaria;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class SaidaValidadaMail extends Mailable
{
    use Queueable, SerializesModels;

    public Aluno $aluno;
    public User $responsavel;
    public string $tipo;
    public RegistroPortaria $registro;

    public function __construct(Aluno $aluno, User $responsavel, string $tipo, RegistroPortaria $registro)
    {
        $this->aluno = $aluno;
        $this->responsavel = $responsavel;
        $this->tipo = $tipo;
        $this->registro = $registro;
    }

    public function build(): self
    {
        $emoji = $this->tipo === 'saida' ? '🚨' : '✅';
        $acao = $this->tipo === 'saida' ? 'SAIU DA ESCOLA' : 'ENTROU NA ESCOLA';
        $dataHora = optional($this->registro->data_hora)->format('d/m/Y à\s H:i:s') ?? now()->format('d/m/Y à\s H:i:s');

        return $this
            ->subject("[{$acao}] {$this->aluno->nome} - Portaria Escolar")
            ->view('emails.saida-validada')
            ->with([
                'aluno' => $this->aluno,
                'responsavel' => $this->responsavel,
                'tipo' => $this->tipo,
                'registro' => $this->registro,
                'emoji' => $emoji,
                'acao' => $acao,
                'dataHora' => $dataHora,
            ]);
    }
}

