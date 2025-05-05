@extends('layouts.simples')

@section('titulo', 'Criança')

@section('conteudo')

@component('msg_feedback_session')
@endcomponent



<div class="max-w-4xl mx-auto p-6 bg-white rounded-xl shadow-md mt-24 mb-3">
    
    <h1 class="text-2xl font-bold mb-4 text-center">{{ $crianca->nome }}</h1>

    @component('admin.crianca._component.grid_show', ['crianca' => $crianca])
    @endcomponent
    
    <div class="mt-6 flex gap-4">
        <a href="{{ route('admin.crianca.edit', $crianca) }}" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">Editar</a>
        <a href="{{ route('admin.crianca.index') }}" class="px-4 py-2 bg-gray-300 rounded hover:bg-gray-400">Voltar</a>
    </div>

</div>


@endsection