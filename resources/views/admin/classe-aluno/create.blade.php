@extends('layouts.simples')

@section('titulo', 'Classes de Alunos')

@section('conteudo')

<div class="max-w-4xl mx-auto p-6 bg-white rounded-xl shadow-md mt-24 mb-3">

    <h1 class="text-3xl font-bold mb-4 text-center text-cyan-700 font-[Poppins]">Criar Classes de Alunos</h1>

    <form action="{{ route('classe-aluno.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        @include('classe-aluno.partials.form', [
            'classeAluno' => $classeAluno,
            'method' => 'POST'
        ])

        <div class="mt-6 flex justify-center">
            <button type="submit" class="bg-yellow-300 text-white text-sm font-medium font-[Poppins] hover:bg-red-500 duration-200 px-4 py-2 rounded botao_alegre">
                Salvar
            </button>
        </div>
    </form>
</div>
@endsection
