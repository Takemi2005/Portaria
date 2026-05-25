<?php

namespace App\Http\Controllers;

use App\Models\Aluno;
use App\Models\AutorizacaoSaida;
use App\Models\Notificacao;
use App\Models\RegistroPortaria;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use App\Mail\SaidaValidadaMail;

class PortariaController extends Controller
{
    public function index()
    {
        $autorizacoesHoje = AutorizacaoSaida::with(['aluno', 'solicitante'])
            ->whereDate('created_at', today())
            ->latest()
            ->get();

        $registrosHoje = RegistroPortaria::with(['aluno', 'validador'])
            ->hoje()
            ->latest()
            ->get();

        $alunosEmSala = Aluno::where('status', 'em_sala')->count();
        $alunosFora = Aluno::where('status', 'saiu')->count();

        return view('portaria.index', compact(
            'autorizacoesHoje',
            'registrosHoje',
            'alunosEmSala',
            'alunosFora'
        ));
    }

    public function validar(Request $request, $id = null)
    {
        $autorizacao = null;
        $aluno = null;

        if ($id) {
            $autorizacao = AutorizacaoSaida::with('aluno.responsavel')
                ->find($id);
            if ($autorizacao) {
                $aluno = $autorizacao->aluno;
            }
        }

        if ($request->has('busca') && !$autorizacao) {
            $busca = $request->input('busca');
            $aluno = Aluno::where('matricula', $busca)
                ->orWhere('nome', 'like', "%{$busca}%")
                ->first();

            if ($aluno) {
                $autorizacao = $aluno->ultimaAutorizacaoAtiva();
            }
        }

        return view('portaria.validar', compact('autorizacao', 'aluno'));
    }

    public function confirmarValidacao(Request $request, $id)
    {
        $request->validate([
            'tipo' => 'required|in:entrada,saida',
            'observacao' => 'nullable|string|max:500',
        ]);

        $autorizacao = AutorizacaoSaida::with('aluno.responsavel')->findOrFail($id);
        $aluno = $autorizacao->aluno;
        $responsavel = $aluno->responsavel;
        $tipo = $request->input('tipo');

        if ($tipo === 'saida' && !$autorizacao->estaAprovada()) {
            return back()->with('error', 'Esta saída não foi aprovada pelo professor.');
        }

        if ($tipo === 'saida' && $aluno->status === 'saiu') {
            return back()->with('error', 'O aluno já está fora da escola.');
        }

        if ($tipo === 'entrada' && $aluno->status === 'em_sala') {
            return back()->with('error', 'O aluno já está na escola.');
        }

        if ($tipo === 'saida') {
            $autorizacao->update([
                'validado_portaria' => true,
                'status' => 'finalizado',
                'data_saida' => now(),
            ]);
        }

        // Para ENTRADA, também exigir autorização prévia: mantenha o vínculo
        $aluno->update(['status' => $tipo === 'saida' ? 'saiu' : 'em_sala']);

        $registro = RegistroPortaria::create([
            'aluno_id' => $aluno->id,
            'autorizacao_id' => $autorizacao?->id,
            'tipo' => $tipo,
            'validado_por' => auth()->id(),
            'observacao' => $request->input('observacao'),
            'data_hora' => now(),
        ]);


        $this->dispararNotificacoes($aluno, $responsavel, $tipo, $autorizacao, $registro);

        $mensagem = $tipo === 'saida'
            ? 'Saída validada com sucesso! Notificações enviadas ao responsável.'
            : 'Entrada registrada com sucesso! Notificações enviadas ao responsável.';

        return redirect()->route('portaria.index')
            ->with('success', $mensagem);
    }

