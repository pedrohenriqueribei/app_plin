@extends('perfil.layouts.base')

@section('titulo', 'Criança')

@section('conteudo')





<div class="max-w-4xl mx-auto p-6 bg-white rounded-xl shadow-md mt-24 mb-3">
    @component('msg_feedback_session')
    @endcomponent
    
    <h1 class="text-2xl font-bold mb-4 text-center">{{ $crianca->nome }}</h1>

    @component('admin.crianca._component.grid_show', ['crianca' => $crianca])
    @endcomponent
    
    <br>
    <a href="{{ route('perfil.pai.show', ['pai' => $crianca->pai]) }}" class="px-4 py-2 bg-red-600 text-white rounded hover:bg-yellow-400">Voltar</a>
</div>


@endsection