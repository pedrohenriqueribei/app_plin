@extends('layouts.simples')

@section('titulo', 'Classe de Alunos')

@section('conteudo')

<div class="mx-auto bg-grey-400 mt-24">

    <!--Screen-->
    <div class="min-h-screen flex flex-col">
        
        <div class="flex flex-1">
            
            @component('admin._component._menu.barra_lateral')
            @endcomponent
            
            <!--Main-->
            <main class="bg-white-300 flex-1 p-3 overflow-hidden bg-white m-3 rounded shadow ">
                @component('msg_feedback_session')
                @endcomponent
                <h1 class="titulo-1">>Atualizar cadastro de coordenador</h1>

                <form action="{{ route('admin.coordenador.update' , ['coordenador' => $coordenador]) }}" method="POST" enctype="multipart/form-data" class="">
                    @csrf
                    @method('PUT')

                    @component('admin.coordenador._component.form_create_edit',  ['coordenador' => $coordenador, 'igrejas' => $igrejas])
                    
                    @endcomponent

                    <div class="mt-6 flex justify-center">
                        <button type="submit" class="bg-yellow-300 text-white text-sm font-medium font-[Poppins] hover:bg-red-500 duration-200 px-4 py-2 rounded botao_alegre">
                            Atualizar
                        </button>
                    </div>
                </form>
            </main>
        </div>
    </div>
</div>
@endsection


