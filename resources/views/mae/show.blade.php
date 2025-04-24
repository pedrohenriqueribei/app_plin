@extends('layouts.simples')

@section('titulo', 'Detalhes da Mãe')

@section('conteudo')

@if(session()->has('success'))
    <div class="bg-green-100 text-green-800 border border-green-400 p-4 rounded-md">
        {{ session('success') }}
    </div>
@endif

<div class="max-w-3xl mx-auto mt-8 bg-white p-6 rounded shadow">
    <h2 class="text-3xl font-bold mb-6 text-center text-cyan-700 font-[Poppins]">Detalhes da Mãe</h2>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

        <!-- Foto -->
        @if($mae->foto)
            <div class="mb-4 md:col-span-2 text-center">
                <img src="{{ asset('storage/' . $mae->foto) }}" alt="Foto da Mãe" class="w-40 h-40 object-cover rounded-full mx-auto shadow">
            </div>
        @endif

        <div><strong>Nome:</strong> {{ $mae->nome }}</div>
        <div><strong>CPF:</strong> {{ $mae->cpf }}</div>
        <div><strong>Telefone:</strong> {{ $mae->telefone }}</div>
        <div><strong>Email:</strong> {{ $mae->email }}</div>
        <div><strong>Data de Nascimento:</strong> {{ \Carbon\Carbon::parse($mae->data_nasc)->format('d/m/Y') }}</div>
        <div><strong>Estado Civil:</strong> {{ ucfirst($mae->estado_civil) }}</div>
        <div><strong>É Membro?</strong> {{ $mae->membro ? 'Sim' : 'Não' }}</div>
        <div><strong>Batizada?</strong> {{ $mae->batizada ? 'Sim' : 'Não' }}</div>
        <div><strong>Obreira?</strong> {{ $mae->obreira ? 'Sim' : 'Não' }}</div>
        <div><strong>Líder?</strong> {{ $mae->lider ? 'Sim' : 'Não' }}</div>
        <div><strong>Membro desde:</strong> {{ $mae->membro_at ? \Carbon\Carbon::parse($mae->membro_at)->format('d/m/Y') : 'Não informado' }}</div>
    </div>

    <br>
    <hr>

    @if($mae->endereco)
    <div class="mt-8">
        <h3 class="text-xl font-semibold mb-4">Endereço</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div><strong>CEP:</strong> {{ $mae->endereco->cep }}</div>
            <div><strong>Logradouro:</strong> {{ $mae->endereco->logradouro }}</div>
            <div><strong>Número:</strong> {{ $mae->endereco->numero }}</div>
            <div><strong>Complemento:</strong> {{ $mae->endereco->complemento }}</div>
            <div><strong>Bairro:</strong> {{ $mae->endereco->bairro }}</div>
            <div><strong>Cidade:</strong> {{ $mae->endereco->cidade }}</div>
            <div><strong>Estado:</strong> {{ $mae->endereco->estado }}</div>
            <div><strong>País:</strong> {{ $mae->endereco->pais }}</div>
        </div>
    </div>
    @endif

    <div class="mt-6 flex justify-center  gap-4">
        <a href="{{ route('mae.edit', $mae) }}" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">Editar</a>
        <a href="{{ route('mae.index') }}" class="bg-gray-300 text-gray-800 font-medium px-4 py-2 rounded hover:bg-gray-400 duration-200">Voltar</a>
    </div>
</div>

@endsection
