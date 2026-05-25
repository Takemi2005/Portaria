<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="flex flex-wrap gap-4">
                        <a href="{{ route('portaria.index') }}" class="bg-red-600 hover:bg-red-700 text-white px-6 py-3 rounded-lg font-semibold shadow transition inline-flex items-center">
                            <span class="mr-2">🚪</span> Ir para Portaria
                        </a>

                        <a href="{{ route('autorizacoes.index') }}" class="bg-blue-600 hover:bg-blue-700 text-gray-900 px-6 py-3 rounded-lg font-semibold shadow transition inline-flex items-center">
    <span class="mr-2">✅</span> Autorizações
</a>

<a href="{{ route('alunos.create') }}" class="bg-gray-200 hover:bg-gray-300 text-gray-900 px-6 py-3 rounded-lg font-semibold shadow transition inline-flex items-center">
    <span class="mr-2">➕</span> Novo Aluno
</a>

                    <p class="mt-4 text-gray-600 text-sm">
                        Use os botões acima para acessar rapidamente as funcionalidades do fluxo de portaria.
                    </p>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

