@extends('perfil.layouts.base')

@section('titulo', 'Eventos da Igreja')

@section('conteudo')

<main class="max-w-5xl mx-auto mt-12 mb-20 px-4">
    
    @component('msg_feedback_session')
    @endcomponent

    {{-- Cabeçalho --}}
    <div class="mb-10 text-center md:text-left">
        <h2 class="text-3xl font-black text-gray-900 tracking-tight">Inscrições Abertas</h2>
        <div class="flex items-center justify-center md:justify-start gap-2 mt-2">
            <span class="w-8 h-[2px] bg-indigo-500"></span>
            <p class="text-[10px] font-black uppercase text-gray-400 tracking-[0.2em]">{{ $igreja->nome }}</p>
        </div>
    </div>

    {{-- Grid de Eventos --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        @forelse ($eventos as $evento)
            <div class="group bg-white rounded-[2.5rem] shadow-xl shadow-gray-200/50 border border-gray-100 overflow-hidden flex flex-col transition-all duration-300 hover:-translate-y-2 hover:shadow-2xl hover:shadow-indigo-100">
                
                {{-- Banner/Imagem --}}
                <div class="relative h-48 overflow-hidden">
                    @if($evento->banner)
                        <img src="{{ asset('storage/' . $evento->banner) }}" alt="Banner" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                    @else
                        <div class="w-full h-full bg-slate-100 flex items-center justify-center text-slate-300">
                            <ion-icon name="image-outline" class="text-5xl"></ion-icon>
                        </div>
                    @endif
                    
                    {{-- Badge de Categoria --}}
                    <div class="absolute top-4 left-4 bg-white/90 backdrop-blur-sm px-3 py-1 rounded-full shadow-sm">
                        <p class="text-[9px] font-black text-indigo-600 uppercase tracking-widest">{{ $evento->tipo_evento_enum }}</p>
                    </div>
                </div>

                {{-- Conteúdo do Card --}}
                <div class="p-8 flex-1 flex flex-col">
                    <h3 class="text-xl font-black text-gray-800 leading-tight mb-4 group-hover:text-indigo-600 transition-colors line-clamp-2">
                        {{ $evento->nome }}
                    </h3>

                    <div class="space-y-4 mb-8">
                        {{-- Data do Evento --}}
                        <div class="flex items-center gap-3">
                            <ion-icon name="hourglass" class="text-orange-400 text-xl"></ion-icon>
                            <div>
                                <p class="text-[9px] font-black text-gray-300 uppercase tracking-tighter">Inscrições até</p>
                                <p class="text-xs font-bold text-gray-700">{{ $evento->dt_limite_inscricoes_formatado }}</p>
                            </div>
                        </div>
                        {{-- Início do Evento --}}
                        <div class="flex items-center gap-3">
                            <ion-icon name="time" class="text-emerald-400 text-xl"></ion-icon>
                            <div>
                                <p class="text-[9px] font-black text-gray-300 uppercase tracking-tighter">Início do Evento</p>
                                <p class="text-xs font-bold text-gray-700">{{ $evento->dt_inicio_formatado }} às {{ $evento->hora_inicio_formatado }}</p>
                            </div>
                        </div>

                        {{-- Encerramento do evento --}}
                        <div class="flex items-center gap-3">
                            <ion-icon name="time" class="text-rose-400 text-xl"></ion-icon>
                            <div>
                                <p class="text-[9px] font-black text-gray-300 uppercase tracking-tighter">Enceramento</p>
                                <p class="text-xs font-bold text-gray-700">{{ $evento->dt_fim_formatado }} às {{ $evento->hora_fim_formatado }}</p>
                            </div>
                        </div>

                        {{-- Idade mínima --}}
                        <div class="flex items-center gap-3">
                            <ion-icon name="basketball" class="text-blue-400 text-xl"></ion-icon>
                            <div>
                                <p class="text-[9px] font-black text-gray-300 uppercase tracking-tighter">Idade</p>
                                <p class="text-xs font-bold text-gray-700">De {{ $evento->idade_min }} a {{ $evento->idade_max }} anos</p>
                            </div>
                        </div>

                        {{-- Idade máxima --}}
                        <div class="flex items-center gap-3">
                            <ion-icon name="wallet" class="text-yellow-400 text-xl"></ion-icon>
                            <div>
                                <p class="text-[9px] font-black text-gray-300 uppercase tracking-tighter">Investimento</p>
                                <p class="text-xs font-bold text-gray-700">{{ $evento->taxa_inscricao_formatado }}</p>
                            </div>
                            <div>
                                <p class="text-[9px] font-black text-gray-300 uppercase tracking-tighter">Parcelamento</p>
                                <p class="text-xs font-bold text-gray-700">Até {{ $evento->parcelamento }}x</p>
                            </div>
                        </div>

                        {{-- Local do evento --}}
                        <div class="flex items-center gap-3">
                            <x-heroicon-s-map class="text-green-600 text-xl w-6 h-6"/>
                            <div>
                                <p class="text-[9px] font-black text-gray-300 uppercase tracking-tighter">Local</p>
                                <p class="text-xs font-bold text-gray-700">{{ $evento->local }}</p>
                            </div>
                        </div>
                    </div>

                    {{-- Botão de Ação --}}
                    <a href="{{ route('perfil.mae.inscricao.create', ['mae' => $mae, 'igreja' => $igreja, 'evento' => $evento]) }}" 
                       class="mt-auto w-full py-4 bg-gray-900 group-hover:bg-indigo-600 text-white rounded-2xl font-black text-[10px] uppercase tracking-[0.2em] transition-all duration-300 flex items-center justify-center gap-2 shadow-lg shadow-gray-200 group-hover:shadow-indigo-200">
                        Garantir Vaga
                        <ion-icon name="arrow-forward-outline" class="text-lg"></ion-icon>
                    </a>
                </div>
            </div>
        @empty
            <div class="col-span-full py-20 text-center">
                <div class="w-20 h-20 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-4 text-gray-300 text-4xl">
                    <ion-icon name="calendar-outline"></ion-icon>
                </div>
                <h3 class="text-gray-400 font-bold uppercase tracking-widest text-sm italic">
                    Nenhum evento com inscrições abertas no momento.
                </h3>
            </div>
        @endforelse
    </div>
</main>

@endsection