<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Alunos') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    <div class="flex justify-between items-center mb-6">
                        <h3 class="text-lg font-bold">Lista de Alunos</h3>
                        <a href="{{ route('alunos.create') }}" class="bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-2 rounded transition">
                            + Novo Aluno
                        </a>
                    </div>

                    @if(session('success'))
                        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if($alunos->count() > 0)
                        <table class="w-full border-collapse border border-gray-300">
                            <thead class="bg-gray-100">
                                <tr>
                                    <th class="p-3 border text-left">Nome</th>
                                    <th class="p-3 border text-left">Matrícula</th>
                                    <th class="p-3 border text-left">Turma</th>
                                    <th class="p-3 border text-left">Status</th>
                                    <th class="p-3 border text-left">Ações</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($alunos as $aluno)
                                <tr class="hover:bg-gray-50">
                                    <td class="p-3 border">{{ $aluno->nome }}</td>
                                    <td class="p-3 border font-mono">{{ $aluno->matricula }}</td>
                                    <td class="p-3 border">{{ $aluno->turma }}</td>
                                    <td class="p-3 border">
                                        @if($aluno->status === 'em_sala')
                                            <span class="px-2 py-1 bg-green-100 text-green-800 rounded text-xs">🟢 Em Sala</span>
                                        @elseif($aluno->status === 'saiu')
                                            <span class="px-2 py-1 bg-red-100 text-red-800 rounded text-xs">🔴 Saiu</span>
                                        @else
                                            <span class="px-2 py-1 bg-gray-100 text-gray-800 rounded text-xs">⚪ Não Compareceu</span>
                                        @endif
                                    </td>
                                    <td class="p-3 border">
                                        <a href="{{ route('alunos.show', $aluno) }}" class="text-blue-600 hover:underline">Ver</a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                        <div class="mt-4">
                            {{ $alunos->links() }}
                        </div>
                    @else
                        <p class="text-gray-500 text-center py-8">Nenhum aluno cadastrado.</p>
                    @endif

                </div>
            </div>
        </div>
    </div>
</x-app-layout>