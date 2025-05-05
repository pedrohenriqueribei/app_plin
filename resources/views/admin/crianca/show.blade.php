@extends('layouts.simples')

@section('titulo', 'Criança')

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
    
                <h1 class="text-2xl font-bold mb-4 text-center">{{ $crianca->nome }}</h1>

                @component('admin.crianca._component.grid_show', ['crianca' => $crianca])
                @endcomponent
                
                <div class="mt-6 flex gap-4">
                    <a href="{{ route('admin.crianca.edit', $crianca) }}" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">Editar</a>
                    <a href="{{ route('admin.crianca.index') }}" class="px-4 py-2 bg-gray-300 rounded hover:bg-gray-400">Voltar</a>
                </div>

            </main>
        </div>
    </div>
</div>


@endsection