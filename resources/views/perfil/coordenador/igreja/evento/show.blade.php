@extends('perfil.layouts.base')

@section('titulo', 'Evento')

@section('conteudo')

@php
    use App\Enums\StatusEscala;
@endphp
<!--Main-->
<main class="max-w-3xl mx-auto mt-24 bg-white p-6 rounded shadow ">

    @component('msg_feedback_session')
    @endcomponent

    <h1 class="titulo-1">{{ $evento->nome }} </h1>

    <!-- Informações do evento -->
    <fieldset class="w-full col-span-2 md:col-span-3 p-4 border rounded-md">
        <legend class="text-lg font-semibold mb-2">Informações</legend>
    
        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
            <!-- Banner -->
            @if($evento->banner)
                <div class="mb-4 md:col-span-2 text-center">
                    <img src="{{ asset('storage/' . $evento->banner) }}" alt="Banner" class="w-40 h-40 object-cover mx-auto shadow">
                </div>
            @endif
            <div>
                <strong>Descrição:</strong>
                <p>{{ $evento->descricao }}</p>
            </div>

            <div>
                <strong>Tipo do evento:</strong>
                <p>{{ $evento->tipo_evento_enum }}</p>
            </div>

            <div>
                <strong>Data Início:</strong>
                <p>{{ $evento->dt_inicio_formatado }}</p>
            </div>

            <div>
                <strong>Hora disponível para check-in</strong>
                <p>{{ $evento->hora_inicio_formatado }}</p>
            </div>

            <div>
                <strong>Data Término:</strong>
                <p>{{ $evento->dt_fim_formatado }}</p>
            </div>

            <div>
                <strong>Hora fim para check-in</strong>
                <p>{{ $evento->hora_fim_formatado }}</p>
            </div>

            <div>
                <strong>Taxa de Inscrição</strong>
                <p>{{ $evento->taxa_inscricao_formatado }}</p>
            </div>

            <div>
                <strong>Data Início das Inscrições</strong>
                <p>{{ !is_null($evento->dt_inicio_inscricoes) ? $evento->dt_inicio_inscricoes_formatado : 'Não informado' }}</p>
            </div>

            <div>
                <strong>Data Limite das Inscrições</strong>
                <p>{{ !is_null($evento->dt_limite_inscricoes) ? $evento->dt_limite_inscricoes_formatado : 'Não informado'}}</p>
            </div>

            <div>
                <strong>Permite Apenas Check-in de Inscrito</strong>
                <p>{{ $evento->checkin_somente_inscritos_label }}</p>
            </div>
        </div>
    </fieldset>
    <br>

    <br>

    <div class="flex justify-end">
        <a href="{{ route('perfil.coordenador.igreja.escala.evento.create', ['coordenador' => $coordenador, 'igreja' => $igreja, 'evento' => $evento]) }}" class="botao_azul mb-2 ">Escalar professores</a>
    </div>

    <!-- Escala para este evento -->
     <fieldset class="w-full col-span-2 md:col-span-3 p-4 mt-4 border rounded-md">
        <legend class="text-lg font-semibold mb-2">Escala de professores</legend>

        <div class="overflow-x-auto">
            @if($evento->escalaEventos->count())
                <table class="w-full bg-white shadow rounded overflow-hidden">
                    <thead class="bg-gray-100">
                        <tr>
                            <th></th>
                            <th class="px-4 py-2 text-left">Classe</th>
                            <th class="px-4 py-2 text-left">Professor</th>
                            <th class="px-4 py-2 text-left">Presença</th>
                            <th class="px-4 py-2 text-left">Ação</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($evento->escalaEventos as $escala_evento)
                            <tr class="border-t">
                                <td class="py-2 px-4 border-b">
                                    @if($escala_evento->classe->foto)
                                        <div class="w-16 h-16 overflow-hidden rounded-md shadow-sm transition-transform duration-300 ease-in-out hover:scale-105 hover:brightness-110">
                                            <img src="{{ asset('storage/' . $escala_evento->classe->foto) }}" alt="logo da classe" class="w-full h-full object-cover">
                                        </div>
                                    @endif
                                </td>
                                <td class="px-4 py-2">{{ $escala_evento->classe->nome }}</td>
                                <td class="px-4 py-2">{{ $escala_evento->professor->nome }}</td>
                                <td class="px-4 py-2 font-bold text-center text-blue-800">
                                    {{ $escala_evento->status_label }}
                                </td>
                                <td class="px-4 py-2">
                                    
                                    @if($escala_evento->status != StatusEscala::AUSENTE)
                                        <a href="{{ route('perfil.coordenador.igreja.escala.evento.edit', [
                                                'coordenador' => $coordenador, 
                                                'igreja' => $igreja, 
                                                'evento' => $evento, 
                                                'escala_evento' => $escala_evento, 
                                                'professor' => $escala_evento->professor
                                                ]) }}" class="link-yellow">
                                            Editar
                                        </a>
                                    @endif

                                    <form action="{{ route('perfil.coordenador.igreja.escala.evento.lancar.presenca', [
                                        'coordenador' => $coordenador, 
                                        'igreja' => $igreja, 
                                        'evento' => $evento, 
                                        'escala_evento' => $escala_evento, 
                                        'professor' => $escala_evento->professor->id]) }}" method="post" class="flex items-center">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="text-blue-600 hover:font-semibold">
                                            Presente
                                        </button>
                                    </form>
                                    
                                    <form action="{{ route('perfil.coordenador.igreja.escala.evento.lancar.falta', [
                                        'coordenador' => $coordenador, 
                                        'igreja' => $igreja, 
                                        'evento' => $evento, 
                                        'escala_evento' => $escala_evento, 
                                        'professor' => $escala_evento->professor->id]) }}" method="post" class="flex items-center">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="text-red-600 hover:font-semibold">
                                            Falta
                                        </button>
                                    </form>

                                    <form action="{{ route('perfil.coordenador.igreja.escala.evento.cancelar', ['coordenador' => $coordenador, 'igreja' => $igreja, 'evento' => $evento, 'escala_evento' => $escala_evento, 'professor' => $escala_evento->professor->id]) }}" method="post" class="flex items-center">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-orange-500 hover:font-semibold">
                                            Cancelar
                                        </button>
                                    </form>
                                    
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <p class="text-gray-600">Nenhuma escala cadastrada para esta data e culto.</p>
                <a href="{{ route('perfil.coordenador.igreja.escala.evento.create', ['coordenador' => $coordenador, 'igreja' => $igreja, 'evento' => $evento]) }}" class="link">Escalar professores</a>
            @endif
        </div>
     </fieldset>

    <br>
    <a href="{{ route('perfil.coordenador.igreja.evento.gestao.index', ['coordenador' => $coordenador, 'igreja' => $igreja, 'evento' => $evento]) }}" class="botao_amarelo flex align-baseline"><ion-icon name="cash" size="large"></ion-icon> Gestão Financeira</a>
    <br>

    <!-- Check-ins -->
    <fieldset class="w-full col-span-2 md:col-span-3 p-4 mt-4 border rounded-md">
        <legend class="text-lg font-semibold mb-2">Check-ins</legend>

        <div class="overflow-x-auto">
            <table class="min-w-full bg-white border border-gray-300 shadow rounded-md">
                <thead>
                    <tr>
                        <th class="py-2 px-4 border-b"></th>
                        <th class="py-2 px-4 border-b">Criança</th>
                        <th class="py-2 px-4 border-b">Idade</th>
                        
                        <th class="py-2 px-4 border-b">Classe</th>
                        <th class="py-2 px-4 border-b">Responsável</th>
                        <th class="py-2 px-4 border-b">Data do check-in</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($evento->checkins as $checkin)
                        <tr class="hover:bg-gray-100">
                            <td class="py-2 px-4 border-b">
                                @if($checkin->crianca->foto)
                                    <div class="w-20 h-20 overflow-hidden rounded-md shadow-sm transition-transform duration-300 ease-in-out hover:scale-105 hover:brightness-110">
                                        <img src="{{ asset('storage/' . $checkin->crianca->foto) }}" alt="Foto da criança" class="w-full h-full object-cover">
                                    </div>
                                @endif
                            </td>
                            <td class="py-2 px-4 border-b">{{ $checkin->crianca->nome }}</td>
                            <td class="py-2 px-4 border-b">{{ $checkin->crianca->idade }} anos</td>
                            
                            <td class="py-2 px-4 border-b">{{ $checkin->classe->nome }}</td>
                            <td class="py-2 px-4 border-b">{{ $checkin->mae_id ? $checkin->mae->nome : $checkin->pai->nome }}</td>
                            <td class="py-2 px-4 border-b">{{ $checkin->created_at->format('d/M/Y \à\s H:i') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="py-4 text-center text-gray-500">Não há checki-ins para este evento</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </fieldset>
    <br>

    <!-- Inscrições no evento -->
    <fieldset class="w-full col-span-2 md:col-span-3 p-4 mt-4 border rounded-md">
        <legend class="text-lg font-semibold mb-2">Inscrições de crianças</legend>

        <div class="overflow-x-auto">
            <table class="min-w-full bg-white border border-gray-300 shadow rounded-md">
                <thead>
                    <tr>
                        <th class="py-2 px-4 border-b"></th>
                        <th class="py-2 px-4 border-b">Criança</th>
                        
                        <th class="py-2 px-4 border-b">Responsável</th>
                        <th class="py-2 px-4 border-b">Data da inscrição</th>
                        <th class="py-2 px-4 border-b">Status Pagamento</th>
                        <th class="py-2 px-4 border-b">Ação</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($evento->inscricoes as $inscricao)
                        <tr class="hover:bg-gray-100">
                            <td class="py-2 px-4 border-b">
                                @if($inscricao->crianca->foto)
                                    <div class="w-16 h-16 overflow-hidden rounded-md shadow-sm transition-transform duration-300 ease-in-out hover:scale-105 hover:brightness-110">
                                        <img src="{{ asset('storage/' . $inscricao->crianca->foto) }}" alt="Foto da criança" class="w-full h-full object-cover">
                                    </div>
                                @endif
                            </td>
                            <td class="py-2 px-4 border-b">{{ $inscricao->crianca->nome }}</td>
                            
                            <td class="py-2 px-4 border-b text-center">{{ $inscricao->mae_id ? $inscricao->mae->nome : $inscricao->pai->nome }}</td>
                            <td class="py-2 px-4 border-b text-center">{{ $inscricao->created_at->format('d/M \à\s H:i') }}</td>
                            <td class="py-2 px-4 border-b text-center">{{ $inscricao->status_pagamento_label }}</td>
                            <td class="py-2 px-4 border-b text-center">
                                <form action="{{ route('perfil.coordenador.igreja.inscricao.confirmar.pagamento', ['coordenador' => $coordenador, 'igreja' => $igreja, 'inscricao' => $inscricao]) }}" method="POST">
                                    @csrf
                                    @method('PUT')

                                    <button type="submit" class="link">Confirmar pagamento</button>
                                </form>
                                
                                <form action="{{ route('perfil.coordenador.igreja.inscricao.cancelar', ['coordenador' => $coordenador, 'igreja' => $igreja, 'inscricao' => $inscricao]) }}" method="post">
                                    @csrf
                                    @method('PUT')
                                    <button type="submit" class="link-yellow">Cancelar</button>
                                </form>

                                <form action="{{ route('perfil.coordenador.igreja.inscricao.insentar', ['coordenador' => $coordenador, 'igreja' => $igreja, 'inscricao' => $inscricao]) }}" method="post">
                                    @csrf
                                    @method('PUT')
                                    <button type="submit" class="link-blue">Insentar</button>
                                </form>
                                
                                <a href="{{ route('perfil.coordenador.igreja.inscricao.comprovante', ['coordenador' => $coordenador, 'igreja' => $igreja, 'inscricao' => $inscricao ]) }}" class="link-red">Ver comprovante</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="py-4 text-center text-gray-500">Não há inscrição para este evento</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </fieldset>
    <br>

    <div class="flex justify-center">
        <a href="{{ route('perfil.coordenador.igreja.show', ['coordenador' => $coordenador, 'igreja' => $igreja]) }}" class="botao_verde">Voltar</a>
        <a href="{{ route('perfil.coordenador.igreja.evento.edit', ['coordenador' => $coordenador, 'igreja' => $igreja, 'evento' => $evento]) }}" class="botao_amarelo">Editar</a>

        <form action="{{ route('perfil.coordenador.igreja.evento.destroy', ['coordenador' => $coordenador, 'igreja' => $igreja, 'evento' => $evento ]) }}" method="post">
            @csrf
            @method('DELETE')

            <button type="submit" class="botao_vermelho">Excluir evento</button>
        </form>
    </div>
</main>

@endsection
