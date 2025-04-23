@extends('layouts.simples')

@section('titulo', 'Mãe')

@section('conteudo')

<div class="max-w-4xl mx-auto p-6 bg-white rounded-xl shadow-md">
    
    <h1 class="text-2xl font-bold mb-4 text-center">{{ $mae->nome }}</h1>

    @if($mae->foto)
        <img src="{{ asset('storage/' . $mae->foto) }}" alt="Foto da mãe" class="w-32 h-32 object-cover rounded-md">
    @endif
</div>


@endsection