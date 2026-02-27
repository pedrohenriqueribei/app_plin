

@extends('perfil.layouts.base')

@section('titulo', 'Calendário Mensal')

@section('conteudo')

<!--Main-->
<main class="max-w-3xl mx-auto mt-24 bg-white p-6 rounded shadow ">

    @component('msg_feedback_session')
    @endcomponent

    <h1 class="titulo-1">Calendário Mensal  </h1>

    <div class="max-w-6xl mx-auto px-4 py-6">
        <h2 class="titulo-2">Calendário do Mês</h2>

        {{-- Navegação entre meses --}}
        <div class="flex justify-between items-center mb-4">
            <a href="{{ route('perfil.coordenador.igreja.calendario.index', ['coordenador' => $coordenador, 'igreja' => $igreja,'mes' => $mesAnterior->month, 'ano' => $mesAnterior->year]) }}" class="text-blue-600 hover:underline">← Mês anterior</a>
            <span class="text-xl font-semibold">{{ $dataAtual->translatedFormat('F \d\e Y') }}</span>
            <a href="{{ route('perfil.coordenador.igreja.calendario.index', ['coordenador' => $coordenador, 'igreja' => $igreja,'mes' => $mesSeguinte->month, 'ano' => $mesSeguinte->year]) }}" class="text-blue-600 hover:underline">Próximo mês →</a>
        </div>

        {{-- Cabeçalho dos dias da semana --}}
        <div class="grid grid-cols-7 bg-gray-200 text-center font-medium py-2 rounded">
            @foreach (['Dom', 'Seg', 'Ter', 'Qua', 'Qui', 'Sex', 'Sáb'] as $dia)
                <div>{{ $dia }}</div>
            @endforeach
        </div>

        {{-- Dias do mês --}}
        <div class="grid grid-cols-7 gap-2 mt-2">
            @php
                $primeiroDia = $diasDoMes->first();
                $diasPreencher = $primeiroDia->dayOfWeekIso % 7;
            @endphp

            {{-- Espaços em branco antes do primeiro dia --}}
            @for ($i = 0; $i < $diasPreencher; $i++)
                <div></div>
            @endfor

            @foreach ($diasDoMes as $dia)
                @php
                    $nomeDiaSemana = strtolower($dia->translatedFormat('l'));
                    $cultosDoDia = $cultos->filter(fn($culto) => strtolower($culto->dia_da_semana) === $nomeDiaSemana);
                    $eventosDoDia = $eventos->filter(fn($evento) => $evento->dt_inicio->isSameDay($dia));

                    $isHoje = $dia->isToday();
                @endphp

                <div class="border p-2 rounded shadow-sm min-h-[6rem]
                    {{ $isHoje ? 'bg-yellow-100 border-yellow-400' : 'bg-white' }}">

                    <div class="font-bold text-sm {{ $isHoje ? 'text-yellow-800' : 'text-gray-800' }}">
                        {{ $dia->format('d') }}
                    </div>

                    {{-- Cultos --}}
                    @foreach ($cultosDoDia as $culto)
                        <div class="text-xs text-blue-700">
                            <a href="{{ route('perfil.coordenador.igreja.escala.show', [
                                'coordenador' => $coordenador,
                                'igreja' => $igreja,
                                'data' => $dia->format('Y-m-d'),
                                'culto_id' => $culto->id
                            ]) }}" class="text-blue-600 hover:font-semibold">
                                {{ $culto->nome }}
                            </a>
                            <span class="text-gray-500">({{ $culto->hr_inicio }})</span>
                        </div>
                    @endforeach

                    {{-- Eventos --}}
                    @foreach ($eventosDoDia as $evento)
                        <div class="text-xs text-green-600 font-semibold mt-1">
                            <a href="{{ route('perfil.coordenador.igreja.escala.evento.show', [
                                'coordenador' => $coordenador,
                                'igreja' => $igreja,
                                'evento' => $evento
                            ]) }}">
                                {{ $evento->nome }}
                            </a>
                        </div>
                    @endforeach
                </div>
            @endforeach
        </div>

        {{-- Navegação entre meses --}}
        <div class="flex justify-between items-center mb-4">
            <a href="{{ route('perfil.coordenador.igreja.calendario.index', ['coordenador' => $coordenador, 'igreja' => $igreja,'mes' => $mesAnterior->month, 'ano' => $mesAnterior->year]) }}" class="text-blue-600 hover:underline">← Mês anterior</a>
            <span class="text-xl font-semibold">{{ $dataAtual->translatedFormat('F \d\e Y') }}</span>
            <a href="{{ route('perfil.coordenador.igreja.calendario.index', ['coordenador' => $coordenador, 'igreja' => $igreja,'mes' => $mesSeguinte->month, 'ano' => $mesSeguinte->year]) }}" class="text-blue-600 hover:underline">Próximo mês →</a>
        </div>

        <div class="flex items-center justify-center gap-4 mb-6 text-sm">
            <div class="flex items-center gap-2">
                <span class="w-4 h-4 bg-blue-700 rounded"></span>
                <span class="text-gray-700">Culto</span>
            </div>
            <div class="flex items-center gap-2">
                <span class="w-4 h-4 bg-green-600 rounded"></span>
                <span class="text-gray-700">Evento</span>
            </div>
        </div>
    </div>

    <br>
    <br>
    <!-- Botão voltar -->
    <div class="flex justify-center">
        
        <a href="{{ route('perfil.coordenador.igreja.show', ['coordenador' => $coordenador, 'igreja' => $igreja]) }}" class="botao_verde">Voltar</a>
        
    </div>
</main>
@endsection