@extends('layouts.admin')

@section('titulo', 'Cadastrar Criança')

@section('conteudo')

<div class="mx-auto bg-grey-400 mt-24">

    <!--Screen-->
    <div class="min-h-screen flex flex-col">
        
        <div class="flex flex-1">
            
            <!--Main-->
            <main class="bg-white-300 flex-1 p-3 overflow-hidden bg-white m-3 rounded shadow ">
                
                <h2 class="text-2xl font-semibold mb-4 text-center">Cadastrar Criança</h2>

                <form action="{{ route('admin.crianca.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    @component('admin.crianca._component.form_create_edit')
                    @endcomponent

                    <div class="mt-6 text-center">
                        <button type="submit"
                                class="px-4 py-2 botao_alegre">
                            Cadastrar
                        </button>
                    </div>
                </form>
            </main>
        </div>
    </div>
</div>

@endsection