    private function dispararNotificacoes(
        Aluno $aluno,
        User $responsavel,
        string $tipo,
        AutorizacaoSaida $autorizacao,
        RegistroPortaria $registro
    ): void {
        $dataHora = now()->format('d/m/Y \à\s H:i:s');
        $acao = $tipo === 'saida' ? 'SAÍDA' : 'ENTRADA';

        try {
            Mail::to($responsavel->email)->send(
                new SaidaValidadaMail($aluno, $responsavel, $tipo, $registro)
            );

            Notificacao::create([
                'aluno_id' => $aluno->id,
                'destinatario_id' => $responsavel->id,
                'tipo' => 'email',
                'canal' => 'email',
                'assunto' => "[{$acao}] {$aluno->nome} - Portaria Escolar",
                'conteudo' => "E-mail enviado para {$responsavel->email} sobre {$acao} do aluno {$aluno->nome} em {$dataHora}",
                'status' => 'enviado',
                'enviado_em' => now(),
            ]);

            Log::info("[EMAIL ENVIADO - MAILPIT] {$acao} do aluno {$aluno->nome}", [
                'destinatario' => $responsavel->email,
                'aluno' => $aluno->nome,
                'matricula' => $aluno->matricula,
                'tipo' => $acao,
                'data_hora' => $dataHora,
                'validado_por' => auth()->user()->name,
            ]);
        } catch (\Exception $e) {
            Notificacao::create([
                'aluno_id' => $aluno->id,
                'destinatario_id' => $responsavel->id,
                'tipo' => 'email',
                'canal' => 'email',
                'assunto' => "[{$acao}] {$aluno->nome} - Portaria Escolar",
                'conteudo' => "Falha ao enviar e-mail: {$e->getMessage()}",
                'status' => 'falha',
                'erro' => $e->getMessage(),
            ]);

            Log::error("[EMAIL FALHA] {$acao} do aluno {$aluno->nome}", [
                'erro' => $e->getMessage(),
                'destinatario' => $responsavel->email,
            ]);
        }

        $mensagemWhatsApp = $this->gerarMensagemWhatsApp($aluno, $responsavel, $tipo, $dataHora, $registro);

        Log::info('[SIMULAÇÃO WHATSAPP] Mensagem de segurança disparada', [
            'para' => $responsavel->name . ' (' . ($responsavel->telefone ?? 'NÃO CADASTRADO') . ')',
            'aluno' => $aluno->nome,
            'matricula' => $aluno->matricula,
            'turma' => $aluno->turma,
            'tipo' => $acao,
            'data_hora' => $dataHora,
            'validado_por' => auth()->user()->name,
            'observacao' => $registro->observacao ?? 'Nenhuma',
            'mensagem' => $mensagemWhatsApp,
        ]);

        Notificacao::create([
            'aluno_id' => $aluno->id,
            'destinatario_id' => $responsavel->id,
            'tipo' => 'whatsapp',
            'canal' => 'whatsapp_simulado',
            'assunto' => "[{$acao}] {$aluno->nome} - Alerta de Segurança",
            'conteudo' => $mensagemWhatsApp,
            'status' => 'enviado',
            'enviado_em' => now(),
        ]);

        Log::channel('daily')->info("[PORTARIA] {$acao} validada", [
            'aluno_id' => $aluno->id,
            'aluno_nome' => $aluno->nome,
            'matricula' => $aluno->matricula,
            'responsavel' => $responsavel->name,
            'responsavel_email' => $responsavel->email,
            'tipo' => $acao,
            'data_hora' => $dataHora,
            'validado_por' => auth()->user()->name,
            'autorizacao_id' => $autorizacao->id,
            'registro_id' => $registro->id,
        ]);
    }

    private function gerarMensagemWhatsApp(
        Aluno $aluno,
        User $responsavel,
        string $tipo,
        string $dataHora,
        RegistroPortaria $registro
    ): string {
        $emoji = $tipo === 'saida' ? '🚨' : '✅';
        $acao = $tipo === 'saida' ? 'SAIU DA ESCOLA' : 'ENTROU NA ESCOLA';

        return <<<MSG
{$emoji} *ALERTA DE SEGURANÇA - PORTARIA ESCOLAR* {$emoji}

Olá, {$responsavel->name}!

O aluno *{$aluno->nome}* (Matrícula: {$aluno->matricula} | Turma: {$aluno->turma}) *{$acao}* em {$dataHora}.

📋 *Detalhes:*
• Validado por: {auth()->user()->name}
• Tipo: {$acao}
• Observação: {$registro->observacao}

Este é um alerta automático de segurança.
Em caso de dúvidas, entre em contato com a portaria.
MSG;
    }

    public function validarQrCode(Request $request)
    {
        $request->validate(['qr_data' => 'required|string']);

        try {
            $dados = json_decode(base64_decode($request->input('qr_data')), true);
            $aluno = Aluno::findOrFail($dados['aluno_id']);
            $autorizacao = $aluno->ultimaAutorizacaoAtiva();

            if (!$autorizacao) {
                return response()->json([
                    'success' => false,
                    'message' => 'Nenhuma autorização ativa encontrada para este aluno.',
                ], 400);
            }

            return response()->json([
                'success' => true,
                'aluno' => [
                    'id' => $aluno->id,
                    'nome' => $aluno->nome,
                    'matricula' => $aluno->matricula,
                    'turma' => $aluno->turma,
                    'foto' => $aluno->foto,
                ],
                'autorizacao' => [
                    'id' => $autorizacao->id,
                    'motivo' => $autorizacao->motivo,
                    'aprovado_professor' => $autorizacao->aprovado_professor,
                    'status' => $autorizacao->status,
                ],
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'QR Code inválido ou expirado.',
            ], 400);
        }
    }
}