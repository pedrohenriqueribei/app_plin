@extends('layouts.simples')

@section('titulo')
    Atualizar Criança: {{ $crianca->nome }}
@endsection

@section('conteudo')

<div class="max-w-4xl mx-auto p-6 bg-white rounded-xl shadow-md mb-2">
    <h2 class="text-2xl font-semibold mb-4 text-center">Atualizar dados de: {{ $crianca->nome }}</h2>

    <form action="{{ route('crianca.update', $crianca->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        @component('crianca._component.form_create_edit', ['crianca' => $crianca])
         @endcomponent

        <div class="mt-6 text-center">
            <button type="submit"
                    class="px-4 py-2 botao_alegre">
                Atualizar
            </button>
        </div>
    </form>
</div>

@endsection