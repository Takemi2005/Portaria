
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Autorizações de Saída') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    <h3 class="text-lg font-bold mb-4">Painel de Autorizações</h3>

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

                    <!-- Cards -->
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
                        <div class="bg-yellow-50 p-4 rounded border border-yellow-200">
                            <h4 class="font-bold text-yellow-800">⏳ Pendentes</h4>
                            <p class="text-2xl font-bold">{{ $pendentes->count() }}</p>
                        </div>
                        <div class="bg-blue-50 p-4 rounded border border-blue-200">
                            <h4 class="font-bold text-blue-800">🚪 Aguardando Portaria</h4>
                            <p class="text-2xl font-bold">{{ $aguardandoPortaria->count() }}</p>
                        </div>
                        <div class="bg-green-50 p-4 rounded border border-green-200">
                            <h4 class="font-bold text-green-800">✅ Finalizadas</h4>
                            <p class="text-2xl font-bold">{{ $finalizadas->count() }}</p>
                        </div>
                    </div>

                    <!-- Lista de pendentes -->
                    @if($pendentes->count() > 0)
                        <h4 class="font-bold mb-2">Solicitações Pendentes:</h4>
                        @foreach($pendentes as $aut)
                            <div class="border p-3 rounded mb-2 bg-yellow-50">
                                <p><strong>Aluno:</strong> {{ $aut->aluno->nome }} ({{ $aut->aluno->turma }})</p>
                                <p><strong>Motivo:</strong> {{ $aut->motivo }}</p>
                                <form action="{{ route('aprovar.saida', $aut->id) }}" method="POST" class="inline mt-2">
                                    @csrf
                                    <button type="submit" class="bg-green-600 text-white px-3 py-1 rounded text-sm">✅ Aprovar</button>
                                </form>
                            </div>
                        @endforeach
                    @endif

                </div>
            </div>
        </div>
    </div>
</x-app-layout>