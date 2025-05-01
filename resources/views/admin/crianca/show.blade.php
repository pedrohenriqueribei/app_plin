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
            <p>{{ $crianca->sexo_enum }}</p>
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

    <br><br>
    <fieldset class="w-full col-span-2 md:col-span-3 p-4 border rounded-md">
        <div class="mt-8">
            
            <h3 class="text-xl font-semibold mb-4">Filiação</h3>
            
            @if($crianca->mae)
                <div class="overflow-x-auto">
                    <table class="min-w-full bg-white border border-gray-300 shadow rounded-md">
                        <thead>
                            <tr class="bg-gray-100 text-left">
                                <th class="py-2 px-4 border-b">Mãe</th>
                                <th class="py-2 px-4 border-b"></th>
                                <th class="py-2 px-4 border-b">Ações</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr class="hover:bg-gray-100">
                                <td class="py-2 px-4 border-b">
                                    @if($crianca->mae->foto)
                                        <div class="w-24 h-24 overflow-hidden rounded-md shadow-sm transition-transform duration-300 ease-in-out hover:scale-105 hover:brightness-110">
                                            <img src="{{ asset('storage/' . $crianca->mae->foto) }}" alt="Foto da mãe" class="w-full h-full object-cover">
                                        </div>
                                    @endif
                                </td>
                                <td class="py-2 px-4 border-b">{{ $crianca->mae->nome }}</td>
                                <td class="py-2 px-4 border-b">
                                    <a href="{{ route('admin.mae.show', $crianca->mae->id) }}" class="text-blue-600 hover:underline">Ver</a>
                                    <a href="{{ route('admin.mae.edit', $crianca->mae->id) }}" class="ml-2 text-yellow-600 hover:underline">Editar</a>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            @else
                Não tem mãe cadastrada.
            @endif
        </div>

        <div class="mt-8">
            @if($crianca->pai)
                <div class="overflow-x-auto">
                    <table class="min-w-full bg-white border border-gray-300 shadow rounded-md">
                        <thead>
                            <tr class="bg-gray-100 text-left">
                                <th class="py-2 px-4 border-b">Pai</th>
                                <th class="py-2 px-4 border-b"></th>
                                <th class="py-2 px-4 border-b">Ações</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr class="hover:bg-gray-100">
                                <td class="py-2 px-4 border-b">
                                    @if($crianca->pai->foto)
                                        <div class="w-24 h-24 overflow-hidden rounded-md shadow-sm transition-transform duration-300 ease-in-out hover:scale-105 hover:brightness-110">
                                            <img src="{{ asset('storage/' . $crianca->pai->foto) }}" alt="Foto do pai" class="w-full h-full object-cover">
                                        </div>
                                    @endif
                                </td>
                                <td class="py-2 px-4 border-b">{{ $crianca->pai->nome }}</td>
                                <td class="py-2 px-4 border-b">
                                    <a href="{{ route('pai.show', $crianca->pai->id) }}" class="text-blue-600 hover:underline">Ver</a>
                                    <a href="{{ route('pai.edit', $crianca->pai->id) }}" class="ml-2 text-yellow-600 hover:underline">Editar</a>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            @else
                Não tem pai cadastrado.
            @endif
        </div>
    </fieldset>

    <div class="mt-6 flex gap-4">
        <a href="{{ route('crianca.edit', $crianca) }}" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">Editar</a>
        <a href="{{ route('crianca.index') }}" class="px-4 py-2 bg-gray-300 rounded hover:bg-gray-400">Voltar</a>
    </div>

</div>


@endsection