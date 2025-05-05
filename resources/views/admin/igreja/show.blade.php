@extends('layouts.simples')

@section('titulo', 'Igreja')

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
                <h2 class="text-3xl font-bold mb-6 text-center text-cyan-700 font-[Poppins]">Detalhes da igreja</h2>

                <fieldset class="w-full col-span-2 md:col-span-3 p-4 border rounded-md">
                    <div class="mt-8">
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                            <!-- logo -->
                            @if($igreja->logo)
                                <div class="mb-4 md:col-span-2 text-center">
                                    <img src="{{ asset('storage/' . $igreja->logo) }}" alt="logo da igreja" class="w-40 h-40 object-cover rounded-full mx-auto shadow">
                                </div>
                            @endif

                            <h3 class="text-xl font-semibold mb-4 text-center">Dados Pessoais</h3><br>

                            <div><strong>Nome:</strong> {{ $igreja->nome }}</div>
                            <div><strong>CNPJ:</strong> {{ $igreja->cnpj }}</div>
                            <div><strong>Razão Social:</strong> {{ $igreja->razao_social }}</div>
                            <div><strong>Telefone:</strong> {{ $igreja->telefone }}</div>
                            <div><strong>Tipo:</strong> {{ $igreja->tipo_formatado }} </div>
                            <div><strong>Ativo:</strong> {{ $igreja->ativo == 0 ? 'Inativa' : 'Ativa'}} </div>
                            
                        </div>
                    </div>
                </fieldset>

                <br><br>
                @if($igreja->endereco)
                <fieldset class="w-full col-span-2 md:col-span-3 p-4 border rounded-md">
                    <div class="mt-8">
                        <h3 class="text-xl font-semibold mb-4">Endereço</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div><strong>CEP:</strong> {{ $igreja->endereco->cep }}</div>
                            <div><strong>Logradouro:</strong> {{ $igreja->endereco->logradouro }}</div>
                            <div><strong>Número:</strong> {{ $igreja->endereco->numero }}</div>
                            <div><strong>Complemento:</strong> {{ $igreja->endereco->complemento }}</div>
                            <div><strong>Bairro:</strong> {{ $igreja->endereco->bairro }}</div>
                            <div><strong>Cidade:</strong> {{ $igreja->endereco->cidade }}</div>
                            <div><strong>Estado:</strong> {{ $igreja->endereco->estado }}</div>
                            <div><strong>País:</strong> {{ $igreja->endereco->igrejas }}</div>
                        </div>
                    </div>
                </fieldset>
                @endif

                <div class="mt-6 flex justify-center  gap-4">
                    <a href="{{ route('admin.igreja.edit', ['igreja' => $igreja->id]) }}" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">Editar</a>
                    <a href="{{ route('admin.igreja.index') }}" class="bg-gray-300 text-gray-800 font-medium px-4 py-2 rounded hover:bg-gray-400 duration-200">Voltar</a>
                </div>
            </main>
        </div>
    </div>
</div>

@endsection
