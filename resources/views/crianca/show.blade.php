@extends('layouts.simples')

@section('titulo', 'Criança')

@section('conteudo')

@if(session()->has('success'))
    <div class="bg-green-100 text-green-800 border border-green-400 p-4 rounded-md">
        {{ session('success') }}
    </div>
@endif

<div class="max-w-4xl mx-auto p-6 bg-white rounded-xl shadow-md">
    
    <h1 class="text-2xl font-bold mb-4 text-center">{{ $crianca->nome }}</h1>

     
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <!-- Nome -->
        <div>
            <strong>Nome:</strong>
            <p>{{ $crianca->nome }}</p>
        </div>

        <!-- Foto -->
        <div>
            <strong>Foto:</strong>
            @if($crianca->foto)
                <img src="{{ asset('storage/' . $crianca->foto) }}" alt="Foto da criança" class="w-32 h-32 object-cover rounded-md">
            @else
                <p>Sem foto</p>
            @endif
        </div>

        <!-- Data de Nascimento -->
        <div>
            <strong>Data de Nascimento:</strong>
            <p>{{ \Carbon\Carbon::parse($crianca->data_nasc)->format('d/m/Y') }}</p>
        </div>

        <!-- Sexo -->
        <div>
            <strong>Sexo:</strong>
            <p>{{ $crianca->sexo === 'M' ? 'Masculino' : 'Feminino' }}</p>
        </div>

        <!-- Membro -->
        <div>
            <strong>É Membro?</strong>
            <p>{{ $crianca->membro ? 'Sim, é membro da igreja' : 'Não, é visitante' }}</p>
        </div>

        <!-- PNE -->
        <div>
            <strong>Possui Necessidades Especiais?</strong>
            <p>{{ $crianca->pne ? 'Sim' : 'Não' }}</p>
        </div>

        <!-- Alergias -->
        <div class="md:col-span-2">
            <strong>Alergias:</strong>
            <p>{{ $crianca->alergias ?: 'Nenhuma' }}</p>
        </div>

        <!-- Restrição Alimentar -->
        <div class="md:col-span-2">
            <strong>Restrição Alimentar:</strong>
            <p>{{ $crianca->restricao_alimentar ?: 'Nenhuma' }}</p>
        </div>

        <!-- Medicamentos -->
        <div class="md:col-span-2">
            <strong>Medicamentos:</strong>
            <p>{{ $crianca->medicamentos ?: 'Nenhum' }}</p>
        </div>
    </div>

    <div class="mt-6 flex gap-4">
        <a href="{{ route('crianca.edit', $crianca) }}" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">Editar</a>
        <a href="{{ route('crianca.index') }}" class="px-4 py-2 bg-gray-300 rounded hover:bg-gray-400">Voltar</a>
    </div>

</div>


@endsection