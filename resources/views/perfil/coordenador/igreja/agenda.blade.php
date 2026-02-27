


@extends('perfil.layouts.base')

@section('titulo', 'Agenda')

@section('conteudo')

<!--Main-->
<main class="max-w-3xl mx-auto mt-24 bg-white p-6 rounded shadow ">

    <h1 class="titulo-1">Agenda </h1>

    @component('msg_feedback_session')
    @endcomponent

    @include('perfil.coordenador._component.menu_entre_meses')

    {{-- Dias da semana --}}
    <div class="grid grid-cols-7 gap-2 text-center font-semibold text-gray-700 mb-2">
        <div>Dom</div>
        <div>Seg</div>
        <div>Ter</div>
        <div>Qua</div>
        <div>Qui</div>
        <div>Sex</div>
        <div>Sáb</div>
    </div>

    {{-- Grade do calendário --}}
    <div class="grid grid-cols-7 gap-2">

        @foreach ($diasDoMes as $dia)

            @php
                $dataKey = $dia->format('Y-m-d');
                $itens = $agendaPorDia[$dataKey] ?? collect();
            @endphp

            <div class="border rounded p-2 min-h-[120px] shadow-sm
                {{ $dia->isToday() ? 'bg-yellow-100 border-yellow-400' : 'bg-white' }}">

                {{-- Número do dia --}}
                <div class="text-sm font-bold mb-1
                    {{ $dia->isToday() ? 'text-yellow-800' : 'text-gray-800' }}">
                    {{ $dia->format('d') }}
                </div>

                {{-- Eventos e Cultos --}}
                @foreach ($itens as $item)

                    <div class="text-xs mb-1
                        {{ $item['tipo'] === 'culto' ? 'text-blue-700' : 'text-green-600 font-semibold' }}">

                        @if ($item['tipo'] === 'culto')

                            <a href="{{ route('perfil.coordenador.igreja.escala.show', [
                                'coordenador' => $coordenador,
                                'igreja' => $igreja,
                                'data' => $dataKey,
                                'culto_id' => $item['model']->id
                            ]) }}"
                               class="hover:underline">
                                {{ $item['hora'] }} - {{ $item['nome'] }}
                            </a>

                        @else

                            <a href="{{ route('perfil.coordenador.igreja.escala.evento.show', [
                                'coordenador' => $coordenador,
                                'igreja' => $igreja,
                                'evento' => $item['model']
                            ]) }}"
                               class="hover:underline">
                                {{ $item['hora'] }} - {{ $item['nome'] }}
                            </a>

                        @endif

                    </div>

                @endforeach

            </div>

        @endforeach

    </div>

    <!-- Legenda para culto e evento-->
    <div class="w-full flex justify-center gap-4 mb-6 text-lg">
        <div class="flex items-center gap-2">
            <span class="w-4 h-4 bg-blue-700 rounded"></span>
            <span class="text-gray-700">Culto</span>
        </div>
        <div class="flex items-center gap-2">
            <span class="w-4 h-4 bg-green-600 rounded"></span>
            <span class="text-gray-700">Evento</span>
        </div>
    </div>

    @include('perfil.coordenador._component.menu_entre_meses')


    <br>
    <br>
    <!-- Botão voltar -->
    <div class="flex justify-center">
        
        <a href="{{ route('perfil.coordenador.igreja.show', ['coordenador' => $coordenador, 'igreja' => $igreja]) }}" class="botao_verde">Voltar</a>
        
    </div>
    
</main>

@endsection