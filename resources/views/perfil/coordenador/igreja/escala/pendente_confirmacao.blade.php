@extends('perfil.layouts.base')

@section('titulo', 'Escalas Pendentes')

@section('conteudo')
<main class="max-w-5xl mx-auto mt-12 mb-12 px-4">
    
    @component('msg_feedback_session') @endcomponent

    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
        <div>
            <h1 class="text-2xl font-black text-gray-800 tracking-tight">
                Pendências de <span class="text-amber-500">Confirmação</span>
            </h1>
            <p class="text-sm font-bold text-gray-400 uppercase tracking-widest mt-1">
                Professores que ainda não visualizaram ou confirmaram a escala
            </p>
        </div>
        
        <div class="flex gap-2">
            <span class="bg-amber-100 text-amber-700 px-4 py-2 rounded-2xl text-xs font-black uppercase tracking-tighter shadow-sm border border-amber-200">
                {{ count($escalas_culto) + count($escalas_evento) }} Total Pendente
            </span>
        </div>
    </div>

    <div class="mb-12">
        <div class="flex items-center gap-3 mb-6">
            <div class="h-8 w-1.5 bg-green-500 rounded-full"></div>
            <h2 class="text-lg font-black text-gray-700 tracking-tight uppercase text-sm">Escalas de Cultos</h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($escalas_culto as $escala)
                <div class="bg-white rounded-3xl shadow-xl shadow-gray-200/50 border border-gray-100 overflow-hidden hover:border-amber-200 transition-all group">
                    <div class="p-6">
                        <div class="flex items-center gap-4 mb-4">
                            <div class="relative">
                                @if($escala->culto->banner)
                                    <img src="{{ asset('storage/' . $escala->culto->banner) }}" class="w-14 h-14 rounded-2xl object-cover shadow-md">
                                @else
                                    <div class="w-14 h-14 rounded-2xl bg-gray-100 flex items-center justify-center text-gray-400">
                                        <ion-icon name="calendar" class="text-2xl"></ion-icon>
                                    </div>
                                @endif
                                <div class="absolute -top-2 -right-2 bg-amber-500 w-5 h-5 rounded-full border-2 border-white animate-pulse"></div>
                            </div>
                            <div>
                                <h3 class="font-black text-gray-800 leading-tight">{{ $escala->culto->nome }}</h3>
                                <p class="text-[10px] font-bold text-green-600 uppercase tracking-wider">{{ $escala->classe->nome }}</p>
                            </div>
                        </div>

                        <div class="space-y-3 mb-6">
                            <div class="flex items-center gap-2 text-gray-500">
                                <ion-icon name="time-outline" class="text-lg text-gray-400"></ion-icon>
                                <span class="text-xs font-bold">{{ $escala->dt_escala_formatado }}</span>
                                <span class="text-[10px] bg-gray-100 px-2 py-0.5 rounded-lg text-gray-400 font-black uppercase">{{ $escala->culto->dia_semana_enum }}</span>
                            </div>
                            <div class="flex items-center gap-2 text-gray-500">
                                <ion-icon name="person-circle-outline" class="text-lg text-gray-400"></ion-icon>
                                <span class="text-xs font-medium">Professor: <strong class="text-gray-700 font-black">{{ $escala->professor->nome }}</strong></span>
                            </div>
                        </div>

                        <div class="pt-4 border-t border-gray-50 flex items-center justify-between">
                            <span class="text-[10px] font-black text-amber-600 bg-amber-50 px-3 py-1 rounded-full uppercase tracking-tighter border border-amber-100">
                                {{ $escala->status_label }}
                            </span>
                            
                            <a href="{{ route('perfil.coordenador.igreja.escala.substituir', ['coordenador' => $coordenador, 'igreja' => $igreja, 'escala' => $escala]) }}" 
                               class="text-[10px] font-black text-gray-400 hover:text-amber-500 uppercase tracking-widest transition-colors flex items-center gap-1">
                                <ion-icon name="swap-horizontal" class="text-sm"></ion-icon>
                                Substituir
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-full bg-gray-50 border-2 border-dashed border-gray-200 rounded-3xl p-10 text-center">
                    <p class="text-gray-400 font-bold uppercase tracking-widest text-xs">Nenhuma escala pendente de culto</p>
                </div>
            @endforelse
        </div>
    </div>

    <div class="mb-12">
        <div class="flex items-center gap-3 mb-6">
            <div class="h-8 w-1.5 bg-amber-500 rounded-full"></div>
            <h2 class="text-lg font-black text-gray-700 tracking-tight uppercase text-sm">Escalas de Eventos</h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($escalas_evento as $escala)
                <div class="bg-white rounded-3xl shadow-xl shadow-gray-200/50 border-l-4 border-l-amber-500 border-y border-r border-gray-100 p-6">
                    <div class="flex gap-4 items-start mb-4">
                        @if($escala->evento->banner)
                            <img src="{{ asset('storage/' . $escala->evento->banner) }}" class="w-12 h-12 rounded-xl object-cover shadow-sm">
                        @endif
                        <div>
                            <h3 class="font-black text-gray-800 leading-none">{{ $escala->evento->nome }}</h3>
                            <p class="text-[9px] font-bold text-amber-600 uppercase mt-1">{{ $escala->dt_evento_formatado }}</p>
                        </div>
                    </div>
                    <p class="text-xs font-medium text-gray-500">Classe: <span class="text-gray-800 font-bold">{{ $escala->classe->nome }}</span></p>
                    <p class="text-xs font-medium text-gray-500">Professor: <span class="text-gray-800 font-bold">{{ $escala->professor->nome }}</span></p>
                </div>
            @empty
                <div class="col-span-full py-6 text-center text-gray-400 font-bold text-xs uppercase tracking-widest italic">
                    Nenhuma escala pendente de eventos
                </div>
            @endforelse
        </div>
    </div>

    <div class="flex justify-center mt-12">
        <a href="{{ route('perfil.coordenador.igreja.escala.index', ['coordenador' => $coordenador, 'igreja' => $igreja]) }}" 
           class="inline-flex items-center gap-2 bg-gray-100 hover:bg-gray-200 text-gray-500 px-10 py-4 rounded-2xl font-black uppercase tracking-widest text-xs transition-all active:scale-95">
            <ion-icon name="arrow-back" class="text-lg"></ion-icon>
            Voltar para Escalas
        </a>
    </div>
</main>
@endsection