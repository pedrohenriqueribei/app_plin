@extends('perfil.layouts.base')

@section('titulo', 'Perfil Pessoal')

@section('conteudo')

<div class="max-w-3xl mx-auto mt-24 bg-white p-6 rounded shadow ">

    @component('msg_feedback_session')
    @endcomponent
    
    <h2 class="titulo-1">Perfil de {{ $pai->nome }} </h2>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

        <!-- Foto -->
        @if($pai->foto)
            <div class="mb-4 md:col-span-2 text-center">
                <img src="{{ asset('storage/' . $pai->foto) }}" alt="Foto da Mãe" class="w-40 h-40 object-cover  mx-auto shadow">
            </div>
        @endif

        <div><strong>Nome:</strong> {{ $pai->nome }}</div>
        <div><strong>CPF:</strong> {{ $pai->cpf }}</div>
        <div><strong>Telefone:</strong> {{ $pai->telefone }}</div>
        <div><strong>Email:</strong> {{ $pai->email }}</div>
        <div><strong>Data de Nascimento:</strong> {{ $pai->dt_nascimento_formatado }}</div>
        <div><strong>Estado Civil:</strong> {{ $pai->estado_civil_enum }}</div>
        <div><strong>É Membro?</strong> {{ $pai->membro ? 'Sim' : 'Não' }}</div>
        <div><strong>Batizada?</strong> {{ $pai->batizada ? 'Sim' : 'Não' }}</div>
        <div><strong>Obreira?</strong> {{ $pai->obreira ? 'Sim' : 'Não' }}</div>
        <div><strong>Líder?</strong> {{ $pai->lider ? 'Sim' : 'Não' }}</div>
        <div><strong>Membro desde:</strong> {{ $pai->membro_at ? $pai->membro_at_formatado : 'Não informado' }}</div>
    </div>

    <br>

    <!-- Filhos -->
    <fieldset class="w-full col-span-2 md:col-span-3 p-4 border rounded-md">
        <legend class="text-lg font-semibold mb-2">Filhos(as)</legend>
        <div class="mt-8">
            @if($pai->filhos())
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
                            @forelse ($pai->filhos as $filho)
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
                                    <td class="py-2 px-4 border-b">{{ $filho->idade }} anos</td>
                                    <td class="py-2 px-4 border-b">
                                            
                                            <a href="{{ route('perfil.pai.prole.show', ['crianca' => $filho->id]) }}" class="text-blue-600 hover:underline">Ver</a>
                                            <a href="{{ route('perfil.pai.prole.edit', ['crianca' => $filho->id]) }}" class="ml-2 text-yellow-600 hover:underline">Editar</a>                                        
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="py-4 text-center text-gray-500">Nenhuma filho cadastrado.</td>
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

    <!-- Vincular Filhos -->
    <fieldset class="w-full col-span-2 md:col-span-3 p-4 border rounded-md">
        <legend class="text-lg font-semibold mb-2">Cadastrar filho(a)</legend>
        <div class="text-right">
                <a href="{{  route('perfil.pai.prole.create') }}" class="botao_alegre p-1">Cadastrar filho(a)</a>
            </div>
        <div class="mt-8">
            <h4 class="text-xl font-semibold mb-4">Vincular filhos</h4>
        </div>
    
        <form action="{{ route('perfil.pai.prole') }}" method="post" class="flex items-center">
        
            @csrf
            @method('PATCH')
            <div class="mb-0 mr-4 flex-grow">
                <label for="nome" class="block text-sm font-medium text-gray-700">Nome Completo da Criança</label>
                <input type="text" name="nome" id="nome" value="{{ $crianca->nome ?? old('nome') }}"
                       class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500"/>
                <span class="text-yellow-600">{{ $errors->has('nome') ? $errors->first('nome') : '' }}</span>
            </div>
    
            <input type="hidden" name="pai_id" value="{{ $pai->id }}">
            
            <div class="mt-7 md:mt-0 md:pt-5">
                <button type="submit"
                        class="px-4 py-2 rounded-md bg-green-400 text-white font-bold hover:bg-green-600 duration-700">
                    Buscar
                </button>
            </div>
        </form>
    </fieldset>

    <br>

    <!-- Inscrição em eventos-->
    <fieldset class="w-full col-span-2 md:col-span-3 p-4 border rounded-md">
        <legend class="text-lg font-semibold mb-2">Inscrição em eventos</legend>
        <div class="overflow-x-auto">
            <table class="min-w-full bg-white border border-gray-300 shadow rounded-md">
                <thead>
                    <tr class="bg-gray-100 text-left">
                        <th class="py-2 px-4 border-b">Filho(a)</th>
                        <th class="py-2 px-4 border-b">Evento</th>
                        <th class="py-2 px-4 border-b">Classe</th>
                        <th class="py-2 px-4 border-b">Data</th>
                        <th class="py-2 px-4 border-b">Valor</th>
                        <th class="py-2 px-4 border-b">Status</th>
                        <th class="py-2 px-4 border-b">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pai->inscricoes as $inscricao)
                        <tr>
                            <td colspan="7"><p class="text-sm text-sky-600 text-center">{{ $inscricao->igreja->nome ?? '-' }}</p></td>
                        </tr>
                        <tr class="hover:bg-gray-100">

                            <td class="py-2 px-4 border-b">{{ $inscricao->crianca->nome }}</td>
                            <td class="py-2 px-4 border-b">{{ $inscricao->evento->nome }}</td>
                            <td class="py-2 px-4 border-b">{{ $inscricao->classe->nome }}</td>
                            <td class="py-2 px-4 border-b">{{ $inscricao->evento->dtInicioFormatado }}</td>
                            <td class="py-2 px-4 border-b">{{ $inscricao->evento->taxa_inscricao_formatado }}</td>
                            <td class="py-2 px-4 border-b">{{ $inscricao->status_pagamento_label }}</td>
                            <td class="py-2 px-4 border-b">
                                <a href="{{ route('perfil.pai.inscricao.show', ['pai' => $pai, 'igreja' => $inscricao->igreja, 'evento' => $inscricao->evento]) }}" class="link">Ver inscrição</a>
                                <a href="{{ route('perfil.pai.inscricao.anexar.comprovante.form', ['pai' => $pai, 'igreja' => $inscricao->igreja, 'evento' => $inscricao->evento, 'inscricao' => $inscricao]) }}" class="link-yellow">Enviar Comprovante</a>
                                
                                <form action="{{ route('perfil.pai.inscricao.cancelar', ['pai' => $pai, 'igreja' => $inscricao->igreja, 'evento' => $inscricao->evento, 'inscricao' => $inscricao]) }}" method="post" >
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="link-red">Cancelar</button>
                                </form>
                                
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-4 text-center text-gray-500">Nenhuma inscrição exibida.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </fieldset>

    <br>
    <!-- Últimos check-ins de Filhos -->
    <fieldset class="w-full col-span-2 md:col-span-3 p-4 border rounded-md">
        <legend class="text-lg font-semibold mb-2">Meus últimos check-ins realizados</legend>

        <div class="overflow-x-auto">
            <table class="min-w-full bg-white border border-gray-300 shadow rounded-md">
                <thead>
                    <tr class="bg-gray-100 text-left">
                        <th class="py-2 px-4 border-b">Filho(a)</th>
                        <th class="py-2 px-4 border-b">Igreja</th>
                        <th class="py-2 px-4 border-b">Atividade</th>
                        <th class="py-2 px-4 border-b">Classe</th>
                        <th class="py-2 px-4 border-b">Professor</th>
                        <th class="py-2 px-4 border-b">Data</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pai->checkIns as $checkin)
                        <tr class="hover:bg-gray-100">
                            <td class="py-2 px-4 border-b">
                                {{ $checkin->crianca->nome }}
                            </td>

                            <td class="py-2 px-4 border-b">
                                {{ $checkin->igreja->nome }}
                            </td>

                            <td class="py-2 px-4 border-b">
                                {{ $checkin->culto->nome ?? $checkin->evento->nome }}
                            </td>

                            <td class="py-2 px-4 border-b">
                                {{ $checkin->classe->nome ?? '-' }}
                            </td>

                            <td class="py-2 px-4 border-b">
                                {{ $checkin->professor->nome ?? '-' }}
                            </td>

                            <td class="py-2 px-4 border-b">
                                {{ $checkin->created_at_formatado }}
                            </td>
                        </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="py-4 text-center text-gray-500">Nenhum check-in realizado.</td>
                            </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </fieldset>
    
    <br>
    
    @if($pai->endereco)
    <div class="mt-8">
        <h3 class="text-xl font-semibold mb-4">Endereço</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div><strong>CEP:</strong> {{ $pai->endereco->cep }}</div>
            <div><strong>Logradouro:</strong> {{ $pai->endereco->logradouro }}</div>
            <div><strong>Número:</strong> {{ $pai->endereco->numero }}</div>
            <div><strong>Complemento:</strong> {{ $pai->endereco->complemento }}</div>
            <div><strong>Bairro:</strong> {{ $pai->endereco->bairro }}</div>
            <div><strong>Cidade:</strong> {{ $pai->endereco->cidade }}</div>
            <div><strong>Estado:</strong> {{ $pai->endereco->estado }}</div>
            <div><strong>País:</strong> {{ $pai->endereco->pais }}</div>
        </div>
    </div>
    @endif

    <div class="mt-6 flex justify-center  gap-4">

        <a href="{{ route('perfil.pai.form.password', ['pai' => $pai]) }}" class="botao_laranja">Alterar senha</a>

        <a href="{{ route('perfil.pai.edit', ['pai' => $pai]) }}" class="botao_amarelo">Editar</a>

        <form action="{{ route('perfil.pai.destroy', ['pai' => $pai]) }}" method="POST" class="inline content-center">
            @csrf
            @method('DELETE')
            <button type="submit" class="botao_vermelho" onclick="return confirm('Tem certeza que deseja excluir?')">Excluir minha conta</button>
        </form>
    </div>
</div>

@endsection
