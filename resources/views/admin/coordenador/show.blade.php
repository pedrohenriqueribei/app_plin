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
                

                <fieldset class="w-full col-span-2 md:col-span-3 p-4 border rounded-md">
                    <legend class="text-lg font-semibold mb-2">Detalhes do coordenador</legend>
                    <div class="mt-8">
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                            <!-- Foto -->
                            @if($coordenador->foto)
                                <div class="mb-4 md:col-span-2 text-center">
                                    <img src="{{ asset('storage/' . $coordenador->foto) }}" alt="Foto do coordenador" class="w-40 h-40 object-cover  mx-auto shadow">
                                </div>
                            @endif

                            <h3 class="text-xl font-semibold mb-4 text-center">Dados Pessoais</h3><br>

                            <div><strong>Nome:</strong> {{ $coordenador->nome }}</div>
                            <div><strong>CPF:</strong> {{ $coordenador->cpf }}</div>
                            <div><strong>Telefone:</strong> {{ $coordenador->telefone }}</div>
                            <div><strong>Email:</strong> {{ $coordenador->email }}</div>
                            <div><strong>Função:</strong> {{ $coordenador->funcao }}</div>
                            <div><strong>Data de Nascimento:</strong> {{ $coordenador->dt_nascimento_formatado }}</div>
                            <div><strong>Estado Civil:</strong> {{ $coordenador->estado_civil_enum }}</div>
                            <div><strong>Igreja: </strong> {{ $coordenador->igreja->nome ?? '' }} </div>
                        </div>
                    </div>
                </fieldset>

                <br><br>
                @if($coordenador->endereco)
                <fieldset class="w-full col-span-2 md:col-span-3 p-4 border rounded-md">
                    <legend class="text-lg font-semibold mb-2">Endereço</legend>
                    <div class="mt-8">
                        <h3 class="text-xl font-semibold mb-4">Endereço</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div><strong>CEP:</strong> {{ $coordenador->endereco->cep }}</div>
                            <div><strong>Logradouro:</strong> {{ $coordenador->endereco->logradouro }}</div>
                            <div><strong>Número:</strong> {{ $coordenador->endereco->numero }}</div>
                            <div><strong>Complemento:</strong> {{ $coordenador->endereco->complemento }}</div>
                            <div><strong>Bairro:</strong> {{ $coordenador->endereco->bairro }}</div>
                            <div><strong>Cidade:</strong> {{ $coordenador->endereco->cidade }}</div>
                            <div><strong>Estado:</strong> {{ $coordenador->endereco->estado }}</div>
                            <div><strong>País:</strong> {{ $coordenador->endereco->coordenadors }}</div>
                        </div>
                    </div>
                </fieldset>
                @endif

                <div class="mt-6 flex justify-center  gap-4">
                    <a href="{{ route('admin.coordenador.edit', ['coordenador' => $coordenador]) }}" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">Editar</a>
                    <a href="{{ route('admin.coordenador.index') }}" class="bg-gray-300 text-gray-800 font-medium px-4 py-2 rounded hover:bg-gray-400 duration-200">Voltar</a>
                </div>
            </main>
        </div>
    </div>
</div>

@endsection
