<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Portaria') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    <h3 class="text-lg font-bold mb-4">Dashboard da Portaria</h3>

                    <div class="grid grid-cols-2 gap-4 mb-6">
                        <div class="bg-green-100 p-4 rounded text-center">
                            <p class="text-3xl font-bold text-green-800">{{ $alunosEmSala ?? 0 }}</p>
                            <p class="text-green-700">🟢 Em Sala</p>
                        </div>
                        <div class="bg-red-100 p-4 rounded text-center">
                            <p class="text-3xl font-bold text-red-800">{{ $alunosFora ?? 0 }}</p>
                            <p class="text-red-700">🔴 Fora</p>
                        </div>
                    </div>

                    <a href="{{ route('validar.portaria') }}" class="bg-red-600 hover:bg-red-700 text-white px-6 py-3 rounded inline-block transition">
                        🚨 Validar Saída / Entrada
                    </a>

                    <div class="mt-6">
                        <h4 class="font-bold mb-2">Registros de Hoje:</h4>
                        @if(($registrosHoje ?? collect())->count() > 0)
                            @foreach($registrosHoje as $reg)
                                <div class="border p-2 rounded mb-1 {{ $reg->tipo === 'saida' ? 'bg-red-50' : 'bg-green-50' }}">
                                    <span class="font-bold">{{ $reg->tipo === 'saida' ? '🔴 SAÍDA' : '🟢 ENTRADA' }}</span>
                                    - {{ $reg->aluno->nome }} às {{ $reg->data_hora->format('H:i') }}
                                </div>
                            @endforeach
                        @else
                            <p class="text-gray-500">Nenhum registro hoje.</p>
                        @endif
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>