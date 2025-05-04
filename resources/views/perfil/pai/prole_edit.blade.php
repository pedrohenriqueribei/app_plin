
@extends('perfil.layouts.base')

@section('titulo', 'Atualizar dados de filho(a)')

@section('conteudo')

<div class="max-w-3xl mx-auto mt-24 bg-white p-6 rounded shadow">
    <h2 class="text-3xl font-bold mb-4 text-center text-cyan-700 font-[Poppins]">Atualizar Cadastro de filho(a)</h2>

    <form action="{{ route('perfil.pai.prole.update', ['crianca' => $crianca]) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        @component('admin.crianca._component.form_create_edit', ['crianca' => $crianca])
        
        @endcomponent

        <div class="mt-6 flex justify-center">
            <button type="submit" class="bg-yellow-300 text-white text-sm font-medium font-[Poppins] hover:bg-red-500 duration-200 px-4 py-2 rounded botao_alegre">
                Atualizar dados do(a) meu/minha filho(a)
            </button>
        </div>
    </form>
</div>


@endsection
