<?php

namespace App\Http\Controllers;

use App\Models\Aluno;
use App\Models\AutorizacaoSaida;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class AutorizacaoSaidaController extends Controller
{
    public function index()
    {
        $pendentes = AutorizacaoSaida::with(['aluno', 'solicitante'])
            ->pendentesProfessor()
            ->latest()
            ->get();

        $aguardandoPortaria = AutorizacaoSaida::with(['aluno', 'solicitante'])
            ->aguardandoPortaria()
            ->latest()
            ->get();

        $finalizadas = AutorizacaoSaida::with(['aluno', 'solicitante'])
            ->finalizadas()
            ->latest()
            ->take(20)
            ->get();

        return view('autorizacoes.index', compact('pendentes', 'aguardandoPortaria', 'finalizadas'));
    }

    public function solicitar(Request $request)
    {
        $validated = $request->validate([
            'aluno_id' => 'required|exists:alunos,id',
            'motivo' => 'required|string|max:500',
        ]);

        $aluno = Aluno::findOrFail($validated['aluno_id']);

        $existePendente = AutorizacaoSaida::where('aluno_id', $aluno->id)
            ->whereIn('status', ['pendente', 'aprovado'])
            ->where('validado_portaria', false)
            ->exists();

        if ($existePendente) {
            return back()->with('error', 'Já existe uma autorização pendente para este aluno.');
        }

        $autorizacao = AutorizacaoSaida::create([
            'aluno_id' => $validated['aluno_id'],
            'solicitado_por' => auth()->id(),
            'motivo' => $validated['motivo'],
            'status' => 'pendente',
            'aprovado_professor' => false,
            'validado_portaria' => false,
            'data_solicitacao' => now(),
        ]);

        Log::info('[SIMULAÇÃO WHATSAPP] Notificação enviada ao professor', [
            'para' => 'Professor da turma ' . $aluno->turma,
            'aluno' => $aluno->nome,
            'matricula' => $aluno->matricula,
            'motivo' => $validated['motivo'],
            'solicitado_por' => auth()->user()->name,
            'data' => now()->format('d/m/Y H:i:s'),
            'acao' => 'Aguardando aprovação do professor',
        ]);

        return redirect()->route('autorizacoes.index')
            ->with('success', 'Solicitação enviada! Aguardando aprovação do professor.');
    }

    public function aprovar($id)
    {
        $autorizacao = AutorizacaoSaida::with('aluno.responsavel')->findOrFail($id);

        $autorizacao->update([
            'aprovado_professor' => true,
            'status' => 'aprovado',
        ]);

        $aluno = $autorizacao->aluno;
        $responsavel = $aluno->responsavel;

        Log::info('[SIMULAÇÃO WHATSAPP] Notificação enviada ao responsável', [
            'para' => $responsavel->name . ' (' . ($responsavel->telefone ?? 'telefone não cadastrado') . ')',
            'aluno' => $aluno->nome,
            'matricula' => $aluno->matricula,
            'motivo' => $autorizacao->motivo,
            'aprovado_por' => auth()->user()->name,
            'data' => now()->format('d/m/Y H:i:s'),
            'mensagem' => 'A saída do aluno ' . $aluno->nome . ' foi APROVADA pelo professor. Aguardando validação na portaria.',
        ]);

        Log::info('[SIMULAÇÃO WHATSAPP] Notificação enviada ao aluno', [
            'para' => $aluno->nome,
            'mensagem' => 'Sua solicitação de saída foi aprovada pelo professor. Dirija-se à portaria.',
            'data' => now()->format('d/m/Y H:i:s'),
        ]);

        return redirect()->route('autorizacoes.index')
            ->with('success', 'Saída aprovada! Responsável e aluno notificados.');
    }

    public function rejeitar($id, Request $request)
    {
        $autorizacao = AutorizacaoSaida::with('aluno.responsavel')->findOrFail($id);

        $autorizacao->update([
            'status' => 'rejeitado',
        ]);

        $aluno = $autorizacao->aluno;
        $responsavel = $aluno->responsavel;

        Log::info('[SIMULAÇÃO WHATSAPP] Notificação de REJEIÇÃO enviada', [
            'para_responsavel' => $responsavel->name,
            'aluno' => $aluno->nome,
            'motivo_rejeicao' => $request->input('motivo_rejeicao', 'Não informado'),
            'rejeitado_por' => auth()->user()->name,
            'data' => now()->format('d/m/Y H:i:s'),
        ]);

        return redirect()->route('autorizacoes.index')
            ->with('error', 'Saída rejeitada. Responsável notificado.');
    }
}