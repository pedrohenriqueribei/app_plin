@extends('perfil.layouts.base')

@section('titulo', 'Detalhes da Reunião')

@section('conteudo')

<main class="max-w-5xl mx-auto mt-12 mb-20 px-4">
    <div class="bg-white rounded-[2rem] shadow-2xl shadow-gray-200/50 border border-gray-100 overflow-hidden">
        
        {{-- Header --}}
        <div class="relative p-8 md:p-12 bg-gradient-to-br from-gray-50 via-white to-white border-b border-gray-100">
            <div class="flex flex-col md:flex-row justify-between items-start gap-6">
                <div class="space-y-4">
                    <span class="inline-flex items-center px-3 py-1 rounded-lg bg-orange-50 text-orange-700 text-[10px] font-black uppercase tracking-widest">
                        <svg class="w-3 h-3 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
                        {{ $reuniao->tipo }}
                    </span>
                    
                    <h1 class="text-4xl font-black text-gray-900 leading-tight tracking-tight">
                        {{ $reuniao->titulo }}
                    </h1>

                    <div class="flex flex-wrap items-center gap-y-2 gap-x-6 text-gray-500 font-semibold">
                        <div class="flex items-center">
                            <div class="w-8 h-8 rounded-full bg-orange-100 text-orange-600 flex items-center justify-center mr-3">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            </div>
                            {{ $reuniao->data->translatedFormat('d \d\e F, Y') }}
                        </div>
                        <div class="flex items-center">
                            <div class="w-8 h-8 rounded-full bg-orange-100 text-orange-600 flex items-center justify-center mr-3">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            </div>
                            {{ $reuniao->hora_inicio->format('H:i') }} @if($reuniao->hora_fim) — {{ $reuniao->hora_fim->format('H:i') }} @endif
                        </div>
                    </div>
                </div>

                {{-- Status --}}
                @php
                    $statusConfig = match($reuniao->status) {
                        'agendada' => ['bg' => 'bg-blue-50', 'text' => 'text-blue-700', 'dot' => 'bg-blue-400'],
                        'realizada' => ['bg' => 'bg-emerald-50', 'text' => 'text-emerald-700', 'dot' => 'bg-emerald-400'],
                        'cancelada' => ['bg' => 'bg-rose-50', 'text' => 'text-rose-700', 'dot' => 'bg-rose-400'],
                        default => ['bg' => 'bg-gray-50', 'text' => 'text-gray-600', 'dot' => 'bg-gray-400'],
                    };
                @endphp
                <div class="inline-flex items-center {{ $statusConfig['bg'] }} {{ $statusConfig['text'] }} px-5 py-2.5 rounded-2xl border border-white shadow-sm font-black text-[10px] uppercase tracking-widest">
                    <span class="w-2 h-2 rounded-full {{ $statusConfig['dot'] }} mr-2.5 @if($reuniao->status == 'agendada') animate-pulse @endif"></span>
                    {{ $reuniao->status }}
                </div>
            </div>
            <span class="text-gray-400 font-semibold text-sm">
                Reunião Criada por: {{ $reuniao->coordenador->nome  }}
            </span>
        </div>

        <div class="p-8 md:p-12">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-16">
                
                <div class="lg:col-span-2 space-y-12">
                    {{-- Localização --}}
                    <section>
                        <h2 class="text-xs font-black uppercase text-gray-400 tracking-[0.2em] mb-6 flex items-center">
                            <span class="w-6 h-[2px] bg-orange-200 mr-3"></span>
                            Localização
                        </h2>
                        @if($reuniao->online)
                            <div class="relative group bg-gray-900 p-8 rounded-[2.5rem] text-white shadow-2xl overflow-hidden">
                                <div class="relative z-10 flex flex-col md:flex-row justify-between items-center gap-6">
                                    <div class="flex items-center gap-5">
                                        <div class="bg-orange-500 p-4 rounded-2xl shadow-lg shadow-orange-500/20">
                                            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                                        </div>
                                        <div>
                                            <p class="text-xl font-black">Ambiente Virtual</p>
                                            <p class="text-gray-400 font-medium">Link de acesso exclusivo</p>
                                        </div>
                                    </div>
                                    @if($reuniao->link_reuniao)
                                        <div class="flex gap-2 w-full md:w-auto">
                                            <a href="{{ $reuniao->link_reuniao }}" target="_blank" class="flex-1 md:flex-none px-8 py-4 bg-white text-gray-900 font-black rounded-2xl text-sm transition-all hover:bg-orange-500 hover:text-white text-center">
                                                Acessar Sala
                                            </a>
                                        </div>
                                    @endif
                                </div>
                                <div class="absolute -right-10 -bottom-10 w-40 h-40 bg-orange-500/10 rounded-full blur-3xl"></div>
                            </div>
                        @else
                            <div class="flex items-center gap-5 p-8 bg-gray-50 rounded-[2.5rem] border border-gray-100 transition-all hover:border-orange-200">
                                <div class="bg-white p-4 rounded-2xl shadow-sm text-orange-500 border border-gray-100">
                                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.828a2 2 0 01-2.828 0L6.757 16.657a8 8 0 1110.9 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                </div>
                                <div>
                                    <p class="text-lg font-black text-gray-800">{{ $reuniao->local ?? 'Local não definido' }}</p>
                                    <p class="text-xs text-orange-500 font-black uppercase tracking-widest">Presencial</p>
                                </div>
                            </div>
                        @endif
                    </section>

                    {{-- Descrição --}}
                    @if($reuniao->descricao)
                    <section>
                        <h2 class="text-xs font-black uppercase text-gray-400 tracking-[0.2em] mb-6 flex items-center">
                            <span class="w-6 h-[2px] bg-orange-200 mr-3"></span>
                            Pauta & Objetivos
                        </h2>
                        <div class="bg-orange-50/30 p-8 rounded-[2.5rem] border border-orange-100/50">
                            <p class="text-gray-700 leading-relaxed text-lg font-medium italic">
                                "{{ $reuniao->descricao }}"
                            </p>
                        </div>
                    </section>
                    @endif
                </div>

                {{-- Participantes --}}
                <div class="space-y-6">
                    <div class="bg-gray-50 rounded-[2.5rem] p-8 border border-gray-100 sticky top-8">
                        <div class="flex items-center justify-between mb-10">
                            <h2 class="text-xs font-black uppercase text-gray-400 tracking-widest">Participantes</h2>
                            <span class="bg-gray-900 text-white px-3 py-1 rounded-lg text-[10px] font-black">
                                {{ str_pad($reuniao->participantes->count(), 2, '0', STR_PAD_LEFT) }}
                            </span>
                        </div>

                        @if($reuniao->participantes->count())
                            <div class="space-y-6">
                                @foreach($reuniao->participantes as $participante)
                                    <div class="flex items-center justify-between group">
                                        <div class="flex items-center gap-4">
                                            <div class="w-12 h-12 rounded-2xl bg-white border border-gray-200 flex items-center justify-center font-black text-orange-500 shadow-sm transition-all group-hover:bg-orange-500 group-hover:text-white group-hover:rotate-3">
                                                @if($participante->participante->foto)
                                                    <img src="{{ asset('storage/' . $participante->participante->foto) }}" 
                                                        alt="{{ $participante->participante->nome }}"
                                                        class="w-12 h-12 rounded-xl object-cover shadow-sm ring-2 ring-transparent group-hover:ring-sky-500 transition-all duration-300">
                                                @else
                                                    <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-gray-100 to-gray-200 flex items-center justify-center text-gray-400 font-bold text-lg shadow-sm group-hover:from-sky-500 group-hover:to-sky-600 group-hover:text-white transition-all duration-300 uppercase">
                                                        {{ substr($participante->participante->nome, 0, 1) }}
                                                    </div>
                                                @endif
                                            </div>
                                            <div>
                                                <p class="text-sm font-black text-gray-900 leading-none mb-1.5">{{ $participante->nome }}</p>
                                                <div class="flex items-center">
                                                    <span class="w-1.5 h-1.5 rounded-full {{ $participante->confirmado ? 'bg-emerald-500' : 'bg-amber-400' }} mr-2"></span>
                                                    <p class="text-[10px] font-black uppercase tracking-tighter text-gray-400">
                                                        {{ $participante->status == 'confirmado' ? 'Confirmado' : 'Pendente' }}
                                                    </p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="text-center py-10">
                                <div class="w-16 h-16 bg-white rounded-2xl flex items-center justify-center mx-auto mb-4 border border-gray-100">
                                    <svg class="w-8 h-8 text-gray-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                                </div>
                                <p class="text-gray-400 text-xs font-bold uppercase tracking-widest">Lista vazia</p>
                            </div>
                        @endif
                        
                        <a href="{{ route('perfil.coordenador.igreja.reuniao.participantes.index', ['coordenador' => $coordenador, 'igreja' => $igreja, 'reuniao' => $reuniao ]) }}">
                            <button class="w-full mt-8 py-4 bg-white border-2 border-dashed border-gray-200 rounded-2xl text-gray-400 text-xs font-black uppercase tracking-widest hover:border-orange-300 hover:text-orange-500 transition-all">
                                + Convidar Pessoas
                            </button>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        {{-- Footer --}}
        <div class="px-8 py-8 bg-gray-50 border-t border-gray-100 flex flex-col md:flex-row justify-between items-center gap-6">
            <a href="{{ route('perfil.coordenador.igreja.agenda.index', [$coordenador, $igreja]) }}"
               class="flex items-center text-gray-400 font-black uppercase text-xs tracking-widest hover:text-gray-900 transition group">
                <svg class="w-5 h-5 mr-3 transform group-hover:-translate-x-2 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                Voltar
            </a>

            <div class="flex items-center gap-4 w-full md:w-auto">
                {{-- 
                    <a href="#" class="flex-1 md:flex-none text-center px-10 py-4 bg-white border border-gray-200 text-gray-900 rounded-2xl font-black uppercase text-xs tracking-widest hover:bg-gray-50 transition shadow-sm">
                        Imprimir
                    </a>
                --}}
                <a href="{{ route('perfil.coordenador.igreja.reuniao.edit', ['coordenador' => $coordenador, 'igreja' => $igreja,'reuniao' => $reuniao]) }}" class="flex-1 md:flex-none text-center px-10 py-4 bg-gray-900 text-white rounded-2xl font-black uppercase text-xs tracking-widest hover:bg-orange-600 transition shadow-xl shadow-gray-200">
                    Editar Reunião
                </a>
            </div>
        </div>
    </div>
</main>
@endsection