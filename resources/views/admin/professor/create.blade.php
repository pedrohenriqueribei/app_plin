@extends('layouts.simples')

@section('titulo', 'Cadastrar professor')

@section('conteudo')

@php
    use App\Enums\Sexo;
    $sexoSelecionado = old('sexo', $professor->sexo ?? '');
@endphp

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
                <h1 class="titulo-1">Cadastro de Novo professor</h1>

                <form action="{{ route('admin.professor.store') }}" method="POST" enctype="multipart/form-data" class="">
                    @csrf

                    @component('admin.professor._component.form_create_edit', ['igrejas' => $igrejas])
                    
                    @endcomponent

                    <div class="mt-6 flex justify-center">
                        <button type="submit" class="bg-yellow-300 text-white text-sm font-medium font-[Poppins] hover:bg-red-500 duration-200 px-4 py-2 rounded botao_alegre">
                            Cadastrar
                        </button>
                    </div>
                </form>
            </main>
        </div>
    </div>
</div>
@endsection


