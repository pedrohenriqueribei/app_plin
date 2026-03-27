@extends('perfil.layouts.base')

@section('titulo', 'Atualizar Equipes de Evento')

@section('conteudo')
<div class="max-w-xl mx-auto mt-10">

    <h1 class="text-2xl font-bold mb-6">Editar Equipe</h1>

    <form method="POST"
          action="{{ route('perfil.coordenador.igreja.evento.equipe.update', [$coordenador, $igreja, $evento, $equipe]) }}">
        @csrf
        @method('PUT')

        <input type="text" name="nome"
               value="{{ $equipe->nome }}"
               class="w-full border p-2 mb-4">

        <textarea name="descricao"
                  class="w-full border p-2 mb-4">{{ $equipe->descricao }}</textarea>

        <button class="bg-blue-600 text-white px-4 py-2 rounded">
            Atualizar
        </button>
    </form>

</div>
@endsection
