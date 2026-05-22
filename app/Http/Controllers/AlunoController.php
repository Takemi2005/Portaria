<?php

namespace App\Http\Controllers;

use App\Models\Aluno;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AlunoController extends Controller
{
    public function index()
    {
        $alunos = Aluno::with('responsavel')
            ->latest()
            ->paginate(10);

        return view('alunos.index', compact('alunos'));
    }

    public function create()
    {
        $responsaveis = User::where('tipo', 'responsavel')
            ->orWhere('tipo', 'admin')
            ->orderBy('name')
            ->get();

        return view('alunos.create', compact('responsaveis'));
    }

   public function store(Request $request)
{
    $validated = $request->validate([
        'nome' => 'required|string|max:255',
        'matricula' => 'required|string|max:50|unique:alunos',
        'turma' => 'required|string|max:50',
        'responsavel_id' => 'required|exists:users,id',
        'foto' => 'nullable|image|max:2048',
    ]);

    // Só processa foto se foi enviada e é válida
    if ($request->hasFile('foto') && $request->file('foto')->isValid()) {
        $validated['foto'] = $request->file('foto')->store('alunos/fotos', 'public');
    } else {
        // Remove do array para não enviar null/vazio pro banco
        unset($validated['foto']);
    }

    $validated['status'] = 'em_sala';

    Aluno::create($validated);

    return redirect()->route('alunos.index')
        ->with('success', 'Aluno cadastrado com sucesso!');
}

    public function show(Aluno $aluno)
    {
        $aluno->load(['responsavel', 'autorizacoes.solicitante', 'registrosPortaria.validador']);

        $qrCode = $aluno->gerarQrCode();

        return view('alunos.show', compact('aluno', 'qrCode'));
    }

    public function edit(Aluno $aluno)
    {
        $responsaveis = User::where('tipo', 'responsavel')
            ->orWhere('tipo', 'admin')
            ->orderBy('name')
            ->get();

        return view('alunos.edit', compact('aluno', 'responsaveis'));
    }
public function update(Request $request, Aluno $aluno)
{
    $validated = $request->validate([
        'nome' => 'required|string|max:255',
        'matricula' => 'required|string|max:50|unique:alunos,matricula,' . $aluno->id,
        'turma' => 'required|string|max:50',
        'responsavel_id' => 'required|exists:users,id',
        'foto' => 'nullable|image|max:2048',
        'status' => 'required|in:em_sala,saiu,nao_compareceu',
    ]);

    if ($request->hasFile('foto') && $request->file('foto')->isValid()) {
        // Deleta foto antiga
        if ($aluno->foto) {
            Storage::disk('public')->delete($aluno->foto);
        }
        $validated['foto'] = $request->file('foto')->store('alunos/fotos', 'public');
    } else {
        unset($validated['foto']);
    }

    $aluno->update($validated);

    return redirect()->route('alunos.index')
        ->with('success', 'Aluno atualizado com sucesso!');
}

    public function destroy(Aluno $aluno)
    {
        if ($aluno->foto) {
            Storage::disk('public')->delete($aluno->foto);
        }

        $aluno->delete();

        return redirect()->route('alunos.index')
            ->with('success', 'Aluno removido com sucesso!');
    }
}