@extends('perfil.layouts.base')

@section('titulo', 'Editar Evento')

@section('conteudo')

<!--Main-->
<main class="max-w-3xl mx-auto mt-24 bg-white p-6 rounded shadow ">

    @component('msg_feedback_session')
    @endcomponent

    <h1 class="titulo-1">Editar evento</h1>

    <form action="{{ route('perfil.coordenador.igreja.evento.update' , ['coordenador' => $coordenador, 'igreja' => $igreja, 'evento' => $evento]) }}" method="POST" enctype="multipart/form-data" class="mt-28">
        @csrf
        @method('PUT')
    
        @component('perfil.coordenador.igreja.evento._component.form_create_edit',  ['coordenador' => $coordenador, 'igreja' => $igreja, 'evento' => $evento])        
        @endcomponent
        
        <div class="mt-6 flex justify-center">
            <button type="submit" class="bg-yellow-300 text-white text-sm font-medium font-[Poppins] hover:bg-red-500 duration-200 px-4 py-2 rounded botao_alegre">
                Atualizar Evento
            </button>
        </div>
        <div class="mt-6 flex gap-4">
            <a href="{{ route('perfil.coordenador.show', ['coordenador' => $coordenador]) }}" class="bg-green-400 text-black p-3 rounded hover:bg-green-500 duration-200 px-4 py-2  ">Voltar</a>
        </div>
    </form>

</main>

@endsection