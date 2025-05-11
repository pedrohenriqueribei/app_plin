<div>
    <!-- Smile, breathe, and go slowly. - Thich Nhat Hanh -->
</div>

@extends('perfil.layouts.base')

@section('titulo', 'Turma')

@section('conteudo')

<div class="max-w-3xl mx-auto mt-24 bg-white p-6 rounded shadow ">

    @component('msg_feedback_session')
    @endcomponent

    <h2  class="text-xl font-semibold mb-4 text-center">Classe {{ $classeAluno->nome }}</h2>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

        <!-- Nome -->
        <div class="mb-4 w-full">
            <label for="nome" class="block font-medium text-sm text-gray-700">Nome</label>
            <strong>{{ $classeAluno->nome }}</strong>
        </div>

        <!-- Foto -->
        <div class="mb-4 w-full">
            @if($classeAluno->foto)
                <div class="w-36 h-30 overflow-hidden rounded-md shadow-sm transition-transform duration-300 ease-in-out hover:scale-105 hover:brightness-110">
                    <img src="{{ asset('storage/' . $classeAluno->foto) }}" alt="Foto da classe" class="w-full h-full object-cover">
                </div>
            @endif
        </div>

        <!-- Descrição -->
        <div class="mb-4 w-full">
            <label for="descricao" class="block font-medium text-sm text-gray-700">Descrição</label>
            <strong>{{ $classeAluno->descricao }}</strong>
        </div>

        <!-- Idade Mínima -->
        <div class="mb-4 w-full">
            <label for="idade_min" class="block font-medium text-sm text-gray-700">Idade Mínima</label>
            <strong>{{ $classeAluno->idade_min }}</strong>
        </div>

        <!-- Idade Máxima -->
        <div class="mb-4 w-full">
            <label for="idade_max" class="block font-medium text-sm text-gray-700">Idade Máxima</label>
            <strong>{{ $classeAluno->idade_max }}</strong>
        </div>

        <!-- Capacidade Mínima -->
        <div class="mb-4 w-full">
            <label for="Capacidade_min" class="block font-medium text-sm text-gray-700">Capacidade Mínima</label>
            <strong>{{ $classeAluno->capacidade_min }}</strong>
        </div>

        <!-- Capacidade Máxima -->
        <div class="mb-4 w-full">
            <label for="capacidade_max" class="block font-medium text-sm text-gray-700">Capacidade Máxima</label>
            <strong>{{ $classeAluno->capacidade_max }}</strong>
        </div>

        <!-- Igreja  -->
        <div class="mb-4 w-full">
            <label for="nome" class="block font-medium text-sm text-gray-700">Igreja</label>
            <strong>{{ $classeAluno->igreja->nome }}</strong>
        </div>
    </div>

    <br>
    <fieldset class="w-full col-span-2 md:col-span-3 p-4 border rounded-md">
        <div class="mt-8">
            <h3 class="text-xl font-semibold mb-4">Professores</h3>
            @if($professores)
                <div class="overflow-x-auto">
                    <table class="min-w-full bg-white border border-gray-300 shadow rounded-md">
                        <thead>
                            <tr class="bg-gray-100 text-left">
                                <th class="py-2 px-4 border-b"></th>
                                <th class="py-2 px-4 border-b">Professores</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($professores as $professor)
                                <tr class="hover:bg-gray-100">
                                    <td class="py-2 px-4 border-b">
                                        @if($professor->foto)
                                            <div class="w-16 h-16 overflow-hidden rounded-md shadow-sm transition-transform duration-300 ease-in-out hover:scale-105 hover:brightness-110">
                                                <img src="{{ asset('storage/' . $professor->foto) }}" alt="Foto do professor" class="w-full h-full object-cover">
                                            </div>
                                        @endif
                                    </td>
                                    <td class="py-2 px-4 border-b">
                                        <a href="{{ route('perfil.coordenador.professor.show',['coordenador' => auth()->guard('coordenador')->user(), $professor]) }}"  class="hover:font-bold">
                                            {{ $professor->nome }}
                                        </a>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="7" class="py-4 text-center text-gray-500">Nenhum professor cadastrado.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </fieldset>
    
    <br>
    <br>
    <!-- Botão voltar -->
    <div class="flex justify-center">
        
        <a href="{{ route('perfil.coordenador.show', ['coordenador' => auth()->guard('coordenador')->user()->id]) }}" class="botao_verde">Voltar</a>
        
    </div>
</div>