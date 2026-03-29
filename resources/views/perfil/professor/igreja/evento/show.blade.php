@extends('perfil.layouts.base')

@section('titulo', 'Detalhes do Evento')

@section('conteudo')
@php use App\Enums\StatusEscala; @endphp

<main class="max-w-6xl mx-auto px-4 pb-16 mt-24">

    <div class="bg-white rounded-3xl shadow-sm border border-slate-200 overflow-hidden mb-8">
        <div class="flex flex-col md:flex-row">
            @if($evento->banner)
                <div class="md:w-1/3 h-64 md:h-auto overflow-hidden">
                    <img src="{{ asset('storage/' . $evento->banner) }}" alt="Banner" class="w-full h-full object-cover">
                </div>
            @endif
            <div class="p-8 flex-1">
                <div class="flex justify-between items-start">
                    <div>
                        <span class="px-3 py-1 bg-indigo-100 text-indigo-700 text-[10px] font-black uppercase tracking-widest rounded-full">
                            {{ $evento->tipo_evento_enum }}
                        </span>
                        <h1 class="text-4xl font-black text-slate-800 tracking-tight mt-3">{{ $evento->nome }}</h1>
                    </div>
                </div>
                <p class="text-slate-500 mt-4 leading-relaxed font-medium">{{ $evento->descricao }}</p>
                
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mt-8">
                    <div class="bg-slate-50 p-3 rounded-2xl">
                        <p class="text-[10px] uppercase font-black text-slate-400">Data Início</p>
                        <p class="text-sm font-bold text-slate-700">{{ $evento->dt_inicio_formatado }}</p>
                    </div>
                    <div class="bg-slate-50 p-3 rounded-2xl">
                        <p class="text-[10px] uppercase font-black text-slate-400">Hora Início</p>
                        <p class="text-sm font-bold text-slate-700">{{ $evento->hora_inicio_formatado }}</p>
                    </div>
                    
                    <div class="bg-slate-50 p-3 rounded-2xl">
                        <p class="text-[10px] uppercase font-black text-slate-400">Taxa</p>
                        <p class="text-sm font-bold text-emerald-600">{{ $evento->taxa_inscricao_formatado }}</p>
                    </div>
                    
                    <div class="bg-slate-50 p-3 rounded-2xl">
                        <p class="text-[10px] uppercase font-black text-slate-400">Término</p>
                        <p class="text-sm font-bold text-slate-700">{{ $evento->dt_fim_formatado }}</p>
                    </div>
                    <div class="bg-slate-50 p-3 rounded-2xl">
                        <p class="text-[10px] uppercase font-black text-slate-400">Hora Término</p>
                        <p class="text-sm font-bold text-slate-700">{{ $evento->hora_fim_formatado }}</p>
                    </div>
                    <div class="bg-slate-50 p-3 rounded-2xl">
                        <p class="text-[10px] uppercase font-black text-slate-400">Início das Inscrições</p>
                        <p class="text-sm font-bold text-slate-700">{{ $evento->dt_inicio_inscricoes_formatado }}</p>
                    </div>
                    <div class="bg-slate-50 p-3 rounded-2xl">
                        <p class="text-[10px] uppercase font-black text-slate-400">Fim das Inscrições</p>
                        <p class="text-sm font-bold text-slate-700">{{ $evento->dt_limite_inscricoes_formatado }}</p>
                    </div>
                    <div class="bg-slate-50 p-3 rounded-2xl">
                        <p class="text-[10px] uppercase font-black text-slate-400">Check-in</p>
                        <p class="text-sm font-bold text-slate-700">{{ $evento->checkin_somente_inscritos_label }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Equipe -->
    @if($minhaEquipe)
        <div class="bg-gradient-to-br from-indigo-600 to-indigo-800 rounded-3xl shadow-lg shadow-indigo-200 overflow-hidden mb-8 border border-indigo-500">
            <div class="p-6 md:p-8 flex flex-col md:flex-row items-center justify-between gap-6">
                <div class="flex items-center gap-6">
                    <div class="relative">
                        @if($professor->foto)
                            <img src="{{ asset('storage/' . $professor->foto) }}" class="w-16 h-16 rounded-2xl object-cover border-2 border-white/30 shadow-md">
                        @else
                            <div class="w-16 h-16 rounded-2xl bg-white/20 flex items-center justify-center text-white text-2xl font-black border-2 border-white/20">
                                {{ substr($professor->nome, 0, 1) }}
                            </div>
                        @endif
                        <div class="absolute -bottom-2 -right-2 bg-emerald-500 text-white p-1 rounded-lg shadow-lg flex">
                            <ion-icon name="shield-checkmark" class="text-sm"></ion-icon>
                        </div>
                    </div>

                    <div class="text-white">
                        <span class="text-[10px] font-black uppercase tracking-[0.2em] text-indigo-200 opacity-80">Minha Equipe de Trabalho</span>
                        <h2 class="text-2xl font-black tracking-tight leading-tight">Equipe de Trabalho: {{ $minhaEquipe->equipe->nome }}</h2>
                        <div class="flex items-center gap-2 mt-1">
                            <ion-icon name="construct-outline" class="text-indigo-300"></ion-icon>
                            <p class="text-indigo-100 font-medium text-sm">
                                Tarefa: {{ $minhaEquipe->tarefa ?? 'Colaborador Geral' }}
                            </p>
                        </div>
                    </div>
                </div>

                <div class="flex flex-col items-center md:items-end gap-3 w-full md:w-auto">
                    @if(!$minhaEquipe->realizado)
                        <div class="flex items-center gap-2 px-5 py-2.5 bg-amber-400 text-amber-950 rounded-2xl font-black text-xs uppercase tracking-wider shadow-xl shadow-amber-900/20">
                            <ion-icon name="time" class="text-lg"></ion-icon>
                            Tarefa Pendente
                        </div>
                    @else
                        <div class="flex flex-col items-center md:items-end">
                            <div class="flex items-center gap-2 px-5 py-2.5 bg-emerald-400 text-emerald-950 rounded-2xl font-black text-xs uppercase tracking-wider shadow-xl shadow-emerald-900/20">
                                <ion-icon name="checkmark-circle" class="text-lg"></ion-icon>
                                Tarefa Concluída
                            </div>
                            @if($minhaEquipe->dt_realizado)
                                <span class="text-[10px] text-indigo-200 mt-2 font-bold uppercase opacity-80">
                                    Finalizado em {{ $minhaEquipe->dt_realizado->format('d/m H:i') }}
                                </span>
                            @endif
                        </div>
                    @endif
                </div>
            </div>
        </div>
    @endif
    
    <!-- Escala de professores -->
    <div class="bg-white rounded-3xl shadow-sm border border-slate-200 overflow-hidden mb-8">
        <div class="p-6 border-b border-slate-100 flex justify-between items-center">
            <h2 class="text-lg font-black text-slate-700 flex items-center gap-2">
                <ion-icon name="school" class="text-blue-500"></ion-icon> Escala de Professores
            </h2>
            
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <tbody class="divide-y divide-slate-100">
                    @forelse($evento->escalaEventos as $escala_evento)
                        <tr class="hover:bg-slate-50 transition-colors">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-4">
                                    <img src="{{ $escala_evento->classe->foto ? asset('storage/' . $escala_evento->classe->foto) : asset('images/default_class.png') }}" 
                                         class="w-12 h-12 rounded-xl object-cover shadow-sm">
                                    <div>
                                        <p class="font-black text-slate-700 leading-none">{{ $escala_evento->professor->nome }}</p>
                                        <p class="text-xs text-slate-400 mt-1">{{ $escala_evento->classe->nome }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <span class="px-3 py-1 bg-slate-100 text-slate-600 text-[9px] font-black uppercase rounded-full">
                                    {{ $escala_evento->status_label }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-2">
                                    
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td class="px-6 py-8 text-center text-slate-400 font-medium">Nenhum professor escalado.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        
        <div class="bg-white rounded-3xl shadow-sm border border-slate-200 overflow-hidden">
            <div class="p-6 border-b border-slate-100 flex justify-between items-center bg-blue-50/30">
                <h2 class="text-lg font-black text-slate-700 flex items-center gap-2">
                    <ion-icon name="list" class="text-blue-500"></ion-icon> Check-ins
                </h2>
                <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">{{ $evento->checkins->count() }} total</span>
            </div>
            <div class="max-h-[400px] overflow-y-auto">
                <table class="w-full text-left">
                    <tbody class="divide-y divide-slate-100">
                        @forelse($evento->checkins as $checkin)
                            <tr class="hover:bg-slate-50 transition-colors">
                                <td class="px-4 py-3">
                                    <div class="flex items-center gap-3">
                                        <img src="{{ $checkin->crianca->foto ? asset('storage/' . $checkin->crianca->foto) : asset('images/default_kid.png') }}" class="w-10 h-10 rounded-full object-cover">
                                        <div>
                                            <p class="text-xs font-black text-slate-700">{{ $checkin->crianca->nome }}</p>
                                            <p class="text-[10px] text-slate-400">{{ $checkin->created_at->format('H:i') }} • {{ $checkin->classe->nome }}</p>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td class="px-6 py-8 text-center text-slate-400 text-xs">Aguardando check-ins...</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="bg-white rounded-3xl shadow-sm border border-slate-200 overflow-hidden">
            <div class="p-6 border-b border-slate-100 flex justify-between items-center bg-emerald-50/30">
                <h2 class="text-lg font-black text-slate-700 flex items-center gap-2">
                    <ion-icon name="people" class="text-emerald-600"></ion-icon> Inscrições
                </h2>
                <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">{{ $evento->inscricoes->count() }} crianças</span>
            </div>
            <div class="max-h-[400px] overflow-y-auto">
                <table class="w-full text-left">
                    <tbody class="divide-y divide-slate-100">
                        @forelse($evento->inscricoes as $inscricao)
                            <tr class="hover:bg-slate-50 transition-colors">
                                <td class="px-4 py-3">
                                    <div class="flex items-center justify-between">
                                        <div class="flex items-center gap-3">
                                            <img src="{{ $inscricao->crianca->foto ? asset('storage/' . $inscricao->crianca->foto) : asset('images/default_kid.png') }}" class="w-10 h-10 rounded-full object-cover">
                                            <div>
                                                <p class="text-xs font-black text-slate-700">{{ $inscricao->crianca->nome }}</p>
                                                <p class="text-[9px] font-bold {{ $inscricao->status_pagamento_label == 'Pago' ? 'text-emerald-500' : 'text-amber-500' }} uppercase">{{ $inscricao->status_pagamento_label }}</p>
                                            </div>
                                        </div>
                                        <div class="flex gap-1">
                                            
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td class="px-6 py-8 text-center text-slate-400 text-xs">Nenhuma inscrição ainda.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="mt-12 flex flex-col md:flex-row items-center justify-between gap-4">
        <div class="mt-6 flex justify-center  gap-4">
            <a href="{{ url()->previous() }}" 
                class="bg-gray-300 text-gray-800 font-medium px-4 py-2 rounded hover:bg-gray-400 duration-200">
                <ion-icon name="arrow-back"></ion-icon> Voltar
            </a>
        </div>
    </div>
</main>
@endsection