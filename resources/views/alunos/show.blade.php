<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ $aluno->nome }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    <a href="{{ route('alunos.index') }}" class="text-blue-600 hover:underline mb-4 inline-block">← Voltar</a>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <h3 class="text-lg font-bold mb-3">📋 Dados do Aluno</h3>
                            <p><strong>Nome:</strong> {{ $aluno->nome }}</p>
                            <p><strong>Matrícula:</strong> {{ $aluno->matricula }}</p>
                            <p><strong>Turma:</strong> {{ $aluno->turma }}</p>
                            <p><strong>Status:</strong> 
                                @if($aluno->status === 'em_sala')
                                    <span class="px-2 py-1 bg-green-100 text-green-800 rounded text-xs">🟢 Em Sala</span>
                                @else
                                    <span class="px-2 py-1 bg-red-100 text-red-800 rounded text-xs">🔴 Saiu</span>
                                @endif
                            </p>

                            <h4 class="font-bold mt-4 mb-2">👤 Responsável</h4>
                            <p>{{ $aluno->responsavel->name ?? 'N/A' }}</p>
                            <p>{{ $aluno->responsavel->email ?? 'N/A' }}</p>
                        </div>

                        <div class="text-center">
                            <h3 class="text-lg font-bold mb-3">📱 QR Code</h3>
                            <div class="bg-gray-100 p-4 rounded border-2 border-dashed border-gray-300">
                                <p class="text-xs text-gray-500 break-all">{{ $qrCode }}</p>
                                <p class="text-sm mt-2">Apresente na portaria</p>
                            </div>

                            @if($aluno->podeSair())
                                <div class="mt-4 bg-green-50 p-3 rounded border border-green-200">
                                    <p class="text-green-800 text-sm font-bold">✅ Autorizado a sair</p>
                                </div>
                            @endif
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>