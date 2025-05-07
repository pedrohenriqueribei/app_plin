<div>
    <!-- Let all your things have their places; let each part of your business have its time. - Benjamin Franklin -->
</div>


@extends('perfil.layouts.base')

@section('titulo', 'Editar Coordenador')

@section('conteudo')

<!--Main-->
<main class="bg-white-300 flex-1 p-3 overflow-hidden bg-white m-3 rounded shadow">

    @component('msg_feedback_session')
    @endcomponent
    <h2 class="text-3xl font-bold mb-4 text-center text-cyan-700 font-[Poppins] mt-28">Atualizar cadastro de coordenador</h2>

    <form action="{{ route('perfil.coordenador.update' , ['coordenador' => $coordenador]) }}" method="POST" enctype="multipart/form-data" class="mt-28">
        @csrf
        @method('PUT')
    
        @component('perfil.coordenador._component.form_edit',  ['coordenador' => $coordenador, 'igrejas' => $igrejas])        
        @endcomponent
        </div>
        <div class="mt-6 flex justify-center">
            <button type="submit" class="bg-yellow-300 text-white text-sm font-medium font-[Poppins] hover:bg-red-500 duration-200 px-4 py-2 rounded botao_alegre">
                Atualizar
            </button>
            
        </div>
        <div class="mt-6 flex gap-4">
            <a href="{{ route('perfil.coordenador.show', ['coordenador' => $coordenador]) }}" class="bg-green-400 text-black p-3 rounded hover:bg-green-500 duration-200 px-4 py-2  ">Voltar</a>
        </div>
    </form>

</main>

@endsection