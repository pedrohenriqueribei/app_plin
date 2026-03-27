@extends('perfil.layouts.base')

@section('titulo', 'Nova Equipe')

@section('conteudo')
<div class="max-w-xl mx-auto mt-10">

    <h1 class="text-2xl font-bold mb-6">Criar Equipe</h1>

    <form method="POST" action="{{ route('perfil.coordenador.igreja.evento.equipe.store', [$coordenador, $igreja, $evento]) }}">
        @csrf

        <input type="text" name="nome" placeholder="Nome"
               class="w-full border p-2 mb-4">

        <textarea name="descricao" placeholder="Descrição"
                  class="w-full border p-2 mb-4"></textarea>

        <button class="bg-green-600 text-white px-4 py-2 rounded">
            Salvar
        </button>
    </form>

</div>
@endsection