@extends('perfil.layouts.base')

@section('titulo', isset($equipe) ? 'Editar Equipe' : 'Nova Equipe')

@section('conteudo')
<div class="max-w-2xl mx-auto mt-12 p-6 bg-white rounded-xl shadow-lg border border-gray-100">
    <div class="flex items-center gap-3 mb-8">
        <div class="p-3 bg-indigo-100 text-indigo-600 rounded-lg">
            <ion-icon name="{{ isset($equipe) ? 'create' : 'add-circle' }}" class="text-2xl"></ion-icon>
        </div>
        <h1 class="text-3xl font-extrabold text-gray-800">{{ isset($equipe) ? 'Editar Equipe' : 'Criar Nova Equipe' }}</h1>
    </div>

    <form method="POST" action="{{ isset($equipe) ? route('perfil.coordenador.igreja.evento.equipe.update', [$coordenador, $igreja, $evento, $equipe]) : route('perfil.coordenador.igreja.evento.equipe.store', [$coordenador, $igreja, $evento]) }}" class="space-y-5">
        @csrf
        @if(isset($equipe)) @method('PUT') @endif

        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1">Nome da Equipe</label>
            <input type="text" name="nome" placeholder="Ex: Equipe de Louvor" value="{{ $equipe->nome ?? old('nome') }}"
                   class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all outline-none">
        </div>

        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1">Descrição</label>
            <textarea name="descricao" rows="4" placeholder="Descreva as responsabilidades desta equipe..."
                      class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all outline-none">{{ $equipe->descricao ?? old('descricao') }}</textarea>
        </div>

        <div class="flex justify-end gap-3 pt-4">
            <a href="{{ route('perfil.coordenador.igreja.evento.show', [$coordenador, $igreja, $evento]) }}" class="px-6 py-2.5 rounded-lg text-gray-600 hover:bg-gray-100 transition">Cancelar</a>
            <button class="px-8 py-2.5 {{ isset($equipe) ? 'bg-indigo-600' : 'bg-emerald-600' }} text-white font-bold rounded-lg hover:opacity-90 shadow-md transition-all">
                {{ isset($equipe) ? 'Atualizar Equipe' : 'Salvar Equipe' }}
            </button>
        </div>
    </form>
</div>
@endsection