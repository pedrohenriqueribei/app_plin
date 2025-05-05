@extends('layouts.simples')

@section('titulo', 'Classe de Alunos')

@section('conteudo')

<div class="mx-auto bg-grey-400 mt-28">

    <!--Screen-->
    <div class="min-h-screen flex flex-col">
        
        <div class="flex flex-1">
            
            @component('admin._component._menu.barra_lateral')
            @endcomponent
            
            <!--Main-->
            <main class="bg-white-300 flex-1 p-3 overflow-hidden bg-white m-3 rounded shadow ">
                @component('msg_feedback_session')
                @endcomponent

                <h1 class="text-3xl font-bold mb-4 text-center text-cyan-700 font-[Poppins]">Criar Classes de Alunos</h1>

                <form action="{{ route('admin.classe-aluno.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    @include('admin.classe-aluno.partials.form', [
                        'classeAluno' => $classeAluno,
                        'method' => 'POST'
                    ])

                    <div class="mt-6 flex justify-center">
                        <button type="submit" class="bg-yellow-300 text-white text-sm font-medium font-[Poppins] hover:bg-red-500 duration-200 px-4 py-2 rounded botao_alegre">
                            Salvar
                        </button>
                    </div>
                </form>
            </main>
        </div>
    </div>
</div>
@endsection
