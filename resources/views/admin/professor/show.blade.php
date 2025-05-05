@extends('layouts.simples')

@section('titulo', 'Detalhes do professor')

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
                <h2 class="text-3xl font-bold mb-6 text-center text-cyan-700 font-[Poppins]">Detalhes do professor</h2>

                <fieldset class="w-full col-span-2 md:col-span-3 p-4 border rounded-md">
                    <div class="mt-8">
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                            <!-- Foto -->
                            @if($professor->foto)
                                <div class="mb-4 md:col-span-2 text-center">
                                    <img src="{{ asset('storage/' . $professor->foto) }}" alt="Foto do professor" class="w-40 h-40 object-cover rounded-full mx-auto shadow">
                                </div>
                            @endif

                            <h3 class="text-xl font-semibold mb-4 text-center">Dados Pessoais</h3><br>

                            <div><strong>Nome:</strong> {{ $professor->nome }}</div>
                            <div><strong>CPF:</strong> {{ $professor->cpf }}</div>
                            <div><strong>Telefone:</strong> {{ $professor->telefone }}</div>
                            <div><strong>Email:</strong> {{ $professor->email }}</div>
                            <div><strong>Data de Nascimento:</strong> {{ \Carbon\Carbon::parse($professor->data_nasc)->format('d/m/Y') }}</div>
                            <div><strong>Estado Civil:</strong> {{ $professor->estado_civil_enum }}</div>
                            <div><strong>É Membro?</strong> {{ $professor->membro ? 'Sim' : 'Não' }}</div>
                            <div><strong>Batizado?</strong> {{ $professor->batizado ? 'Sim' : 'Não' }}</div>
                            <div><strong>Obreiro?</strong> {{ $professor->obreira ? 'Sim' : 'Não' }}</div>
                            <div><strong>Líder?</strong> {{ $professor->lider ? 'Sim' : 'Não' }}</div>
                            <div><strong>Data de entrada:</strong> {{ $professor->dt_entrada ? \Carbon\Carbon::parse($professor->dt_entrada)->format('d/m/Y') : 'Não informado' }}</div>
                            <div><strong>Data de saída:</strong> {{ $professor->dt_saida ? \Carbon\Carbon::parse($professor->dt_saida)->format('d/m/Y') : 'Não informado' }}</div>
                        </div>
                    </div>
                </fieldset>

                <br><br>
                @if($professor->endereco)
                <fieldset class="w-full col-span-2 md:col-span-3 p-4 border rounded-md">
                    <div class="mt-8">
                        <h3 class="text-xl font-semibold mb-4">Endereço</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div><strong>CEP:</strong> {{ $professor->endereco->cep }}</div>
                            <div><strong>Logradouro:</strong> {{ $professor->endereco->logradouro }}</div>
                            <div><strong>Número:</strong> {{ $professor->endereco->numero }}</div>
                            <div><strong>Complemento:</strong> {{ $professor->endereco->complemento }}</div>
                            <div><strong>Bairro:</strong> {{ $professor->endereco->bairro }}</div>
                            <div><strong>Cidade:</strong> {{ $professor->endereco->cidade }}</div>
                            <div><strong>Estado:</strong> {{ $professor->endereco->estado }}</div>
                            <div><strong>País:</strong> {{ $professor->endereco->professors }}</div>
                        </div>
                    </div>
                </fieldset>
                @endif

                <div class="mt-6 flex justify-center  gap-4">
                    <a href="{{ route('admin.professor.edit', ['professor' => $professor->id]) }}" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">Editar</a>
                    <a href="{{ route('admin.professor.index') }}" class="bg-gray-300 text-gray-800 font-medium px-4 py-2 rounded hover:bg-gray-400 duration-200">Voltar</a>
                </div>
            </main>
        </div>
    </div>
</div>

@endsection
