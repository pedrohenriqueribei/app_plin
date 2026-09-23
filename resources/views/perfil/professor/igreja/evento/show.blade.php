@extends('perfil.layouts.base')

@section('titulo', 'Detalhes do Evento')

@section('conteudo')
@php use App\Enums\StatusEscala; @endphp

<main class="max-w-6xl mx-auto px-4 pb-16 mt-20 md:mt-24">

    {{-- CARD PRINCIPAL DO EVENTO --}}
    <div class="bg-white rounded-3xl shadow-sm border border-slate-200/80 overflow-hidden mb-8">
        <div class="flex flex-col lg:flex-row">
            @if($evento->banner)
                <div class="lg:w-2/5 h-64 lg:h-auto overflow-hidden relative group">
                    <img src="{{ asset('storage/' . $evento->banner) }}" alt="Banner {{ $evento->nome }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/40 via-transparent to-transparent lg:hidden"></div>
                </div>
            @endif

            <div class="p-6 md:p-8 flex-1 flex flex-col justify-between">
                <div>
                    <div class="flex items-center gap-2 mb-3">
                        <span class="px-3 py-1 bg-indigo-50 text-indigo-700 border border-indigo-200/60 text-[10px] font-black uppercase tracking-wider rounded-full">
                            {{ $evento->tipo_evento_enum }}
                        </span>
                    </div>

                    <h1 class="text-2xl md:text-4xl font-black text-slate-800 tracking-tight leading-tight">
                        {{ $evento->nome }}
                    </h1>

                    @if($evento->descricao)
                        <p class="text-slate-600 mt-3 text-sm md:text-base leading-relaxed font-normal">
                            {{ $evento->descricao }}
                        </p>
                    @endif
                </div>

                {{-- INFORMAÇÕES CHAVE (GRID) --}}
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 mt-8 pt-6 border-t border-slate-100">
                    <div class="bg-slate-50/80 p-3 rounded-2xl border border-slate-100">
                        <div class="flex items-center gap-1.5 text-slate-400 mb-1">
                            <ion-icon name="calendar-outline" class="text-sm"></ion-icon>
                            <span class="text-[10px] uppercase font-bold tracking-wider">Período</span>
                        </div>
                        <p class="text-xs md:text-sm font-bold text-slate-700">
                            {{ $evento->dt_inicio_formatado }}
                        </p>
                        <p class="text-[11px] font-medium text-slate-400">até {{ $evento->dt_fim_formatado }}</p>
                    </div>

                    <div class="bg-slate-50/80 p-3 rounded-2xl border border-slate-100">
                        <div class="flex items-center gap-1.5 text-slate-400 mb-1">
                            <ion-icon name="time-outline" class="text-sm"></ion-icon>
                            <span class="text-[10px] uppercase font-bold tracking-wider">Horário</span>
                        </div>
                        <p class="text-xs md:text-sm font-bold text-slate-700">
                            {{ $evento->hora_inicio_formatado }}
                        </p>
                        <p class="text-[11px] font-medium text-slate-400">até {{ $evento->hora_fim_formatado }}</p>
                    </div>

                    <div class="bg-emerald-50/50 p-3 rounded-2xl border border-emerald-100/60">
                        <div class="flex items-center gap-1.5 text-emerald-600/80 mb-1">
                            <ion-icon name="cash-outline" class="text-sm"></ion-icon>
                            <span class="text-[10px] uppercase font-bold tracking-wider">Taxa</span>
                        </div>
                        <p class="text-xs md:text-sm font-extrabold text-emerald-600">
                            {{ $evento->taxa_inscricao_formatado }}
                        </p>
                        <p class="text-[10px] font-medium text-emerald-600/70">Inscrição</p>
                    </div>

                    <div class="bg-slate-50/80 p-3 rounded-2xl border border-slate-100">
                        <div class="flex items-center gap-1.5 text-slate-400 mb-1">
                            <ion-icon name="checkmark-done-circle-outline" class="text-sm"></ion-icon>
                            <span class="text-[10px] uppercase font-bold tracking-wider">Check-in</span>
                        </div>
                        <p class="text-xs md:text-sm font-bold text-slate-700">
                            {{ $evento->checkin_somente_inscritos_label }}
                        </p>
                        <p class="text-[10px] font-medium text-slate-400">Regra do evento</p>
                    </div>
                </div>

                {{-- PERÍODO DE INSCRIÇÃO --}}
                <div class="mt-3 bg-slate-50/50 rounded-xl p-2.5 px-4 flex items-center justify-between text-xs text-slate-500 border border-slate-100">
                    <span class="font-medium flex items-center gap-1.5">
                        <ion-icon name="ticket-outline" class="text-indigo-500"></ion-icon>
                        Período de Inscrições:
                    </span>
                    <span class="font-bold text-slate-700">
                        {{ $evento->dt_inicio_inscricoes_formatado }} a {{ $evento->dt_limite_inscricoes_formatado }}
                    </span>
                </div>
            </div>
        </div>
    </div>

    {{-- MINHA EQUIPE DE TRABALHO --}}
    @if($minhaEquipe)
        <div class="bg-gradient-to-r from-indigo-600 via-indigo-700 to-indigo-800 rounded-3xl shadow-md shadow-indigo-100 overflow-hidden mb-8 border border-indigo-500">
            <div class="p-6 md:p-8 flex flex-col md:flex-row items-center justify-between gap-6">
                <div class="flex items-center gap-5 w-full md:w-auto">
                    <div class="relative shrink-0">
                        @if($professor->foto)
                            <img src="{{ asset('storage/' . $professor->foto) }}" class="w-16 h-16 rounded-2xl object-cover border-2 border-white/40 shadow-md">
                        @else
                            <div class="w-16 h-16 rounded-2xl bg-white/20 flex items-center justify-center text-white text-2xl font-black border-2 border-white/20">
                                {{ substr($professor->nome, 0, 1) }}
                            </div>
                        @endif
                        <div class="absolute -bottom-1.5 -right-1.5 bg-emerald-500 text-white p-1 rounded-lg shadow flex items-center justify-center">
                            <ion-icon name="shield-checkmark" class="text-xs"></ion-icon>
                        </div>
                    </div>

                    <div class="text-white">
                        <span class="text-[10px] font-bold uppercase tracking-widest text-indigo-200">Minha Equipe de Trabalho</span>
                        <h2 class="text-xl md:text-2xl font-black tracking-tight leading-snug">
                            {{ $minhaEquipe->equipe->nome }}
                        </h2>
                        <div class="flex items-center gap-1.5 mt-1 text-indigo-100 text-xs md:text-sm font-medium">
                            <ion-icon name="construct-outline" class="text-indigo-300"></ion-icon>
                            <span>Tarefa: <strong>{{ $minhaEquipe->tarefa ?? 'Colaborador Geral' }}</strong></span>
                        </div>
                    </div>
                </div>

                <div class="flex flex-col items-center md:items-end w-full md:w-auto shrink-0">
                    @if(!$minhaEquipe->realizado)
                        <div class="flex items-center gap-2 px-4 py-2 bg-amber-400 text-amber-950 rounded-xl font-bold text-xs uppercase tracking-wider shadow-sm">
                            <ion-icon name="time" class="text-base"></ion-icon>
                            Tarefa Pendente
                        </div>
                    @else
                        <div class="flex flex-col items-center md:items-end">
                            <div class="flex items-center gap-2 px-4 py-2 bg-emerald-400 text-emerald-950 rounded-xl font-bold text-xs uppercase tracking-wider shadow-sm">
                                <ion-icon name="checkmark-circle" class="text-base"></ion-icon>
                                Tarefa Concluída
                            </div>
                            @if($minhaEquipe->dt_realizado)
                                <span class="text-[10px] text-indigo-200 mt-1.5 font-bold uppercase tracking-wider opacity-80">
                                    Finalizado em {{ $minhaEquipe->dt_realizado->format('d/m H:i') }}
                                </span>
                            @endif
                        </div>
                    @endif
                </div>
            </div>
        </div>
    @endif

    {{-- ESCALA DE PROFESSORES --}}
    <div class="bg-white rounded-3xl shadow-sm border border-slate-200/80 overflow-hidden mb-8">
        <div class="p-5 md:p-6 border-b border-slate-100 flex justify-between items-center bg-slate-50/50">
            <h2 class="text-base md:text-lg font-black text-slate-800 flex items-center gap-2">
                <ion-icon name="school" class="text-indigo-600"></ion-icon> Escala de Professores
            </h2>
            <span class="text-xs font-bold text-slate-400 bg-white px-2.5 py-1 rounded-full border border-slate-200/60">
                {{ $evento->escalaEventos->count() }} escalados
            </span>
        </div>

        <div class="p-4 md:p-6">
            @if($evento->escalaEventos->count() > 0)
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                    @foreach($evento->escalaEventos as $escala_evento)
                        <div class="p-4 rounded-2xl border border-slate-100 bg-slate-50/40 hover:bg-slate-50 hover:border-slate-200 transition-all flex items-center justify-between gap-3">
                            <div class="flex items-center gap-3 min-w-0">
                                <img src="{{ $escala_evento->classe->foto ? asset('storage/' . $escala_evento->classe->foto) : asset('images/default_class.png') }}" 
                                     class="w-11 h-11 rounded-xl object-cover shadow-sm shrink-0">
                                <div class="min-w-0">
                                    <p class="font-bold text-slate-800 text-sm truncate leading-tight">
                                        {{ $escala_evento->professor->nome }}
                                    </p>
                                    <p class="text-xs text-slate-500 truncate mt-0.5">
                                        {{ $escala_evento->classe->nome }}
                                    </p>
                                </div>
                            </div>
                            <span class="px-2.5 py-1 bg-slate-200/70 text-slate-700 text-[10px] font-bold uppercase rounded-lg shrink-0">
                                {{ $escala_evento->status_label }}
                            </span>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-8 text-slate-400 text-sm font-medium">
                    Nenhum professor escalado para este evento.
                </div>
            @endif
        </div>
    </div>

    {{-- DUAS COLUNAS: CHECK-INS E INSCRIÇÕES --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">

        {{-- CHECK-INS --}}
        <div class="bg-white rounded-3xl shadow-sm border border-slate-200/80 overflow-hidden flex flex-col">
            <div class="p-5 border-b border-slate-100 flex justify-between items-center bg-blue-50/30">
                <h2 class="text-base font-black text-slate-800 flex items-center gap-2">
                    <ion-icon name="log-in-outline" class="text-blue-600 text-lg"></ion-icon> Check-ins
                </h2>
                <span class="text-[10px] font-bold text-blue-700 bg-blue-100/60 px-2.5 py-1 rounded-full border border-blue-200/50 uppercase tracking-wider">
                    {{ $evento->checkins->count() }} total
                </span>
            </div>

            <div class="max-h-[380px] overflow-y-auto divide-y divide-slate-100">
                @forelse($evento->checkins as $checkin)
                    <div class="p-3.5 px-5 hover:bg-slate-50/80 transition-colors flex items-center justify-between gap-3">
                        <div class="flex items-center gap-3">
                            <img src="{{ $checkin->crianca->foto ? asset('storage/' . $checkin->crianca->foto) : asset('images/default_kid.png') }}" class="w-9 h-9 rounded-full object-cover shrink-0">
                            <div>
                                <p class="text-xs font-bold text-slate-800">{{ $checkin->crianca->nome }}</p>
                                <p class="text-[10px] text-slate-400 mt-0.5">{{ $checkin->created_at->format('H:i') }} • {{ $checkin->classe->nome }}</p>
                            </div>
                        </div>
                        <span class="text-[10px] font-bold text-emerald-600 bg-emerald-50 px-2 py-0.5 rounded border border-emerald-200/60">
                            Presente
                        </span>
                    </div>
                @empty
                    <div class="p-8 text-center text-slate-400 text-xs font-medium">
                        Aguardando check-ins...
                    </div>
                @endforelse
            </div>
        </div>

        {{-- INSCRIÇÕES --}}
        <div class="bg-white rounded-3xl shadow-sm border border-slate-200/80 overflow-hidden flex flex-col">
            <div class="p-5 border-b border-slate-100 flex justify-between items-center bg-emerald-50/30">
                <h2 class="text-base font-black text-slate-800 flex items-center gap-2">
                    <ion-icon name="people-outline" class="text-emerald-600 text-lg"></ion-icon> Inscrições
                </h2>
                <span class="text-[10px] font-bold text-emerald-700 bg-emerald-100/60 px-2.5 py-1 rounded-full border border-emerald-200/50 uppercase tracking-wider">
                    {{ $evento->inscricoes->count() }} crianças
                </span>
            </div>

            <div class="max-h-[380px] overflow-y-auto divide-y divide-slate-100">
                @forelse($evento->inscricoes as $inscricao)
                    <div class="p-3.5 px-5 hover:bg-slate-50/80 transition-colors flex items-center justify-between gap-3">
                        <div class="flex items-center gap-3">
                            <img src="{{ $inscricao->crianca->foto ? asset('storage/' . $inscricao->crianca->foto) : asset('images/default_kid.png') }}" class="w-9 h-9 rounded-full object-cover shrink-0">
                            <div>
                                <p class="text-xs font-bold text-slate-800">{{ $inscricao->crianca->nome }}</p>
                                <span class="inline-block text-[9px] font-extrabold uppercase mt-0.5 px-1.5 py-0.5 rounded {{ $inscricao->status_pagamento_label == 'Pago' ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700' }}">
                                    {{ $inscricao->status_pagamento_label }}
                                </span>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="p-8 text-center text-slate-400 text-xs font-medium">
                        Nenhuma inscrição registrada ainda.
                    </div>
                @endforelse
            </div>
        </div>

    </div>

    {{-- BOTÃO VOLTAR --}}
    <div class="mt-10 flex justify-start">
        <a href="{{ url()->previous() }}" 
           class="inline-flex items-center gap-2 bg-slate-200/80 hover:bg-slate-300/80 text-slate-700 font-bold text-xs uppercase tracking-wider px-5 py-2.5 rounded-xl transition-all duration-200">
            <ion-icon name="arrow-back-outline" class="text-base"></ion-icon> Voltar
        </a>
    </div>

</main>
@endsection