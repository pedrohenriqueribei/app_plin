<div>
    <!-- You must be the change you wish to see in the world. - Mahatma Gandhi -->
</div>

@extends('perfil.layouts.base')

@section('titulo', 'Atualizar Professor')

@section('conteudo')

<!--Main-->
<main class="max-w-3xl mx-auto mt-24 bg-white p-6 rounded shadow ">

    @component('msg_feedback_session')
    @endcomponent
    <h2 class="text-3xl font-bold mb-4 text-center text-cyan-700 font-[Poppins]">Atualizar o professor: {{ $professor->nome }}</h2>

    <form action="{{ route('perfil.coordenador.professor.update' , [$coordenador, $professor, 'igrejas' => $igrejas]) }}" method="POST" enctype="multipart/form-data" class="mt-28">
        @csrf
        @method('PATCH')
    
        @component('perfil.coordenador.professor._component.form_create_edit',  ['coordenador' => $coordenador, 'professor' => $professor, 'igrejas' => $igrejas, 'classeAlunos' => $classeAlunos])        
        @endcomponent
        
        <div class="mt-6 flex justify-center">
            <button type="submit" class="bg-yellow-300 text-white text-sm font-medium font-[Poppins] hover:bg-red-500 duration-200 px-4 py-2 rounded botao_alegre">
                Atualizar professor
            </button>
            
        </div>
        <div class="mt-6 flex gap-4">
            <a href="{{ route('perfil.coordenador.show', ['coordenador' => $coordenador]) }}" class="bg-green-400 text-black p-3 rounded hover:bg-green-500 duration-200 px-4 py-2  ">Voltar</a>
        </div>
    </form>

</main>

@endsection