@extends('perfil.layouts.base')

@section('titulo', 'Eventos com Inscrições Abertas')

@section('conteudo')
<main class="max-w-6xl mx-auto px-4 pb-16 mt-20 md:mt-24">

    {{-- CABEÇALHO DA PÁGINA --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8">
        <div>
            <div class="flex items-center gap-2 mb-1">
                <span class="px-2.5 py-0.5 bg-emerald-100 text-emerald-800 text-[10px] font-black uppercase tracking-wider rounded-md border border-emerald-200">
                    Disponíveis
                </span>
                <span class="text-xs font-bold text-slate-400">• {{ $igreja->nome ?? 'Sua Igreja' }}</span>
            </div>
            <h1 class="text-2xl md:text-3xl font-black text-slate-800 tracking-tight">
                Eventos com Inscrições Abertas
            </h1>
            <p class="text-slate-500 text-xs md:text-sm mt-1">
                Confira os eventos disponíveis para inscrições e acompanhe as escalas.
            </p>
        </div>

        {{-- BOTÃO VOLTAR OU AÇÃO SECUNDÁRIA --}}
        <a href="{{ url()->previous() }}" 
           class="inline-flex items-center justify-center gap-2 bg-white hover:bg-slate-50 text-slate-700 border border-slate-200/80 font-bold text-xs uppercase tracking-wider px-4 py-2.5 rounded-xl shadow-sm transition-all shrink-0">
            <ion-icon name="arrow-back-outline" class="text-base"></ion-icon>
            Voltar
        </a>
    </div>

    {{-- LISTA DE EVENTOS (GRID RESPONSIVO) --}}
    @if($eventos->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($eventos as $evento)
                <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm hover:shadow-md transition-all duration-300 overflow-hidden flex flex-col justify-between group">
                    
                    <div>
                        {{-- BANNER OU CAPA DO EVENTO --}}
                        <div class="relative h-48 w-full bg-slate-100 overflow-hidden">
                            @if($evento->banner)
                                <img src="{{ asset('storage/' . $evento->banner) }}" 
                                     alt="{{ $evento->nome }}" 
                                     class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                            @else
                                <div class="w-full h-full bg-gradient-to-br from-indigo-500 to-indigo-700 flex items-center justify-center text-white/30">
                                    <ion-icon name="calendar" class="text-6xl"></ion-icon>
                                </div>
                            @endif

                            {{-- BADGE DO TIPO DE EVENTO SOBRE A IMAGEM --}}
                            <div class="absolute top-3 left-3">
                                <span class="px-2.5 py-1 bg-white/90 backdrop-blur-md text-indigo-700 text-[10px] font-black uppercase tracking-wider rounded-lg shadow-sm border border-white/50">
                                    {{ $evento->tipo_evento_enum ?? 'Evento' }}
                                </span>
                            </div>

                            {{-- BADGE DA TAXA --}}
                            <div class="absolute top-3 right-3">
                                <span class="px-2.5 py-1 bg-emerald-500/90 backdrop-blur-md text-white text-[11px] font-extrabold rounded-lg shadow-sm">
                                    {{ $evento->taxa_inscricao_formatado ?? 'Gratuito' }}
                                </span>
                            </div>
                        </div>

                        {{-- CONTEÚDO DO CARD --}}
                        <div class="p-5">
                            <h2 class="text-lg font-black text-slate-800 leading-snug group-hover:text-indigo-600 transition-colors line-clamp-2">
                                {{ $evento->nome }}
                            </h2>

                            @if($evento->descricao)
                                <p class="text-xs text-slate-500 mt-2 line-clamp-2 font-normal leading-relaxed">
                                    {{ $evento->descricao }}
                                </p>
                            @endif

                            {{-- METADADOS (DATAS E HORÁRIOS) --}}
                            <div class="mt-4 space-y-2 border-t border-slate-100 pt-3">
                                {{-- Data do Evento --}}
                                <div class="flex items-center gap-2 text-xs text-slate-600">
                                    <ion-icon name="calendar-outline" class="text-indigo-500 text-sm shrink-0"></ion-icon>
                                    <span class="font-medium">
                                        {{ $evento->dt_inicio_formatado }}
                                        @if($evento->dt_fim_formatado && $evento->dt_fim_formatado != $evento->dt_inicio_formatado)
                                            até {{ $evento->dt_fim_formatado }}
                                        @endif
                                    </span>
                                </div>

                                {{-- Horário --}}
                                <div class="flex items-center gap-2 text-xs text-slate-600">
                                    <ion-icon name="time-outline" class="text-indigo-500 text-sm shrink-0"></ion-icon>
                                    <span class="font-medium">
                                        {{ $evento->hora_inicio_formatado }} às {{ $evento->hora_fim_formatado }}
                                    </span>
                                </div>

                                {{-- Período de Inscrição --}}
                                <div class="flex items-center gap-2 text-[11px] text-amber-700 bg-amber-50/80 p-2 rounded-xl border border-amber-200/50 mt-2">
                                    <ion-icon name="ticket-outline" class="text-amber-600 text-sm shrink-0"></ion-icon>
                                    <span>Inscrições até <strong>{{ $evento->dt_limite_inscricoes_formatado }}</strong></span>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- RODAPÉ DO CARD / BOTÃO DE AÇÃO --}}
                    <div class="p-5 pt-0">
                        <a href="{{ route('perfil.coordenador.igreja.evento.show', ['coordenador' => $coordenador->id, 'igreja' => $igreja->id, 'evento' => $evento->id]) }}" 
                           class="w-full inline-flex items-center justify-center gap-2 bg-indigo-600 hover:bg-indigo-700 active:bg-indigo-800 text-white font-bold text-xs uppercase tracking-wider py-3 px-4 rounded-2xl shadow-sm transition-all duration-200">
                            <span>Ver Detalhes</span>
                            <ion-icon name="arrow-forward-outline" class="text-sm"></ion-icon>
                        </a>
                    </div>

                </div>
            @endforeach
        </div>
    @else
        {{-- STATE VAZIO --}}
        <div class="bg-white rounded-3xl border border-slate-200/80 p-8 md:p-12 text-center max-w-md mx-auto my-12">
            <div class="w-16 h-16 bg-slate-100 text-slate-400 rounded-2xl flex items-center justify-center mx-auto mb-4">
                <ion-icon name="calendar-outline" class="text-3xl"></ion-icon>
            </div>
            <h3 class="text-base font-black text-slate-700">Nenhum evento com inscrições abertas</h3>
            <p class="text-xs text-slate-400 mt-1 leading-relaxed">
                No momento não existem eventos cadastrados com o período de inscrição ativo para esta igreja.
            </p>
        </div>
    @endif

</main>
@endsection