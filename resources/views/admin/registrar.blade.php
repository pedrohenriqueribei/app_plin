@extends('layouts.simples')

@section('titulo', 'Cadastro de admin')

@section('conteudo')


<div class="max-w-3xl mx-auto mt-24 bg-white p-6 rounded shadow">
    <h1 class="titulo-1">>Cadastro de usuário Admin</h1>

    <form action="{{ route('admin.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        @component('admin._component.form_create_edit')
        
        @endcomponent

        <div class="mt-6 flex justify-center">
            <button type="submit" class="bg-yellow-300 text-white text-sm font-medium font-[Poppins] hover:bg-red-500 duration-200 px-4 py-2 rounded botao_alegre">
                Registrar admin
            </button>
        </div>
    </form>
</div>


@endsection
