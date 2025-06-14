@extends('perfil.layouts.base')

@section('titulo', 'Escala de professores')

@section('conteudo')

<main class="max-w-3xl mx-auto mt-24 bg-white p-6 rounded shadow">

    @component('msg_feedback_session')
    @endcomponent

    <h1 class="titulo-1">Agenda da Semana</h1>

    <div class="flex justify-end">
        <a href="{{ route('perfil.coordenador.igreja.escala.create', ['coordenador' => $coordenador, 'igreja' => $igreja]) }}" class="botao_verde">Fazer escala</a>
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
                        <tr>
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
                                            <a href="{{ route('perfil.coordenador.igreja.escala.edit', [$coordenador, $igreja, $escala]) }}"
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

        {{-- TABELA DE EVENTOS --}}
        <h2 class="titulo-2">Eventos</h2>
        <div class="overflow-auto">
            <table class="min-w-full border border-gray-300 text-sm">
                <thead>
                    <tr>
                        <th class="border px-2 py-1 bg-gray-100">Classe</th>
                        @for ($i = 0; $i < 7; $i++)
                            @php
                                $dia = $inicioSemana->copy()->addDays($i);
                                ;
                            @endphp
                            <th class="border px-2 py-1 text-center bg-gray-100">
                                {{ ucfirst($dia->locale('pt_BR')->dayName) }}<br>
                                {{ $dia->format('d/m') }}
                            </th>
                        @endfor
                    </tr>
                </thead>
                <tbody>
                    @foreach($classes as $classe)
                        <tr>
                            <td class="border px-2 py-1 font-medium text-gray-700">{{ $classe->nome }}</td>
                            @for ($i = 0; $i < 7; $i++)
                                @php
                                    $dia = $inicioSemana->copy()->addDays($i)->format('Y-m-d');
                                    $eventosDoDia = $escalas_evento->get($dia)?->where('classe_id', $classe->id) ?? collect();
                                @endphp
                                <td class="border px-2 py-1 text-center align-top">
                                    @forelse ($eventosDoDia as $evento)
                                        <div class="mb-1 text-center">
                                            <a href="{{ route('perfil.coordenador.igreja.escala.edit', [$coordenador, $igreja, $evento]) }}"
                                            class="text-blue-700 hover:font-semibold block">
                                                {{ $evento->professor->nome ?? '-' }}
                                            </a>
                                            <small class="text-gray-500">{{ $evento->evento->nome }}</small>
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