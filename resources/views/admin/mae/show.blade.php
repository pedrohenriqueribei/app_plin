@extends('layouts.simples')

@section('titulo', 'Detalhes da Mãe')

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
                <h2 class="text-3xl font-bold mb-6 text-center text-cyan-700 font-[Poppins]">Detalhes da Mãe</h2>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                    <!-- Foto -->
                    @if($mae->foto)
                        <div class="mb-4 md:col-span-2 text-center">
                            <img src="{{ asset('storage/' . $mae->foto) }}" alt="Foto da Mãe" class="w-40 h-40 object-cover rounded-full mx-auto shadow">
                        </div>
                    @endif

                    <div><strong>Nome:</strong> {{ $mae->nome }}</div>
                    <div><strong>CPF:</strong> {{ $mae->cpf }}</div>
                    <div><strong>Telefone:</strong> {{ $mae->telefone }}</div>
                    <div><strong>Email:</strong> {{ $mae->email }}</div>
                    <div><strong>Data de Nascimento:</strong> {{ \Carbon\Carbon::parse($mae->data_nasc)->format('d/m/Y') }}</div>
                    <div><strong>Estado Civil:</strong> {{ $mae->estado_civil_enum }}</div>
                    <div><strong>É Membro?</strong> {{ $mae->membro ? 'Sim' : 'Não' }}</div>
                    <div><strong>Batizada?</strong> {{ $mae->batizada ? 'Sim' : 'Não' }}</div>
                    <div><strong>Obreira?</strong> {{ $mae->obreira ? 'Sim' : 'Não' }}</div>
                    <div><strong>Líder?</strong> {{ $mae->lider ? 'Sim' : 'Não' }}</div>
                    <div><strong>Membro desde:</strong> {{ $mae->membro_at ? \Carbon\Carbon::parse($mae->membro_at)->format('d/m/Y') : 'Não informado' }}</div>
                </div>

                <br>
                
                <fieldset class="w-full col-span-2 md:col-span-3 p-4 border rounded-md">
                    <legend class="text-lg font-semibold mb-2">Filhos(as)</legend>
                    <div class="mt-8">
                        @if($mae->filhos)
                            <div class="overflow-x-auto">
                                <table class="min-w-full bg-white border border-gray-300 shadow rounded-md">
                                    <thead>
                                        <tr class="bg-gray-100 text-left">
                                            <th class="py-2 px-4 border-b"></th>
                                            <th class="py-2 px-4 border-b">Nome</th>
                                            <th class="py-2 px-4 border-b">Sexo</th>
                                            <th class="py-2 px-4 border-b">Idade</th>
                                            <th class="py-2 px-4 border-b">Ações</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($filhos as $filho)
                                            <tr class="hover:bg-gray-100">
                                                <td class="py-2 px-4 border-b">
                                                    @if($filho->foto)
                                                        <div class="w-24 h-24 overflow-hidden rounded-md shadow-sm transition-transform duration-300 ease-in-out hover:scale-105 hover:brightness-110">
                                                            <img src="{{ asset('storage/' . $filho->foto) }}" alt="Foto da criança" class="w-full h-full object-cover">
                                                        </div>
                                                    @endif
                                                </td>
                                                <td class="py-2 px-4 border-b">{{ $filho->nome }}</td>
                                
                                                <td class="py-2 px-4 border-b">{{ $filho->sexo_enum }}</td>
                                                <td class="py-2 px-4 border-b">{{ $filho->getIdade() }} anos</td>
                                                <td class="py-2 px-4 border-b">
                                                    
                                                    <a href="{{ route('admin.crianca.show', $filho->id) }}" class="text-blue-600 hover:underline">Ver</a>
                                                    <a href="{{ route('admin.crianca.edit', $filho->id) }}" class="ml-2 text-yellow-600 hover:underline">Editar</a>
                                                    
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="7" class="py-4 text-center text-gray-500">Nenhuma criança cadastrada.</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        @else
                            Nenhum(a) filho(a) cadastrado(a)
                        @endif
                    </div>
                </fieldset>

                <br>
                
                @if($mae->endereco)
                <div class="mt-8">
                    <h3 class="text-xl font-semibold mb-4">Endereço</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div><strong>CEP:</strong> {{ $mae->endereco->cep }}</div>
                        <div><strong>Logradouro:</strong> {{ $mae->endereco->logradouro }}</div>
                        <div><strong>Número:</strong> {{ $mae->endereco->numero }}</div>
                        <div><strong>Complemento:</strong> {{ $mae->endereco->complemento }}</div>
                        <div><strong>Bairro:</strong> {{ $mae->endereco->bairro }}</div>
                        <div><strong>Cidade:</strong> {{ $mae->endereco->cidade }}</div>
                        <div><strong>Estado:</strong> {{ $mae->endereco->estado }}</div>
                        <div><strong>País:</strong> {{ $mae->endereco->pais }}</div>
                    </div>
                </div>
                @endif

                <div class="mt-6 flex justify-center  gap-4">
                    <a href="{{ route('admin.mae.edit', $mae) }}" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">Editar</a>
                    <a href="{{ route('admin.mae.index') }}" class="bg-gray-300 text-gray-800 font-medium px-4 py-2 rounded hover:bg-gray-400 duration-200">Voltar</a>
                </div>
            </main>
        </div>
    </div>
</div>

@endsection
