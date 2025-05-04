@extends('layouts.simples')

@section('titulo', 'Atualizar coordenador')

@section('conteudo')

<div class="max-w-3xl mx-auto mt-24 bg-white p-6 rounded shadow">
    <h2 class="text-3xl font-bold mb-4 text-center text-cyan-700 font-[Poppins]">Atualizar cadastro de coordenador</h2>

    <form action="{{ route('admin.coordenador.update' , ['coordenador' => $coordenador]) }}" method="POST" enctype="multipart/form-data" class="">
        @csrf
        @method('PUT')

        @component('admin.coordenador._component.form_create_edit',  ['coordenador' => $coordenador])
        
        @endcomponent

        <div class="mt-6 flex justify-center">
            <button type="submit" class="bg-yellow-300 text-white text-sm font-medium font-[Poppins] hover:bg-red-500 duration-200 px-4 py-2 rounded botao_alegre">
                Atualizar
            </button>
        </div>
    </form>
</div>
@endsection


