@extends('perfil.layouts.base')

@section('titulo', 'Criança')

@section('conteudo')

@if(session()->has('success'))
    <div class="bg-green-100 text-green-800 border border-green-400 p-4 rounded-md">
        {{ session('success') }}
    </div>
@endif


<div class="max-w-4xl mx-auto p-6 bg-white rounded-xl shadow-md mt-24 mb-3">
    
    <h1 class="text-2xl font-bold mb-4 text-center">{{ $crianca->nome }}</h1>

    @component('admin.crianca._component.grid_show', ['crianca' => $crianca])
    @endcomponent
    
    <br>
    <a href="{{ route('perfil.pai.show', ['pai' => $crianca->pai]) }}" class="px-4 py-2 bg-red-600 text-white rounded hover:bg-yellow-400">Voltar</a>
</div>


@endsection