@extends('perfil.layouts.base')

@section('titulo', 'Minha Escala')

@php
    use App\Enums\StatusEscala;
    use Carbon\Carbon;
@endphp

@section('conteudo')

<div class="max-w-4xl mx-auto pb-12 px-4">
    
    @component('msg_feedback_session')
    @endcomponent

    {{-- Cabeçalho da Escala --}}
    <div class="relative bg-white rounded-[2.5rem] shadow-sm border border-slate-100 overflow-hidden mb-6">
        <div class="h-24 bg-gradient-to-r from-violet-600 to-indigo-500"></div>
        
        <div class="px-8 pb-8">
            <div class="relative flex flex-col md:flex-row items-center md:items-end -mt-12 gap-6">
                {{-- Foto do Professor --}}
                <div class="relative">
                    @if($professor->foto)
                        <img src="{{ asset('storage/' . $professor->foto) }}" class="w-32 h-32 rounded-[2rem] object-cover border-4 border-white shadow-xl">
                    @else
                        <div class="w-32 h-32 rounded-[2rem] bg-slate-100 border-4 border-white shadow-xl flex items-center justify-center">
                            <x-heroicon-o-arrow-left  class="w-8 h-8"/>
                        </div>
                    @endif
                </div>

                <div class="flex-1 text-center md:text-left">
                    <p class="text-[10px] font-black uppercase tracking-[0.2em] text-violet-200 mb-1">Agenda do Professor</p>
                    <h1 class="text-2xl font-bold text-slate-800">{{ $professor->nome }}</h1>
                    <div class="flex items-center justify-center md:justify-start gap-2 mt-1">
                        <span class="inline-flex items-center gap-1 px-3 py-1 bg-violet-50 text-violet-600 text-[10px] font-bold rounded-full uppercase">
                            <x-heroicon-o-calendar  class="w-4 h-4"/> {{ $escala->dt_escala_formatado }}
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        {{-- Detalhes do Culto --}}
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white p-8 rounded-[2rem] shadow-sm border border-slate-100">
                <h3 class="text-lg font-bold text-slate-800 mb-6 flex items-center gap-2">
                    <div class="w-8 h-8 bg-violet-100 text-violet-600 rounded-lg flex items-center justify-center">
                        <x-heroicon-o-information-circle  class="w-8 h-8"/>
                    </div>
                    Informações da Escala
                </h3>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-y-6 gap-x-8">
                    <div class="space-y-1">
                        <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Culto / Evento</p>
                        <p class="text-slate-700 font-bold flex items-center gap-2">
                            <x-heroicon-o-home-modern class="text-violet-500 w-4 h-4" />
                            {{ $escala->culto->nome }}
                        </p>
                    </div>

                    <div class="space-y-1">
                        <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Classe / Turma</p>
                        <p class="text-slate-700 font-bold flex items-center gap-2">
                            <x-heroicon-o-rectangle-group class="text-violet-500 w-4 h-4" />
                            {{ $escala->classe->nome }}
                        </p>
                    </div>

                    <div class="space-y-1">
                        <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Horário</p>
                        <p class="text-slate-700 font-bold flex items-center gap-2">
                            <x-heroicon-o-clock class="text-violet-500 w-4 h-4" />
                            {{ $escala->culto->dia_semana_enum }}, às {{ $escala->culto->hr_inicio }}
                        </p>
                    </div>

                    <div class="space-y-1">
                        <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Status Atual</p>
                        <span class="p-2 m-2 font-extrabold text-{{ $escala->status->color() }}-600 bg-{{ $escala->status->color() }}-100 px-2 py-1 rounded">
                            {{ $escala->status->label() }}
                        </span>
                    </div>
                </div>
            </div>

            {{-- Área de Ação (Seção de Decisão) --}}
            @if ($escala->podeAlterarStatus() && $escala->isFuture())
                <div class="bg-amber-50 border border-amber-100 p-2 rounded-[2.5rem] grid grid-cols-1 sm:grid-cols-2 gap-3">
                    
                    {{-- Form Confirmar --}}
                    <form action="{{ route('perfil.professor.escala.confirmar', [$professor, $escala]) }}" method="POST">
                        @csrf @method('PATCH')
                        <button type="submit" class="w-full group bg-white p-4 rounded-[2rem] border border-transparent hover:border-emerald-200 transition-all text-left shadow-sm">
                            <div class="flex items-center gap-4">
                                <div class="w-12 h-12 bg-emerald-100 text-emerald-600 rounded-2xl flex items-center justify-center group-hover:scale-110 transition-transform">
                                    <x-heroicon-o-check></x-heroicon-o-check>
                                </div>
                                <div>
                                    <p class="text-[10px] font-black text-emerald-500 uppercase">Eu vou!</p>
                                    <h4 class="font-bold text-slate-700">Confirmar</h4>
                                </div>
                            </div>
                        </button>
                    </form>

                    {{-- Form Recusar --}}
                    <form action="{{ route('perfil.professor.escala.naoconfirmar', [$professor, $escala]) }}" method="POST">
                        @csrf @method('PATCH')
                        <button type="submit" class="w-full group bg-white p-4 rounded-[2rem] border border-transparent hover:border-orange-200 transition-all text-left shadow-sm">
                            <div class="flex items-center gap-4">
                                <div class="w-12 h-12 bg-orange-50 text-orange-500 rounded-2xl flex items-center justify-center group-hover:scale-110 transition-transform">
                                    <ion-icon name="close-circle" class="text-2xl"></ion-icon>
                                </div>
                                <div>
                                    <p class="text-[10px] font-black text-orange-400 uppercase">Não posso</p>
                                    <h4 class="font-bold text-slate-700">Recusar</h4>
                                </div>
                            </div>
                        </button>
                    </form>
                </div>
            @endif

            {{-- Botão Minha Turma (Apenas se confirmado) --}}
            @if ($escala->status == StatusEscala::positivos())
                <a href="{{ route('perfil.professor.escala.turma.show', [$professor, $escala]) }}" 
                   class="flex items-center justify-between p-6 bg-gradient-to-r from-emerald-500 to-teal-400 rounded-[2rem] text-white shadow-lg shadow-emerald-100 hover:scale-[1.02] transition-all">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 bg-white/20 rounded-2xl flex items-center justify-center">
                            <x-heroicon-o-academic-cap />
                        </div>
                        <div>
                            <h4 class="font-bold text-lg leading-tight">Acessar Minha Turma</h4>
                            <p class="text-emerald-50 text-xs font-medium">Lista de alunos e chamada</p>
                        </div>
                    </div>
                    <x-heroicon-o-arrow-right  class="w-12 h-12"/>
                </a>
            @endif
        </div>

        {{-- Lateral / Navegação --}}
        <div class="lg:col-span-1 space-y-4">
            <a href="{{ route('perfil.professor.escala.index', $professor) }}" 
               class="flex items-center justify-center gap-2 w-full py-4 bg-slate-100 hover:bg-slate-200 text-slate-600 font-bold rounded-2xl transition-all">
                <x-heroicon-o-arrow-left  class="w-8 h-8"/>
                Voltar para lista
            </a>
            
            <div class="p-6 bg-slate-50 rounded-[2rem] border border-slate-100">
                <p class="text-center text-[10px] font-bold text-slate-400 uppercase tracking-widest">Precisa de ajuda?</p>
                <p class="text-center text-xs text-slate-500 mt-2">Caso não consiga comparecer, avise sua coordenação com antecedência.</p>
            </div>
        </div>

    </div>
</div>

@endsection