<div>
    <!-- Live as if you were to die tomorrow. Learn as if you were to live forever. - Mahatma Gandhi -->
</div>
@extends('perfil.layouts.base')

@section('titulo', 'Atualizar Culto')

@section('conteudo')

<!--Main-->
<main class="max-w-3xl mx-auto mt-24 bg-white p-6 rounded shadow ">

    @component('msg_feedback_session')
    @endcomponent

    <h2 class="text-3xl font-bold mb-4 text-center text-cyan-700 font-[Poppins]">Atualizar culto</h2>

    <form action="{{ route('perfil.coordenador.igreja.culto.update' , ['coordenador' => $coordenador, 'igreja' => $igreja, 'culto' => $culto]) }}" method="POST" enctype="multipart/form-data" class="mt-28">
        @csrf
        @method('PUT')
    
        @component('perfil.coordenador.igreja.culto._component.form_create_edit',  ['coordenador' => $coordenador, 'igreja' => $igreja, 'culto' => $culto])        
        @endcomponent
        
        <div class="mt-6 flex justify-center">
            <button type="submit" class="bg-yellow-300 text-white text-sm font-medium font-[Poppins] hover:bg-red-500 duration-200 px-4 py-2 rounded botao_alegre">
                Atualizar culto
            </button>
        </div>
        <div class="mt-6 flex gap-4">
            <a href="{{ route('perfil.coordenador.show', ['coordenador' => $coordenador]) }}" class="bg-green-400 text-black p-3 rounded hover:bg-green-500 duration-200 px-4 py-2  ">Voltar</a>
        </div>
    </form>

</main>

@endsection