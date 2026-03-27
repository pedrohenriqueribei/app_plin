@extends('perfil.layouts.base')

@section('titulo', 'Equipes de Evento')

@section('conteudo')
<div class="max-w-5xl mx-auto mt-10 space-y-6">

    <div class="flex justify-between items-center">
        <h1 class="text-2xl font-bold">Equipes do Evento</h1>

        <a href="{{ route('perfil.coordenador.igreja.evento.equipe.create', $evento) }}"
           class="bg-green-600 text-white px-4 py-2 rounded">
            Nova Equipe
        </a>
    </div>

    @foreach ($equipes as $equipe)
        <div class="bg-white p-4 rounded shadow flex justify-between">
            <div>
                <h2 class="font-bold">{{ $equipe->nome }}</h2>
                <p class="text-gray-600">{{ $equipe->descricao }}</p>
            </div>

            <div class="flex gap-2">
                <a href="{{ route('perfil.coordenador.igreja.evento.equipe.edit', [$evento, $equipe]) }}"
                   class="text-blue-600">Editar</a>

                <form method="POST"
                      action="{{ route('perfil.coordenador.igreja.evento.equipe.destroy', [$evento, $equipe]) }}">
                    @csrf
                    @method('DELETE')

                    <button class="text-red-600">Excluir</button>
                </form>
            </div>
        </div>
    @endforeach

</div>
@endsection
