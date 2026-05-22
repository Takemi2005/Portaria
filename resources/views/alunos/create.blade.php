<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Cadastrar Aluno') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    <a href="{{ route('alunos.index') }}" class="text-blue-600 hover:underline mb-4 inline-block">← Voltar</a>

                    <form action="{{ route('alunos.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                        @csrf

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Nome Completo *</label>
                            <input type="text" name="nome" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Matrícula *</label>
                            <input type="text" name="matricula" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Turma *</label>
                            <input type="text" name="turma" required placeholder="Ex: 9º Ano A" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Responsável *</label>
                            <select name="responsavel_id" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                                <option value="">Selecione...</option>
                                @foreach($responsaveis as $resp)
                                    <option value="{{ $resp->id }}">{{ $resp->name }} ({{ $resp->email }})</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Foto</label>
                            <input type="file" name="foto" accept="image/*" class="mt-1 block w-full">
                        </div>

                        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded transition">
                            💾 Cadastrar
                        </button>
                    </form>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>