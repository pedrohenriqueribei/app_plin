@extends('layouts.simples')

@section('titulo', 'Cadastrar Coordenador')

@section('conteudo')

<div class="max-w-3xl mx-auto mt-24 bg-white p-6 rounded shadow">
    <h2 class="text-3xl font-bold mb-4 text-center text-cyan-700 font-[Poppins]">Cadastro de Novo Coordenador</h2>

    <form action="{{ route('coordenador.store') }}" method="POST" enctype="multipart/form-data" class="">
        @csrf

        @component('coordenador._component.form_create_edit')
        
        @endcomponent

        <div class="mt-6 flex justify-center">
            <button type="submit" class="bg-yellow-300 text-white text-sm font-medium font-[Poppins] hover:bg-red-500 duration-200 px-4 py-2 rounded botao_alegre">
                Cadastrar
            </button>
        </div>
    </form>
</div>
@endsection