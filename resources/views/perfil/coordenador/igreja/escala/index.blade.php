@extends('perfil.layouts.base')

@section('titulo', 'Escala de professores')

@section('conteudo')

<main class="max-w-3xl mx-auto mt-24 bg-white p-6 rounded shadow">

    @component('msg_feedback_session')
    @endcomponent

    <h1 class="titulo-1">Agenda da Semana</h1>

    <div class="flex justify-end">
        <a href="{{ route('perfil.coordenador.igreja.escala.pendente.confirmacao', ['coordenador' => $coordenador, 'igreja' => $igreja]) }}" class="botao_amarelo">Pendentes de Confirmação</a>
        <a href="{{ route('perfil.coordenador.igreja.escala.nao.confirmadas', ['coordenador' => $coordenador, 'igreja' => $igreja]) }}" class="botao_vermelho">Escalas não confirmadas</a>
        <a href="{{ route('perfil.coordenador.igreja.escala.create', ['coordenador' => $coordenador, 'igreja' => $igreja]) }}" class="botao_verde">Escalar para culto</a>
    </div>

    {{-- Navegação entre semanas --}}
    <div class="flex justify-between mb-6">
        <a href="{{ route('perfil.coordenador.igreja.escala.index', ['coordenador' => $coordenador, 'igreja' => $igreja, 'data' => $inicioSemana->copy()->subWeek()->toDateString()]) }}" class="text-blue-500">&larr; Semana Anterior</a>
        <span>{{ $inicioSemana->format('d/m/Y') }} - {{ $fimSemana->format('d/m/Y') }}</span>
        <a href="{{ route('perfil.coordenador.igreja.escala.index', ['coordenador' => $coordenador, 'igreja' => $igreja, 'data' => $inicioSemana->copy()->addWeek()->toDateString()]) }}" class="text-blue-500">Próxima Semana &rarr;</a>
    </div>
    
    <div class="p-4">

        <h2 class="titulo-2">Cultos</h2>

        {{-- TABELA DE ESCALA DE CULTOS --}}
        
        <div class="overflow-auto mb-8">
            <table class="min-w-full border border-gray-300 text-sm">
                <thead>
                    <tr>
                        <th class="border px-2 py-1 bg-gray-100">Classe</th>
                        @for ($i = 0; $i < 7; $i++)
                            @php
                                $dia = $inicioSemana->copy()->addDays($i);
                            @endphp
                            <th class="border px-2 py-1 text-center bg-gray-100">
                                {{ $dia->format('d/m') }}
                                <small class="text-gray-900 font-normal">
                                    {{ ucfirst($dia->locale('pt_BR')->dayName) }}<br>
                                </small>
                            </th>
                        @endfor
                    </tr>
                </thead>
                <tbody>
                    @foreach($classes as $classe)
                        <tr class="hover:bg-gray-100">
                            <td class="border px-2 py-1 font-medium text-gray-700">{{ $classe->nome }}</td>
                            @for ($i = 0; $i < 7; $i++)
                                @php
                                    $dia = $inicioSemana->copy()->addDays($i)->format('Y-m-d');
                                    $escalasDoDia = $escalasCulto->get($dia)?->where('classe_id', $classe->id) ?? collect();
                                    $escalasOrdenadas = $escalasDoDia->sortBy(fn($escala) => $escala->culto->hr_inicio);
                                @endphp


                                <td class="border px-2 py-1 text-center align-top">
                                    @forelse ($escalasOrdenadas as $escala)
                                        <div class="mb-1 text-center">
                                            <!-- aqui tem que enviar a data e o id do culto-->
                                            <a href="{{ route('perfil.coordenador.igreja.escala.show', ['coordenador'=> $coordenador, 'igreja' => $igreja, 'escala' => $escala,  'data' => $dia, 'culto_id' => $escala->culto->id]) }}"
                                            class="text-yellow-700 hover:font-semibold block">
                                                {{ $escala->professor->nome ?? '-' }}
                                            </a>
                                            <small class="text-gray-500">{{ $escala->culto->nome }}</small>
                                            <strong class="text-gray-500 block">{{ \Carbon\Carbon::parse($escala->culto->hr_inicio)->format('H:i') }}</strong>
                                        </div>
                                        <hr>
                                    @empty
                                        <a href="{{ route('perfil.coordenador.igreja.escala.create', ['coordenador' => $coordenador, 'igreja' => $igreja, 'classe_id' => $classe->id, 'dt_escala' => $dia]) }}"
                                        class="text-gray-400 hover:font-bold hover:text-3xl">+</a>
                                    @endforelse
                                </td>
                            @endfor
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <br>
        
        {{-- TABELA DE EVENTOS --}}
        <h2 class="titulo-2">Eventos</h2>

        @if($eventosSemana->isNotEmpty())
            @foreach($eventosSemana as $evento)
                <div class="mt-6">
                    <h3 class="titulo-3 mb-2">
                        {{ $evento->nome }} – {{ $evento->dt_inicio_formatado }} - {{ $evento->hora_inicio_formatado }}
                    </h3>

                    @if($evento->escalaEventos->isNotEmpty())
                        <table class="min-w-full bg-white border border-gray-300 text-sm">
                            <thead class="bg-gray-100 text-left">
                                <tr>
                                    <th class="px-4 py-2 border-b">Classe</th>
                                    <th class="px-4 py-2 border-b">Professor</th>
                                    <th class="px-4 py-2 border-b">Status</th>
                                    <th class="px-4 py-2 border-b">Ação</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($evento->escalaEventos as $escala_evento)
                                    <tr>
                                        <td class="px-4 py-2 border-b">
                                            {{ $escala_evento->classe->nome ?? '-' }}
                                        </td>
                                        <td class="px-4 py-2 border-b">
                                            {{ $escala_evento->professor->nome ?? '-' }}
                                        </td>
                                        <td class="px-4 py-2 border-b">
                                            {{ $escala_evento->status_label }}
                                        </td>
                                        <td class="px-4 py-2 border-b">
                                            {{-- Editar Escala --}}
                                            <a href="{{ route('perfil.coordenador.igreja.escala.evento.edit', ['coordenador' => $coordenador, 'igreja' => $igreja, 'evento' => $evento, 'escala_evento' => $escala_evento, 'professor' => $escala_evento->professor->id]) }}" class="link-orange">
                                                Editar
                                            </a>
                                            {{-- Presença --}}
                                            <form action="{{ route('perfil.coordenador.igreja.escala.evento.lancar.presenca', ['coordenador' => $coordenador, 'igreja' => $igreja, 'evento' => $evento, 'escala_evento' => $escala_evento, 'professor' => $escala_evento->professor->id]) }}" method="post" class="flex items-center">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="text-blue-600 hover:font-semibold">
                                                    Presente
                                                </button>
                                            </form>

                                            {{-- Falta --}}
                                            <form action="{{ route('perfil.coordenador.igreja.escala.evento.lancar.falta', ['coordenador' => $coordenador, 'igreja' => $igreja, 'evento' => $evento, 'escala_evento' => $escala_evento, 'professor' => $escala_evento->professor->id]) }}" method="post" class="flex items-center">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="text-red-600 hover:font-semibold">
                                                    Falta
                                                </button>
                                            </form>


                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @else
                        <tr>
                            <td>Nenhuma escala cadastrada para este evento.</td>
                            <td>
                                <a href="{{ route('perfil.coordenador.igreja.escala.evento.create', ['coordenador' => $coordenador, 'igreja' => $igreja, 'evento' => $evento]) }}" class="link mb-2 ">Escalar professores</a>
                            </td>
                        </tr> 
                    @endif
                </div>
            @endforeach
        @else
            <div class="mt-4 text-gray-500">
                Nenhum evento cadastrado para esta semana.
            </div>
        @endif





    </div>

    @php
        $semanaAnterior = $inicioSemana->copy()->subWeek()->toDateString();
        $semanaSeguinte = $inicioSemana->copy()->addWeek()->toDateString();
    @endphp

    <div class="flex justify-between items-center mb-4">
        <a href="{{ route('perfil.coordenador.igreja.escala.index', ['coordenador' => $coordenador, 'igreja' => $igreja, 'data' => $semanaAnterior]) }}"
        class="text-blue-600 hover:underline">← Semana anterior</a>

        <span class="text-xl font-semibold">
            {{ $inicioSemana->format('d/m') }} - {{ $fimSemana->format('d/m/Y') }}
        </span>

        <a href="{{ route('perfil.coordenador.igreja.escala.index', ['coordenador' => $coordenador, 'igreja' => $igreja, 'data' => $semanaSeguinte]) }}"
        class="text-blue-600 hover:underline">Próxima semana →</a>
    </div>

    <br>
    <br>
    <!-- Botão voltar -->
    <div class="flex justify-center">
        <a href="{{ route('perfil.coordenador.igreja.show', ['coordenador' => $coordenador, 'igreja' => $igreja]) }}" class="botao_verde">Voltar</a>
    </div>
</main>

@endsection
