@extends('perfil.layouts.base')

@section('titulo', 'Equipes de Evento')

@section('conteudo')
<div class="max-w-6xl mx-auto mt-10 px-4">
    <div class="flex flex-col md:flex-row justify-between items-center mb-10 gap-4">
        <div>
            <h1 class="text-3xl font-black text-gray-900 tracking-tight">Equipes do Evento</h1>
            <p class="text-gray-500">Gerencie os grupos de trabalho deste evento.</p>
        </div>

        <a href="{{ route('perfil.coordenador.igreja.evento.equipe.create', ['coordenador' => $coordenador, 'igreja' => $igreja, 'evento' => $evento]) }}"
           class="flex items-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white px-6 py-3 rounded-xl font-bold shadow-lg transition-transform hover:-translate-y-1">
            <ion-icon name="add"></ion-icon> Nova Equipe
        </a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach ($equipes as $equipe)
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 hover:shadow-md transition-shadow">
                <div class="flex justify-between items-start mb-4">
                    <div class="bg-indigo-50 p-3 rounded-lg text-indigo-600 text-xl">
                        <ion-icon name="people"></ion-icon>
                    </div>
                    <div class="flex gap-2">
                        <a href="{{ route('perfil.coordenador.igreja.evento.equipe.edit', ['coordenador' => $coordenador, 'igreja' => $igreja, 'evento' => $evento, 'equipe' => $equipe]) }}" 
                           class="p-2 text-blue-500 hover:bg-blue-50 rounded-full transition" title="Editar">
                            <ion-icon name="create-outline" class="text-xl"></ion-icon>
                        </a>
                        <form method="POST" action="{{ route('perfil.coordenador.igreja.evento.equipe.destroy', ['coordenador' => $coordenador, 'igreja' => $igreja, 'evento' => $evento, 'equipe' => $equipe]) }}" onsubmit="return confirm('Excluir esta equipe?')">
                            @csrf @method('DELETE')
                            <button class="p-2 text-red-500 hover:bg-red-50 rounded-full transition" title="Excluir">
                                <ion-icon name="trash-outline" class="text-xl"></ion-icon>
                            </button>
                        </form>
                    </div>
                </div>
                
                <h2 class="text-xl font-bold text-gray-800 mb-2">{{ $equipe->nome }}</h2>
                <p class="text-gray-600 text-sm line-clamp-2 mb-4">{{ $equipe->descricao }}</p>
                
                <a href="{{ route('perfil.coordenador.igreja.evento.equipe.show', [$coordenador, $igreja, $evento, $equipe]) }}" 
                   class="inline-flex items-center text-indigo-600 font-semibold hover:underline">
                    Ver Integrantes <ion-icon name="arrow-forward" class="ml-1"></ion-icon>
                </a>
            </div>
        @endforeach
    </div>
</div>
@endsection