<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Validar na Portaria') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    <a href="{{ route('portaria.index') }}" class="text-blue-600 hover:underline mb-4 inline-block">← Voltar</a>

                    <h3 class="text-lg font-bold mb-4">Buscar Aluno</h3>

                    <form method="GET" action="{{ route('validar.portaria') }}" class="flex gap-2 mb-6">
                        <input type="text" name="busca" placeholder="Matrícula ou nome" 
                               value="{{ request('busca') }}"
                               class="flex-1 border-gray-300 rounded-md shadow-sm">
                        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Buscar</button>
                    </form>

                    @if(session('success'))
                        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                            {{ session('success') }}
                        </div>
                    @endif
                    @if(session('error'))
                        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                            {{ session('error') }}
                        </div>
                    @endif

                    @if($aluno ?? false)
                        <div class="border p-4 rounded bg-gray-50 mb-4">
                            <h4 class="font-bold text-lg">{{ $aluno->nome }}</h4>
                            <p>Matrícula: {{ $aluno->matricula }}</p>
                            <p>Turma: {{ $aluno->turma }}</p>
                            <p>Status: 
                                @if($aluno->status === 'em_sala')
                                    <span class="px-2 py-1 bg-green-100 text-green-800 rounded text-xs">🟢 Em Sala</span>
                                @else
                                    <span class="px-2 py-1 bg-red-100 text-red-800 rounded text-xs">🔴 Saiu</span>
                                @endif
                            </p>
                        </div>

                        @if($autorizacao ?? false)
                            <div class="border p-4 rounded mb-4 {{ $autorizacao->estaAprovada() ? 'bg-green-50 border-green-200' : 'bg-yellow-50 border-yellow-200' }}">
                                <h4 class="font-bold">📋 Autorização</h4>
                                <p>Motivo: {{ $autorizacao->motivo }}</p>
                                <p>Professor: {{ $autorizacao->aprovado_professor ? '✅ Aprovado' : '⏳ Pendente' }}</p>

                                @if($autorizacao->estaAprovada() && $aluno->status === 'em_sala')
                                    <form action="{{ route('confirmar.validacao', $autorizacao->id) }}" method="POST" class="mt-4">
                                        @csrf
                                        <input type="hidden" name="tipo" value="saida">
                                        <div class="mb-3">
                                            <label class="block text-sm">Observação:</label>
                                            <textarea name="observacao" rows="2" class="w-full border rounded"></textarea>
                                        </div>
                                        <button type="submit" class="bg-red-600 text-white px-6 py-2 rounded font-bold">
                                            🚨 CONFIRMAR SAÍDA
                                        </button>
                                    </form>
                                @elseif($aluno->status === 'saiu')
                                    <form action="{{ route('confirmar.validacao', $autorizacao->id) }}" method="POST" class="mt-4">
                                        @csrf
                                        <input type="hidden" name="tipo" value="entrada">
                                        <div class="mb-3">
                                            <label class="block text-sm">Observação:</label>
                                            <textarea name="observacao" rows="2" class="w-full border rounded"></textarea>
                                        </div>
                                        <button type="submit" class="bg-green-600 text-white px-6 py-2 rounded font-bold">
                                            ✅ CONFIRMAR ENTRADA
                                        </button>
                                    </form>
                                @endif
                            </div>
                        @else
                            <div class="bg-yellow-50 p-4 rounded border border-yellow-200">
                                <p>⚠️ Nenhuma autorização ativa para este aluno.</p>
                            </div>
                        @endif
                    @endif

                </div>
            </div>
        </div>
    </div>
</x-app-layout>