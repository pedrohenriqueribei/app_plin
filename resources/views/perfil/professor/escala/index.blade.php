@extends('perfil.layouts.base')

@section('titulo', 'Minhas Escalas')

@php
    use App\Enums\StatusEscala;
@endphp

@section('conteudo')
<div class="max-w-5xl mx-auto px-4 pb-12 mt-24">

    {{-- Header e Controle de Navegação Superior --}}
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6 mb-6">
        <div class="flex flex-col md:flex-row items-center justify-between gap-6">
            
            <div class="flex items-center gap-4">
                <div class="w-14 h-14 rounded-xl bg-purple-600 flex items-center justify-center text-white shadow-lg shadow-purple-100">
                    <ion-icon name="calendar" class="text-3xl"></ion-icon>
                </div>
                <div>
                    <h1 class="text-2xl font-bold text-slate-800 tracking-tight">Minhas Escalas</h1>
                    <p class="text-slate-500 text-sm font-extrabold">@if(!$professor->apoio)Professor: @endif {{ $professor->nome }}</p>
                    @if($professor->apoio) <p class="text-yellow-600 text-sm font-medium">Apoio</p> @endif
                </div>
            </div>
            
            <div class="flex gap-3">
                
                    <a href="{{ route('perfil.professor.escala.create', [
                        'professor' => $professor,
                        
                    ]) }}"
                    class="inline-flex items-center gap-2 px-5 py-3 bg-orange-600 text-white rounded-xl font-bold hover:bg-orange-700 transition shadow-lg shadow-orange-200">
                    
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                d="M12 4v16m8-8H4"/>
                        </svg>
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

    {{-- Período Visual --}}
    <div class="flex items-center justify-center mb-8">
        <div class="h-px bg-slate-200 flex-1"></div>
        <div class="px-6 py-2 bg-slate-50 border border-slate-200 rounded-full text-slate-600 font-bold text-sm shadow-inner">
            <span class="text-purple-600">{{ $inicioSemana->format('d/m') }}</span> 
            <span class="mx-2 text-slate-600">até</span> 
            <span class="text-purple-600">{{ $fimSemana->format('d/m/Y') }}</span>
        </div>
        <div class="h-px bg-slate-200 flex-1"></div>
    </div>

    {{-- Grid de Dias (Cards Móveis) --}}
    <div class="grid grid-cols-1 md:grid-cols-7 gap-4 mb-10">
        @foreach ($dias as $i => $diaEnum)
            @php
                $dataObj   = $inicioSemana->copy()->addDays($i);
                $isToday   = $dataObj->isToday();
                $cultos    = $escalasCulto->filter(fn($e) => $e->dt_escala->format('Y-m-d') === $dataObj->format('Y-m-d'));
                $semApoios = $escalasSemApoio->filter(fn($e) => $e->dt_escala->format('Y-m-d') === $dataObj->format('Y-m-d'));
                $eventos   = $escalasEvento->filter(fn($e) => $e->dt_escala->format('Y-m-d') === $dataObj->format('Y-m-d'));
            @endphp

            <div class="group flex flex-col bg-white rounded-2xl shadow-sm border {{ $isToday ? 'border-purple-500 ring-2 ring-purple-50' : 'border-slate-200 hover:border-slate-300' }} transition-all overflow-hidden min-h-[160px]">
                <div class="py-3 px-2 text-center {{ $isToday ? 'bg-purple-500 text-white' : 'bg-slate-50 text-slate-500 group-hover:bg-slate-100' }}">
                    <p class="text-[9px] uppercase font-black tracking-[0.2em] mb-1">{{ $diaEnum->label() }}</p>
                    <p class="text-xl font-bold leading-none">{{ $dataObj->format('d/m') }}</p>
                </div>

                <div class="p-3 space-y-3">
                    @forelse ($cultos as $escala)
                        <div class="p-2 rounded-lg bg-blue-50 border border-blue-100 relative">
                             {{-- Botão de confirmação sutil --}}
                             @if ($escala->status === StatusEscala::ESCALADO && optional($escala->professor)->id === $professor->id)
                                <form action="{{ route('perfil.professor.escala.confirmar', ['professor' => $professor, 'escala' => $escala]) }}" method="POST" title="Confirmar presença na escala">
                                    @csrf @method('PATCH')
                                    <button class="absolute -top-1 -right-1 bg-amber-300 text-amber-700 p-1 rounded-full shadow-md hover:scale-110 transition-transform">
                                        <ion-icon name="thumbs-up"></ion-icon>
                                    </button>
                                </form>
                             @endif
                             
                             <a href="{{ route('perfil.professor.escala.turma.show', ['professor' => $professor, 'escala' => $escala]) }}" class="text-[12px] font-bold text-blue-700 text-center block mb-1">
                                {{ $escala->classe->nome }}
                             </a>
                             <p class="text-[12px] text-slate-600 font-bold">Prof. {{ optional($escala->professor)->primeiro_nome ?? '—' }}</p>
                             <p class="text-[10px] text-gray-500">Apoio: {{ optional($escala->apoio)->primeiro_nome ?? '—' }} </p>
                             <p class="text-[10px] text-slate-500 font-medium">
                                <span class="font-bold">{{ $escala->culto->nome }} </span>
                             </p>
                             <p class="text-[10px] text-slate-500 font-medium text-center">{{ $escala->culto->hr_inicio }}</p>
                        </div>
                    @empty
                        {{-- Espaço vazio para manter altura ou eventos --}}
                    @endforelse

                    @foreach ($eventos as $escalaEvento)
                        <div class="p-2 rounded-lg bg-emerald-50 border border-emerald-100">
                             <a href="{{ route('perfil.professor.escala.evento.show', ['professor' => $professor, 'escala_evento' => $escalaEvento]) }}" class="text-[10px] font-bold text-emerald-700 block mb-1">
                                {{ $escalaEvento->classe->nome }}
                             </a>
                             <p class="text-[10px] text-slate-500 font-medium">
                                <ion-icon name="flash" class="inline text-xs"></ion-icon> {{ $escalaEvento->evento->hora_inicio_formatado }}
                             </p>
                        </div>
                    @endforeach

                    <!-- ESCALA SEM PROFESSOR DE APOIO-->
                    @foreach ($semApoios as $semApoio)
                        @if($semApoio->isFuture())
                            <div class="p-2 rounded-lg bg-orange-100 border border-orange-300">
                                <a href="{{ route('perfil.professor.escala.turma.show', ['professor' => $professor, 'escala' => $semApoio]) }}" 
                                    title="Clique aqui para se escalar como apoio de sala"
                                    class="text-[12px] font-bold text-orange-700 text-center block mb-1">
                                    <button class="mt-1 text-[10px] bg-orange-500 text-white px-2 py-1 rounded">
                                        Me escalar como apoio
                                    </button>
                                    {{ $semApoio->classe->nome }}
                                </a>
                                <p class="text-[12px] text-slate-600 font-bold">Prof. {{ $semApoio->professor->primeiro_nome }}</p>
                                <p class="text-[12px] text-orange-500 font-bold">Sem Apoio </p>
                                <p class="text-[10px] text-slate-500 font-medium">
                                <span class="font-bold">{{ $semApoio->culto->nome }} </span>
                                </p>
                                <p class="text-[10px] text-slate-500 font-medium text-center">{{ $semApoio->culto->hr_inicio }}</p>
                            </div>
                        @endif
                    @endforeach

                    @if($cultos->isEmpty() && $eventos->isEmpty())
                        <div class="h-full flex items-center justify-center opacity-10">
                            <ion-icon name="ellipse" class="text-2xl"></ion-icon>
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
                <span class="text-xs font-bold text-gray-600 uppercase">Escalas sem Apoio</span>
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