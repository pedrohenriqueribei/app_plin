@extends('perfil.layouts.base')

@section('titulo', 'Cadastro de filho(a)')

@section('conteudo')

<div class="bg-green-100 text-green-800 border border-green-400 p-4 rounded-md">
    Seus filhos e filhas em boas mãos.
</div>

<div class="max-w-3xl mx-auto mt-24 bg-white p-6 rounded shadow">
    <h2 class="text-3xl font-bold mb-4 text-center text-cyan-700 font-[Poppins]">Cadastrar filho(a)</h2>

    <form action="{{ route('perfil.mae.prole.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        @component('admin.crianca._component.form_create_edit')
        
        @endcomponent

        <div class="mt-6 flex justify-center">
            <button type="submit" class="bg-yellow-300 text-white text-sm font-medium font-[Poppins] hover:bg-red-500 duration-200 px-4 py-2 rounded botao_alegre">
                Cadastrar com meu/minha filho(a)
            </button>
        </div>
    </form>
</div>


@endsection
