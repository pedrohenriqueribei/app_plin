<div>
    <!-- Because you are alive, everything is possible. - Thich Nhat Hanh -->
</div>


@extends('perfil.layouts.base')

@section('titulo', 'Painel da igreja')

@section('conteudo')

<div class="max-w-3xl mx-auto mt-24 bg-white p-6 rounded shadow ">

    @component('msg_feedback_session')
    @endcomponent
    
    <fieldset class="w-full col-span-2 md:col-span-3 p-4 border rounded-md">
        <div class="mt-8">
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                <!-- LOGO -->
                @if($igreja->logo)
                    <div class="mb-4 md:col-span-2 text-center">
                        <img src="{{ asset('storage/' . $igreja->logo) }}" alt="logo da igreja" class="w-40 h-40 object-cover  mx-auto shadow">
                    </div>
                @endif

                <div><strong>Nome:</strong> {{ $igreja->nome }}</div>
                <div><strong>CNPJ:</strong> {{ $igreja->cnpj }}</div>
                <div><strong>Razão Social:</strong> {{ $igreja->razao_social }}</div>
                <div><strong>Telefone:</strong> {{ $igreja->telefone }}</div>
                <div><strong>Tipo:</strong> {{ $igreja->tipo_formatado }} </div>
                <div><strong>Ativo:</strong> {{ $igreja->ativo == 0 ? 'Inativa' : 'Ativa'}} </div>
                
            </div>
        </div>
    </fieldset>

    <br>
    <fieldset class="w-full col-span-2 md:col-span-3 p-4 mt-4 border rounded-md">
        <legend class="text-lg font-semibold mb-2">Menu</legend>

        <a href="{{ route('perfil.coordenador.igreja.checkins.hoje', ['coordenador' => $coordenador, 'igreja' => $igreja] ) }}" class="botao_verde">Check-ins de Hoje</a>

        <a href="{{ route('perfil.coordenador.igreja.calendario.index', ['coordenador' => $coordenador, 'igreja' => $igreja]) }}" class="botao_azul">Calendário</a>

        <a href="{{ route('perfil.coordenador.igreja.escala.index', ['coordenador' => $coordenador, 'igreja' => $igreja]) }}" class="botao_vermelho">Escala</a>
    </fieldset>
    <br>

    <!-- PASTORES -->
    <fieldset class="w-full col-span-2 md:col-span-3 p-4 border rounded-md">
        <legend class="text-lg font-semibold mb-2">Pastores</legend>
        <div class="mt-8">
            @if($igreja->pastores)
                <div class="overflow-x-auto">
                    <table class="min-w-full bg-white border border-gray-300 shadow rounded-md">
                        <thead>
                            <tr class="bg-gray-100 text-left">
                                <th class="py-2 px-4 border-b"></th>
                                <th class="py-2 px-4 border-b">Pastor</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($igreja->pastores as $pastor)
                                <tr class="hover:bg-gray-100">
                                    <td class="py-2 px-4 border-b">
                                        @if($pastor->foto)
                                            <div class="w-24 h-24 overflow-hidden rounded-md shadow-sm transition-transform duration-300 ease-in-out hover:scale-105 hover:brightness-110">
                                                <img src="{{ asset('storage/' . $pastor->foto) }}" alt="Foto do pastor" class="w-full h-full object-cover">
                                            </div>
                                        @endif
                                    </td>
                                    <td class="py-2 px-4 border-b">{{ $pastor->nome }}</td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="7" class="py-4 text-center text-gray-500">Nenhum pastor cadastrado.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </fieldset>

    <br>

    <!-- COORDENADORES -->
    <fieldset class="w-full col-span-2 md:col-span-3 p-4 border rounded-md">
        <legend class="text-lg font-semibold mb-2">Coordenadores de Ensino</legend>
        <div class="mt-8">
            
            @if($igreja->coordenadores)
                <div class="overflow-x-auto">
                    <table class="min-w-full bg-white border border-gray-300 shadow rounded-md">
                        <thead>
                            <tr class="bg-gray-100 text-left">
                                <th class="py-2 px-4 border-b"></th>
                                <th class="py-2 px-4 border-b">Coordenador</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($igreja->coordenadores as $coordenador)
                                <tr class="hover:bg-gray-100">
                                    <td class="py-2 px-4 border-b">
                                        @if($coordenador->foto)
                                            <div class="w-16 h-16 overflow-hidden rounded-md shadow-sm transition-transform duration-300 ease-in-out hover:scale-105 hover:brightness-110">
                                                <img src="{{ asset('storage/' . $coordenador->foto) }}" alt="Foto do coordenador" class="w-full h-full object-cover">
                                            </div>
                                        @endif
                                    </td>
                                    <td class="py-2 px-4 border-b">{{ $coordenador->nome }}</td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="7" class="py-4 text-center text-gray-500">Nenhum coordenador cadastrado.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </fieldset>

    <br>

    <!-- CLASSES (TURMAS) -->
    <fieldset class="w-full col-span-2 md:col-span-3 p-4 border rounded-md">
        <legend class="text-lg font-semibold mb-2">Classes de ensino - Turmas</legend>
        <div class="mt-8">
            @if($igreja->classeAlunos)
                <div class="overflow-x-auto">
                    <table class="min-w-full bg-white border border-gray-300 shadow rounded-md">
                        <thead>
                            <tr class="bg-gray-100 text-left">
                                <th class="py-2 px-4 border-b"></th>
                                <th class="py-2 px-4 border-b">Turmas</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($igreja->classeAlunos as $turma)
                                <tr class="hover:bg-gray-100">
                                    <td class="py-2 px-4 border-b">
                                        @if($turma->foto)
                                            <div class="w-16 h-16 overflow-hidden rounded-md shadow-sm transition-transform duration-300 ease-in-out hover:scale-105 hover:brightness-110">
                                                <img src="{{ asset('storage/' . $turma->foto) }}" alt="Foto da classe" class="w-full h-full object-cover">
                                            </div>
                                        @endif
                                    </td>
                                    <td class="py-2 px-4 border-b">
                                        <a href="{{ route('perfil.coordenador.igreja.classe.show', ['coordenador' => $coordenador, 'classeAluno' => $turma , 'igreja' => $igreja]) }}" class="link-blue">
                                            {{ $turma->nome }}
                                        </a>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="7" class="py-4 text-center text-gray-500">Nenhuma turma cadastrada para esta igreja.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </fieldset>

    <br>

    <!-- PROFESSORES -->
    <fieldset class="w-full col-span-2 md:col-span-3 p-4 border rounded-md">
        <legend class="text-lg font-semibold mb-2">Professores</legend>
        <div class="mt-8">
            @if($igreja->professores)
                <div class="overflow-x-auto">
                    <table class="min-w-full bg-white border border-gray-300 shadow rounded-md">
                        <thead>
                            <tr class="bg-gray-100 text-left">
                                <th class="py-2 px-4 border-b"></th>
                                <th class="py-2 px-4 border-b">Professores</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($igreja->professores as $professor)
                                <tr class="hover:bg-gray-100">
                                    <td class="py-2 px-4 border-b">
                                        @if($professor->foto)
                                            <div class="w-16 h-16 overflow-hidden rounded-md shadow-sm transition-transform duration-300 ease-in-out hover:scale-105 hover:brightness-110">
                                                <img src="{{ asset('storage/' . $professor->foto) }}" alt="Foto do professor" class="w-full h-full object-cover">
                                            </div>
                                        @endif
                                    </td>
                                    <td class="py-2 px-4 border-b">
                                        <a href="{{ route('perfil.coordenador.professor.show',[$coordenador, $professor]) }}"  class="link-yellow">
                                            {{ $professor->nome }}
                                        </a>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="7" class="py-4 text-center text-gray-500">Nenhum professor cadastrado.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </fieldset>

    <br>

    <!-- CULTOS DA IGREJA -->
    <fieldset class="w-full col-span-2 md:col-span-3 p-4 border rounded-md">
        <legend class="text-lg font-semibold mb-2">Cultos</legend>
        <div class="mt-8">
            <div class="flex justify-end">
                <a href="{{ route('perfil.coordenador.igreja.culto.create', ['coordenador' => $coordenador, 'igreja' => $igreja]) }}" class="botao_verde mb-2">Cadastrar Culto</a>
            </div>

            <div class="overflow-x-auto mt-3">
                <table class="min-w-full bg-white border border-gray-300 shadow rounded-md">
                    <thead>
                        <tr class="bg-gray-100 text-left">
                            <th class="py-2 px-4 border-b"></th>
                            <th class="py-2 px-4 border-b">Nome</th>
                            <th class="py-2 px-4 border-b">Dia da Semana</th>
                            <th class="py-2 px-4 border-b">Hora Início</th>
                            <th class="py-2 px-4 border-b">Hora Término</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($igreja->cultos as $culto)
                            <tr class="hover:bg-gray-100">
                                <td class="py-2 px-4 border-b">
                                    @if($culto->banner)
                                        <div class="w-16 h-16 overflow-hidden rounded-md shadow-sm transition-transform duration-300 ease-in-out hover:scale-105 hover:brightness-110">
                                            <img src="{{ asset('storage/' . $culto->banner) }}" alt="Banner do Culto" class="w-full h-full object-cover">
                                        </div>
                                    @endif
                                </td>
                                <td class="py-2 px-4 border-b"> 
                                    <a href="{{ route('perfil.coordenador.igreja.culto.show', ['coordenador' => $coordenador, 'igreja' => $igreja, 'culto' => $culto]) }}" class="link-red">
                                        {{ $culto->nome }} 
                                    </a>
                                </td>
                                <td class="py-2 px-4 border-b"> {{ $culto->dia_semana_enum }} </td>
                                <td class="py-2 px-4 border-b"> {{ $culto->hr_inicio }} </td>
                                <td class="py-2 px-4 border-b"> {{ $culto->hr_fim }} </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="py-4 text-center text-gray-500">
                                    Nenhum culto cadastrado.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </fieldset>

    <br>

    <!-- EVENTOS DA IGREJA -->
    <fieldset class="w-full col-span-2 md:col-span-3 p-4 border rounded-md">
        <legend class="text-lg font-semibold mb-2">Eventos</legend>
        <div class="mt-8">
            
            <div class="flex justify-end">
                <a href="{{ route('perfil.coordenador.igreja.evento.create', ['coordenador' => $coordenador, 'igreja' => $igreja]) }}" 
                    class="botao_verde mb-2">Cadastrar Evento</a>
            </div>

            <div class="overflow-x-auto mt-3">
                <table class="min-w-full bg-white border border-gray-300 shadow rounded-md">
                    <thead>
                        <tr class="bg-gray-100 text-left">
                            <th class="py-2 px-4 border-b"></th>
                            <th class="py-2 px-4 border-b">Nome</th>
                            <th class="py-2 px-4 border-b">Tipo</th>
                            <th class="py-2 px-4 border-b">Data</th>
                            <th class="py-2 px-4 border-b">Hora </th>
                            <th class="py-2 px-4 border-b">Valor</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($igreja->eventos as $evento)
                            <tr class="hover:bg-gray-100">
                                <td class="py-2 px-4 border-b">
                                    @if($evento->banner)
                                        <div class="w-16 h-16 overflow-hidden rounded-md shadow-sm transition-transform duration-300 ease-in-out hover:scale-105 hover:brightness-110">
                                            <img src="{{ asset('storage/' . $evento->banner) }}" alt="Banner do evento" class="w-full h-full object-cover">
                                        </div>
                                    @endif
                                </td>
                                <td class="py-2 px-4 border-b">
                                    <a href="{{ route('perfil.coordenador.igreja.evento.show', ['coordenador' => $coordenador, 'igreja' => $igreja, 'evento' => $evento]) }}" class="link"> 
                                        {{ $evento->nome }} 
                                    </a>
                                </td>
                                <td class="py-2 px-4 border-b"> {{ $evento->tipo_evento_enum }} </td>
                                <td class="py-2 px-4 border-b"> {{ $evento->dt_inicio_formatado }} </td>
                                <td class="py-2 px-4 border-b"> {{ $evento->hora_inicio_formatado }} </td>
                                <td class="py-2 px-4 border-b">{{ $evento->valor_inscricao_formatado }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="py-4 text-center text-gray-500">
                                    Nenhum evento cadastrado.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </fieldset>

    <br>

    <!-- ENDEREÇO -->
    @if($igreja->endereco)
    <fieldset class="w-full col-span-2 md:col-span-3 p-4 border rounded-md">
        <legend class="text-lg font-semibold mb-2">Endereço</legend>
        <div class="mt-8">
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

    <br>
    <br>
    <!-- Botão voltar -->
    <div class="flex justify-center">
        
        <a href="{{ route('perfil.coordenador.show', ['coordenador' => $coordenador]) }}" class="botao_verde">Voltar</a>
        
    </div>
</div>

@endsection