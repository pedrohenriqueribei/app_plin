@extends('layouts.simples')

@section('titulo', 'Classes de Alunos')

@section('conteudo')
<div class="container">
    <h1>Editar Classe</h1>

    <form action="{{ route('classe-aluno.update', $classeAluno->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        @include('classe-aluno.partials.form', [
            'classeAluno' => $classeAluno,
            'method' => 'PUT'
        ])

        <div class="mt-6 flex justify-center">
            <button type="submit" class="bg-yellow-300 text-white text-sm font-medium font-[Poppins] hover:bg-red-500 duration-200 px-4 py-2 rounded botao_alegre">
                Atualizar
            </button>
        </div>
    </form>
</div>
@endsection
