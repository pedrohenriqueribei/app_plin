@extends('perfil.layouts.base')

@section('titulo', 'Minhas Escalas')

@php
    use App\Enums\StatusEscala;
@endphp

@section('conteudo')
<div class="max-w-5xl mx-auto px-4 pb-12 mt-24">
    
    @component('msg_feedback_session') @endcomponent

    {{-- Header e Controle de Navegação Superior --}}
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6 mb-6">
        <div class="flex flex-col md:flex-row items-center justify-between gap-6">
            
            <div class="flex items-center gap-4">
                <div class="w-14 h-14 rounded-xl bg-cyan-600 flex items-center justify-center text-white shadow-lg shadow-cyan-100">
                    <ion-icon name="calendar" class="text-3xl"></ion-icon>
                </div>
                <div>
                    <h1 class="text-2xl font-bold text-slate-800 tracking-tight">Minhas Escalas</h1>
                    <p class="text-slate-500 text-sm font-medium">Professor: {{ $professor->nome }}</p>
                </div>
            </div>

            {{-- BOTÕES DE NAVEGAÇÃO PRINCIPAIS --}}
            <div class="flex items-center gap-2 bg-slate-100 p-1.5 rounded-xl border border-slate-200">
                <a href="{{ route('perfil.professor.escala.index', ['professor' => $professor, 'data' => $inicioSemana->copy()->subWeek()->toDateString()]) }}"
                   class="flex items-center gap-1 px-4 py-2 bg-white text-slate-600 hover:text-cyan-600 font-bold rounded-lg shadow-sm transition-all border border-slate-200 text-xs uppercase">
                    <ion-icon name="arrow-back-outline"></ion-icon> 
                    <span class="hidden sm:inline">Anterior</span>
                </a>

                <a href="{{ route('perfil.professor.escala.index', ['professor' => $professor]) }}"
                   class="px-4 py-2 text-cyan-700 hover:bg-white/50 font-black text-xs uppercase tracking-tighter transition-all">
                    Hoje
                </a>

                <a href="{{ route('perfil.professor.escala.index', ['professor' => $professor, 'data' => $inicioSemana->copy()->addWeek()->toDateString()]) }}"
                   class="flex items-center gap-1 px-4 py-2 bg-white text-slate-600 hover:text-cyan-600 font-bold rounded-lg shadow-sm transition-all border border-slate-200 text-xs uppercase">
                    <span class="hidden sm:inline">Próxima</span>
                    <ion-icon name="arrow-forward-outline text-blue-500" color="primary"></ion-icon>
                </a>
            </div>
        </div>
    </div>

    {{-- Período Visual --}}
    <div class="flex items-center justify-center mb-8">
        <div class="h-px bg-slate-200 flex-1"></div>
        <div class="px-6 py-2 bg-slate-50 border border-slate-200 rounded-full text-slate-600 font-bold text-sm shadow-inner">
            <span class="text-cyan-600">{{ $inicioSemana->format('d/m') }}</span> 
            <span class="mx-2 text-slate-600">até</span> 
            <span class="text-cyan-600">{{ $fimSemana->format('d/m/Y') }}</span>
        </div>
        <div class="h-px bg-slate-200 flex-1"></div>
    </div>

    {{-- Grid de Dias (Cards Móveis) --}}
    <div class="grid grid-cols-1 md:grid-cols-7 gap-4 mb-10">
        @foreach ($dias as $i => $diaEnum)
            @php
                $dataObj = $inicioSemana->copy()->addDays($i);
                $isToday = $dataObj->isToday();
                $cultos = $escalasCulto->filter(fn($e) => $e->dt_escala->format('Y-m-d') === $dataObj->format('Y-m-d'));
                $eventos = $escalasEvento->filter(fn($e) => $e->dt_escala->format('Y-m-d') === $dataObj->format('Y-m-d'));
            @endphp

            <div class="group flex flex-col bg-white rounded-2xl shadow-sm border {{ $isToday ? 'border-cyan-500 ring-2 ring-cyan-50' : 'border-slate-200 hover:border-slate-300' }} transition-all overflow-hidden min-h-[160px]">
                <div class="py-3 px-2 text-center {{ $isToday ? 'bg-cyan-500 text-white' : 'bg-slate-50 text-slate-500 group-hover:bg-slate-100' }}">
                    <p class="text-[9px] uppercase font-black tracking-[0.2em] mb-1">{{ $diaEnum->label() }}</p>
                    <p class="text-xl font-bold leading-none">{{ $dataObj->format('d/m') }}</p>
                </div>

                <div class="p-3 space-y-3">
                    @forelse ($cultos as $escala)
                        <div class="p-2 rounded-lg bg-blue-50 border border-blue-100 relative">
                             {{-- Botão de confirmação sutil --}}
                             @if ($escala->status === StatusEscala::ESCALADO)
                                <form action="{{ route('perfil.professor.escala.confirmar', ['professor' => $professor, 'escala' => $escala]) }}" method="POST">
                                    @csrf @method('PATCH')
                                    <button class="absolute -top-1 -right-1 bg-amber-400 text-white p-1 rounded-full shadow-md hover:scale-110 transition-transform">
                                        <ion-icon name="alert-circle"></ion-icon>
                                    </button>
                                </form>
                             @endif
                             
                             <a href="{{ route('perfil.professor.escala.turma.show', ['professor' => $professor, 'escala' => $escala]) }}" class="text-[10px] font-bold text-blue-700 block mb-1">
                                {{ $escala->classe->nome }}
                             </a>
                             <p class="text-[10px] text-slate-500 font-medium">
                                <ion-icon name="time-outline" class="inline text-xs"></ion-icon> {{ $escala->culto->hr_inicio }}
                             </p>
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
                                <ion-icon name="flash-outline" class="inline text-xs"></ion-icon> {{ $escalaEvento->evento->hora_inicio_formatado }}
                             </p>
                        </div>
                    @endforeach

                    @if($cultos->isEmpty() && $eventos->isEmpty())
                        <div class="h-full flex items-center justify-center opacity-10">
                            <ion-icon name="ellipse-outline" class="text-2xl"></ion-icon>
                        </div>
                    @endif
                </div>
            </div>
        @endforeach
    </div>

    {{-- Botão de Voltar Final --}}
    <div class="flex justify-center mt-8">
        <a href="{{ route('perfil.professor.show', ['professor' => $professor]) }}" 
           class="px-10 py-3 bg-slate-800 text-white font-bold rounded-xl hover:bg-black transition-all shadow-lg text-xs uppercase tracking-widest">
            Voltar ao Painel
        </a>
    </div>
</div>
@endsection