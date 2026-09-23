@extends('perfil.layouts.base')

@section('titulo', 'Minhas Escalas')

@php
    use App\Enums\StatusEscala;
@endphp

@section('conteudo')
<div class="max-w-5xl mx-auto px-4 pb-12 mt-4">

    {{-- Header --}}
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6 mb-6">
        <div class="flex flex-col md:flex-row items-center justify-between gap-6">
            
            <div class="flex items-center gap-4">
                <div class="w-14 h-14 rounded-xl bg-purple-600 flex items-center justify-center text-white">
                    <ion-icon name="calendar" class="text-3xl"></ion-icon>
                </div>
                <div>
                    <h1 class="text-2xl font-bold text-slate-800">Minhas Escalas</h1>
                    <p class="text-slate-500 text-sm font-extrabold">
                        {{ $professor->nome }}
                    </p>
                </div>
            </div>

            <div class="flex gap-3">
                <a href="{{ route('perfil.professor.escala.create', ['professor' => $professor]) }}"
                   class="px-5 py-3 bg-orange-600 text-white rounded-xl font-bold hover:bg-orange-700">
                    Escalar-me
                </a>
            </div>

            {{-- BOTÕES DE NAVEGAÇÃO PRINCIPAIS --}}
            <div class="flex items-center gap-2 bg-slate-100 p-1.5 rounded-xl border border-slate-200">
                <a href="{{ route('perfil.professor.escala.index', ['professor' => $professor, 'data' => $inicioSemana->copy()->subWeek()->toDateString()]) }}"
                   class="flex items-center gap-1 px-4 py-2 bg-white text-slate-600 hover:text-purple-600 font-bold rounded-lg shadow-sm transition-all border border-slate-200 text-xs uppercase">
                    <ion-icon name="arrow-back" color="primary"></ion-icon> 
                    <span class="hidden sm:inline">Anterior</span>
                </a>

                <a href="{{ route('perfil.professor.escala.index', ['professor' => $professor]) }}"
                   class="px-4 py-2 text-purple-700 hover:bg-white/50 font-black text-xs uppercase tracking-tighter transition-all">
                    Hoje
                </a>

                <a href="{{ route('perfil.professor.escala.index', ['professor' => $professor, 'data' => $inicioSemana->copy()->addWeek()->toDateString()]) }}"
                   class="flex items-center gap-1 px-4 py-2 bg-white text-slate-600 hover:text-purple-600 font-bold rounded-lg shadow-sm transition-all border border-slate-200 text-xs uppercase">
                    <span class="hidden sm:inline">Próxima</span>
                    <ion-icon name="arrow-forward" class="text-blue-500" color="primary"></ion-icon>
                </a>
            </div>
        </div>
    </div>

    {{-- Período --}}
    <div class="flex items-center justify-center mb-8">
        <div class="h-px bg-slate-200 flex-1"></div>
        <div class="px-6 py-2 bg-slate-50 border border-slate-200 rounded-full text-slate-600 font-bold text-sm shadow-inner">
            <span class="text-purple-600">{{ $inicioSemana->format('d/m') }}</span> 
            <span class="mx-2 text-slate-600">até</span> 
            <span class="text-purple-600">{{ $fimSemana->format('d/m/Y') }}</span>
        </div>
        <div class="h-px bg-slate-200 flex-1"></div>
    </div>

    {{-- Grid --}}
    <div class="grid grid-cols-1 md:grid-cols-7 gap-4">

        @foreach ($dias as $i => $diaEnum)

            @php
                $dataObj = $inicioSemana->copy()->addDays($i);
                $isToday   = $dataObj->isToday();

                $escalasDoDia = $escalasCulto->filter(fn($e) =>
                    $e->dt_escala->format('Y-m-d') === $dataObj->format('Y-m-d')
                );

                $eventosDoDia = $eventos->filter(fn($evento) =>
                    $dataObj->betweenIncluded($evento->dt_inicio, $evento->dt_fim)
                );
            @endphp

            <div class="group flex flex-col bg-white rounded-2xl shadow-sm border {{ $isToday ? 'border-purple-500 ring-2 ring-purple-50' : 'border-slate-200 hover:border-slate-300' }} transition-all overflow-hidden min-h-[160px]">
                <div class="py-3 px-2 text-center {{ $isToday ? 'bg-purple-500 text-white' : 'bg-slate-50 text-slate-500 group-hover:bg-slate-100' }}">
                    <p class="text-[9px] uppercase font-black tracking-[0.2em] mb-1">{{ $diaEnum->label() }}</p>
                    <p class="text-xl font-bold leading-none">{{ $dataObj->format('d/m') }}</p>
                </div>

                <div class="p-1 space-y-3">
                    {{-- ESCALAS --}}
                    @foreach ($escalasDoDia as $escala)
                        @php
                            $isMeu = $escala->professor_id === $professor->id || $escala->professor_apoio === $professor->id;
                            $faltando = !$escala->professor_id || !$escala->professor_apoio;

                            if ($isMeu) {
                                $style = 'bg-blue-50 border-blue-200 hover:bg-blue-100 text-blue-900';
                                $badge = 'bg-blue-200 text-blue-700';
                            } elseif ($faltando) {
                                $style = 'bg-amber-50 border-amber-200 hover:bg-amber-100 text-amber-900';
                                $badge = 'bg-amber-200 text-amber-700';
                            } else {
                                $style = 'bg-slate-50 border-slate-200 hover:bg-slate-100 text-slate-500';
                                $badge = 'bg-slate-200 text-slate-600';
                            }
                        @endphp

                        <div class="group relative rounded-xl border p-3 transition-all duration-200 shadow-sm hover:shadow-md hover:scale-105 {{ $style }}">
                            <a href="{{ route('perfil.professor.escala.turma.show', ['professor' => $professor, 'escala' => $escala]) }}" class="block">
                                
                                {{-- Header: Nome da Classe e Badge de Horário --}}
                                <div class="flex justify-between items-start mb-2">
                                    <h4 class="font-bold text-sm uppercase tracking-tight leading-tight">
                                        {{ $escala->classe->nome }}
                                    </h4>
                                    <span class="text-[10px] font-semibold px-2 py-0.5 rounded-full {{ $badge }}">
                                        {{ $escala->culto->hr_inicio }}
                                    </span>
                                </div>

                                {{-- Corpo: Professores --}}
                                <div class="space-y-1 border-t border-black/5 pt-2">
                                    <div class="flex items-center gap-2">
                                        <span class="text-[10px] uppercase font-medium opacity-60 w-8">Prof:</span>
                                        <span class="text-xs font-semibold">
                                            {{ optional($escala->professor)->primeiro_nome ?? '—' }}
                                        </span>
                                    </div>
                                    <div class="flex items-center gap-2">
                                        <span class="text-[10px] uppercase font-medium opacity-60 w-8">Apoio:</span>
                                        <span class="text-xs">
                                            {{ optional($escala->apoio)->primeiro_nome ?? '—' }}
                                        </span>
                                    </div>
                                </div>

                                {{-- Footer: Nome do Culto --}}
                                <div class="mt-2 pt-1 text-center">
                                    <p class="text-[10px] opacity-70">
                                        {{ $escala->culto->nome }}
                                    </p>
                                </div>
                            </a>
                        </div>
                    @endforeach

                    {{-- EVENTOS DO DIA --}}
                    <div class="space-y-2">
                        @foreach ($eventosDoDia as $evento)
                            <div class="group relative p-2.5 rounded-xl bg-emerald-50/80 border border-emerald-200/80 transition-all duration-200 shadow-sm hover:shadow-md hover:scale-105 ">
                            
                                <a href="{{ route('perfil.professor.igreja.evento.show', ['professor' => $professor, 'igreja' => $professor->igreja, 'evento' => $evento]) }}" class="block">

                                {{-- Linha Superior: Badge e Horário lado a lado bem compactos --}}
                                <div class="flex items-center justify-between gap-1 mb-1.5">
                                    <div class="flex items-center gap-1.5">
                                        @foreach($evento->escalaEventos as $escala_evento)
                                            @if($escala_evento->professor_id === $professor->id)
                                                <span class="relative flex h-3 w-3 shrink-0">
                                                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-yellow-400 opacity-65"></span>
                                                    <span class="relative inline-flex rounded-full h-1.5 w-1.5 bg-yellow-500"></span>
                                                </span>
                                            @endif
                                        @endforeach
                                        
                                        
                                        <span class="text-[9px] font-bold tracking-wider uppercase text-emerald-700 bg-emerald-100 px-1.5 py-0.5 rounded border border-emerald-200/60 leading-none">
                                            Evento
                                        </span>
                                    </div>

                                </div>

                                {{-- Nome do Evento --}}
                                <h4 class="text-xs font-semibold text-emerald-900 leading-tight">
                                    {{ $evento->nome }}
                                </h4>

                                {{-- Caso queira exibir o intervalo completo se couber --}}
                                @if(isset($evento->hora_fim_formatado))
                                    <p class="text-[10px] text-emerald-600 font-medium mt-1">
                                        {{ $evento->hora_inicio_formatado }} às {{ $evento->hora_fim_formatado }}
                                    </p>
                                @endif
                                </a>
                            </div>
                        @endforeach
                    </div>
                    

                    {{-- VAZIO --}}
                    @if($escalasDoDia->isEmpty() && $eventosDoDia->isEmpty())
                        <div class="py-8 text-center">
                            <p class="text-slate-300 text-sm">Nenhuma atividade agendada</p>
                            <span class="text-2xl mt-1 block opacity-20">—</span>
                        </div>
                    @endif
                </div>
            </div>

        @endforeach

    </div>

    {{-- Legenda e Botão Voltar --}}
    <div class="mt-8 flex flex-col md:flex-row justify-between items-center gap-6">
        <div class="flex gap-4 p-4 bg-white rounded-2xl border border-gray-100 shadow-sm">
            <div class="flex items-center gap-2">
                <span class="w-3 h-3 bg-blue-500 rounded-full"></span>
                <span class="text-xs font-bold text-gray-600 uppercase">Cultos</span>
            </div>
            <div class="flex items-center gap-2 border-l pl-4 border-gray-100">
                <span class="w-3 h-3 bg-emerald-500 rounded-full"></span>
                <span class="text-xs font-bold text-gray-600 uppercase">Eventos</span>
            </div>
            <div class="flex items-center gap-2 border-l pl-4 border-gray-100">
                <span class="w-3 h-3 bg-orange-500 rounded-full"></span>
                <span class="text-xs font-bold text-gray-600 uppercase">Escalas sem  professor ou Apoio</span>
            </div>
            <div class="flex items-center gap-2 border-l pl-4 border-gray-100">
                <span class="w-3 h-3 bg-gray-400 rounded-full"></span>
                <span class="text-xs font-bold text-gray-600 uppercase">Escalas de outros professores</span>
            </div>
        </div>
    </div>

    {{-- Botão de Voltar Final --}}
    <div class="flex justify-center mt-8">
        <a href="{{ route('perfil.professor.show', ['professor' => $professor]) }}" 
           class="botao_escuro">
            Voltar ao Painel
        </a>
    </div>

</div>
@endsection