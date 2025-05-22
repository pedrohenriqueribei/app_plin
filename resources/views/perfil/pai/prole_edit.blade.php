
@extends('perfil.layouts.base')

@section('titulo', 'Atualizar dados de filho(a)')

@section('conteudo')

<div class="max-w-3xl mx-auto mt-24 bg-white p-6 rounded shadow">
    <h1 class="titulo-1">>Atualizar Cadastro de filho(a)</h1>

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
