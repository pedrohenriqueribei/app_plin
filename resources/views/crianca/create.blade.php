@extends('layouts.simples')

@section('titulo', 'Cadastrar Criança')

@section('conteudo')

<div class="max-w-4xl mx-auto p-6 bg-white rounded-xl shadow-md mb-2">
    <h2 class="text-2xl font-semibold mb-4 text-center">Cadastrar Criança</h2>

    <form action="{{ route('crianca.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        @component('crianca._component.form_create_edit')
         @endcomponent

        <div class="mt-6 text-center">
            <button type="submit"
                    class="px-4 py-2 botao_alegre">
                Cadastrar
            </button>
        </div>
    </form>
</div>

@endsection