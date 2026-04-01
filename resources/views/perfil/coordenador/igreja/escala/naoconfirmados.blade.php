@extends('perfil.layouts.base')

@section('titulo', 'Escalas não Confirmadas')

@section('conteudo')

<main class="max-w-5xl mx-auto mt-12 mb-12 px-4">
    @component('msg_feedback_session') @endcomponent

    <div class="bg-white rounded-3xl p-8 shadow-sm border border-gray-100 mb-8">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-black text-slate-800 tracking-tight">
                    Negativa de <span class="text-red-500">Confirmação</span>
                </h1>
                <p class="text-sm font-bold text-slate-400 uppercase tracking-widest mt-1">Acompanhe professores que não poderão comparecer a escala.</p>
            </div>
            <div class="flex items-center gap-2 bg-red-50 px-4 py-2 rounded-2xl border border-red-100">
                <ion-icon name="alert-circle" class="text-red-500 text-xl"></ion-icon>
                <span class="text-red-700 font-black text-xs uppercase">{{ count($escalas_culto) + count($escalas_evento) }} negadas</span>
            </div>
        </div>
    </div>

    <div class="mb-10">
        <div class="flex items-center gap-3 mb-6">
            <span class="h-8 w-1.5 bg-cyan-500 rounded-full"></span>
            <h2 class="text-sm font-black text-slate-500 uppercase tracking-widest">Escalas de Cultos</h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($escalas_culto as $escala)
                <div class="bg-white rounded-3xl border border-slate-100 shadow-xl shadow-slate-200/50 overflow-hidden group hover:border-amber-300 transition-all">
                    <div class="p-6">
                        <div class="flex items-center gap-4 mb-5">
                            <div class="relative">
                                @if($escala->culto->banner)
                                    <img src="{{ asset('storage/' . $escala->culto->banner) }}" class="w-14 h-14 rounded-2xl object-cover shadow-sm">
                                @else
                                    <div class="w-14 h-14 rounded-2xl bg-slate-100 flex items-center justify-center text-slate-400">
                                        <ion-icon name="calendar-outline" class="text-2xl"></ion-icon>
                                    </div>
                                @endif
                                <div class="absolute -top-1 -right-1 w-4 h-4 bg-amber-500 border-2 border-white rounded-full animate-pulse"></div>
                            </div>
                            <div>
                                <h3 class="font-black text-slate-800 leading-tight">{{ $escala->culto->nome }}</h3>
                                <p class="text-[10px] font-bold text-cyan-600 uppercase tracking-tighter">{{ $escala->classe->nome }}</p>
                            </div>
                        </div>

                        <div class="space-y-3 mb-6">
                            <div class="flex items-center gap-3 text-slate-500 text-xs font-bold">
                                <ion-icon name="time-outline" class="text-lg text-slate-300"></ion-icon>
                                <span>{{ $escala->dt_escala_formatado }} <span class="text-slate-300 mx-1">|</span> {{ $escala->culto->dia_semana_enum }}</span>
                            </div>
                            <div class="flex items-center gap-3 text-slate-500 text-xs font-bold">
                                <ion-icon name="person-outline" class="text-lg text-slate-300"></ion-icon>
                                <span>Professor: <span class="text-slate-800 font-black">{{ $escala->professor->nome }}</span></span>
                            </div>
                        </div>

                        <div class="flex items-center justify-between pt-4 border-t border-slate-50">
                            <span class="text-[10px] font-black bg-amber-100 text-amber-700 px-3 py-1 rounded-lg uppercase">
                                {{ $escala->status_label }}
                            </span>
                            <a href="{{ route('perfil.coordenador.igreja.escala.substituir', ['coordenador' => $coordenador, 'igreja' => $igreja, 'escala' => $escala]) }}" 
                               class="flex items-center gap-1 text-[10px] font-black text-slate-400 hover:text-amber-600 transition-colors uppercase tracking-widest">
                                <ion-icon name="swap-horizontal-outline" class="text-sm"></ion-icon>
                                Substituir
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-full py-12 text-center bg-slate-50 rounded-3xl border-2 border-dashed border-slate-200">
                    <p class="text-slate-400 font-bold uppercase tracking-widest text-xs">Nenhuma escala pendente de culto</p>
                </div>
            @endforelse
        </div>
    </div>

    <div class="mb-12">
        <div class="flex items-center gap-3 mb-6">
            <span class="h-8 w-1.5 bg-indigo-500 rounded-full"></span>
            <h2 class="text-sm font-black text-slate-500 uppercase tracking-widest">Escalas de Eventos</h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($escalas_evento as $escala)
                <div class="bg-white rounded-3xl border border-slate-100 shadow-md p-6 border-l-4 border-l-indigo-500">
                    <div class="flex items-center gap-4 mb-4">
                        @if($escala->evento->banner)
                            <img src="{{ asset('storage/' . $escala->evento->banner) }}" class="w-12 h-12 rounded-xl object-cover">
                        @endif
                        <div>
                            <h3 class="font-black text-slate-800 leading-tight">{{ $escala->evento->nome }}</h3>
                            <p class="text-[10px] font-bold text-indigo-600 uppercase">{{ $escala->dt_evento_formatado }}</p>
                        </div>
                    </div>
                    <div class="text-xs font-bold text-slate-500 space-y-1 mb-4">
                        <p>Professor: <span class="text-slate-800 font-black">{{ $escala->professor->nome }}</span></p>
                        <p>Classe: <span class="text-slate-800 font-black">{{ $escala->classe->nome }}</span></p>
                    </div>
                    <span class="text-[10px] font-black bg-amber-100 text-amber-700 px-3 py-1 rounded-lg uppercase">
                        {{ $escala->status_label }}
                    </span>
                </div>
            @empty
                <div class="col-span-full py-8 text-center text-slate-300 font-bold uppercase tracking-widest text-[10px]">
                    Nenhum evento pendente
                </div>
            @endforelse
        </div>
    </div>

    <div class="flex justify-center">
        <a href="{{ route('perfil.coordenador.igreja.escala.index', ['coordenador' => $coordenador, 'igreja' => $igreja]) }}" 
           class="inline-flex items-center gap-2 bg-slate-800 hover:bg-slate-900 text-white px-12 py-4 rounded-2xl font-black uppercase tracking-widest text-xs transition-all shadow-xl shadow-slate-200 active:scale-95">
            <ion-icon name="arrow-back" class="text-lg"></ion-icon>
            Voltar para Escalas
        </a>
    </div>
</main>

@endsection