@extends('layouts.simples')

@section('titulo', 'Detalhes do Pai')

@section('conteudo')

@if(session()->has('success'))
    <div class="bg-green-100 text-green-800 border border-green-400 p-4 rounded-md">
        {{ session('success') }}
    </div>
@endif

<div class="max-w-3xl mx-auto mt-8 bg-white p-6 rounded shadow">
    <h2 class="text-3xl font-bold mb-6 text-center text-cyan-700 font-[Poppins]">Detalhes do Pai</h2>

    <fieldset class="w-full col-span-2 md:col-span-3 p-4 border rounded-md">
        <div class="mt-8">
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                <!-- Foto -->
                @if($pai->foto)
                    <div class="mb-4 md:col-span-2 text-center">
                        <img src="{{ asset('storage/' . $pai->foto) }}" alt="Foto do pai" class="w-40 h-40 object-cover rounded-full mx-auto shadow">
                    </div>
                @endif

                <h3 class="text-xl font-semibold mb-4 text-center">Dados Pessoais</h3><br>

                <div><strong>Nome:</strong> {{ $pai->nome }}</div>
                <div><strong>CPF:</strong> {{ $pai->cpf }}</div>
                <div><strong>Telefone:</strong> {{ $pai->telefone }}</div>
                <div><strong>Email:</strong> {{ $pai->email }}</div>
                <div><strong>Data de Nascimento:</strong> {{ \Carbon\Carbon::parse($pai->data_nasc)->format('d/m/Y') }}</div>
                <div><strong>Estado Civil:</strong> {{ ucfirst($pai->estado_civil) }}</div>
                <div><strong>É Membro?</strong> {{ $pai->membro ? 'Sim' : 'Não' }}</div>
                <div><strong>Batizado?</strong> {{ $pai->batizado ? 'Sim' : 'Não' }}</div>
                <div><strong>Obreiro?</strong> {{ $pai->obreira ? 'Sim' : 'Não' }}</div>
                <div><strong>Líder?</strong> {{ $pai->lider ? 'Sim' : 'Não' }}</div>
                <div><strong>Membro desde:</strong> {{ $pai->membro_at ? \Carbon\Carbon::parse($pai->membro_at)->format('d/m/Y') : 'Não informado' }}</div>
            </div>
        </div>
    </fieldset>

    <br><br>
    @if($pai->endereco)
    <fieldset class="w-full col-span-2 md:col-span-3 p-4 border rounded-md">
        <div class="mt-8">
            <h3 class="text-xl font-semibold mb-4">Endereço</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div><strong>CEP:</strong> {{ $pai->endereco->cep }}</div>
                <div><strong>Logradouro:</strong> {{ $pai->endereco->logradouro }}</div>
                <div><strong>Número:</strong> {{ $pai->endereco->numero }}</div>
                <div><strong>Complemento:</strong> {{ $pai->endereco->complemento }}</div>
                <div><strong>Bairro:</strong> {{ $pai->endereco->bairro }}</div>
                <div><strong>Cidade:</strong> {{ $pai->endereco->cidade }}</div>
                <div><strong>Estado:</strong> {{ $pai->endereco->estado }}</div>
                <div><strong>País:</strong> {{ $pai->endereco->pais }}</div>
            </div>
        </div>
    </fieldset>
    @endif

    <div class="mt-6 flex justify-center  gap-4">
        <a href="{{ route('pai.edit', ['pai' => $pai->id]) }}" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">Editar</a>
        <a href="{{ route('pai.index') }}" class="bg-gray-300 text-gray-800 font-medium px-4 py-2 rounded hover:bg-gray-400 duration-200">Voltar</a>
    </div>
</div>

@endsection
