@extends('layouts.simples')

@section('titulo', 'Criança')

@section('conteudo')

<div class="max-w-4xl mx-auto p-6 bg-white rounded-xl shadow-md">
    
    <h1 class="text-2xl font-bold mb-4 text-center">{{ $crianca->nome }}</h1>

    @if($crianca->foto)
        <img src="{{ asset('storage/' . $crianca->foto) }}" alt="Foto da criança" class="w-32 h-32 object-cover rounded-md">
    @endif
</div>


@endsection