@extends('perfil.layouts.base')

@section('titulo', 'Check-in de Presença')

@section('conteudo')

<main class="max-w-md mx-auto px-4 pb-16 mt-24">
    
    <div class="mb-8 text-center">
        <h1 class="text-2xl font-black text-slate-800 tracking-tight">
            Olá, Prof. {{ explode(' ', $professor->nome)[0] }}!
        </h1>
        <p class="text-slate-500 text-sm font-medium">
            {{ ($culto || $evento) ? 'Confirme sua presença abaixo.' : 'Central de Check-in' }}
        </p>
    </div>

    @if(($culto || $evento) && $escala)
        <div class="bg-white rounded-[2.5rem] shadow-xl shadow-slate-200/60 border border-slate-100 overflow-hidden animate-in fade-in zoom-in duration-300">
            <div class="bg-indigo-600 p-6 text-center text-white relative">
                <span class="relative px-3 py-1 bg-white/20 backdrop-blur-md rounded-full text-[10px] font-black uppercase tracking-[0.2em]">
                    {{ $culto ? 'Culto Ativo' : 'Evento Especial' }}
                </span>
                <h2 class="relative text-2xl font-black mt-3 tracking-tight">
                    {{ $culto ? $culto->nome : $evento->nome }}
                </h2>
            </div>

            <div class="p-8 space-y-6">
                <div class="grid grid-cols-2 gap-4">
                    <div class="bg-slate-50 p-4 rounded-2xl border border-slate-100">
                        <p class="text-[10px] uppercase font-black text-slate-400 mb-1">Horário</p>
                        <p class="text-sm font-bold text-slate-700">
                            {{ $culto ? $culto->hr_inicio . ' - ' . $culto->hr_fim : $evento->hr_inicio . ' - ' . $evento->hr_fim }}
                        </p>
                    </div>
                    <div class="bg-slate-50 p-4 rounded-2xl border border-slate-100">
                        <p class="text-[10px] uppercase font-black text-slate-400 mb-1">Sua Classe</p>
                        <p class="text-sm font-bold text-slate-700">{{ $escala->classe->nome ?? 'Geral' }}</p>
                    </div>
                </div>

                <form action="{{ route('perfil.professor.igreja.checkin.store', [$professor, $igreja]) }}" method="POST">
                    @csrf
                    <input type="hidden" name="escala_id" value="{{ $escala->id }}">
                    <input type="hidden" name="tipo" value="{{ $culto ? 'culto' : 'evento' }}">
                    
                    <button type="submit" class="w-full group inline-flex items-center justify-center px-8 py-5 bg-indigo-600 text-white text-xs font-black uppercase tracking-[0.2em] rounded-2xl shadow-lg shadow-indigo-200 hover:bg-indigo-700 transition-all active:scale-95">
                        <span class="flex items-center gap-2">
                            <svg class="w-5 h-5 group-hover:animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                            Confirmar Presença
                        </span>
                    </button>
                </form>
            </div>
        </div>

    @else
        <div class="bg-white rounded-[2.5rem] p-10 shadow-xl shadow-slate-200/60 border border-slate-100 text-center animate-in slide-in-from-bottom duration-500">
            <div class="w-20 h-20 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-6">
                <svg class="w-10 h-10 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>

            <h2 class="text-xl font-black text-slate-800 tracking-tight mb-2">Nada por aqui agora</h2>
            
            <p class="text-slate-500 text-sm leading-relaxed mb-8">
                @if(!$culto && !$evento)
                    Não identificamos nenhum **culto ou evento ativo** neste horário para a sua igreja.
                @elseif(!$escala)
                    Existe um evento ocorrendo, mas **você não está escalado** para atuar neste momento.
                @endif
            </p>

            <a href="{{ route('perfil.professor.show', $professor) }}" class="inline-flex items-center justify-center px-6 py-3 bg-slate-100 text-slate-600 text-[10px] font-black uppercase tracking-widest rounded-xl hover:bg-slate-200 transition-colors">
                Voltar ao Início
            </a>
        </div>
    @endif

    <div class="mt-8 px-6 py-4 bg-slate-50/50 rounded-2xl border border-dashed border-slate-200 text-center">
        <p class="text-[9px] font-bold text-slate-400 uppercase tracking-widest">
            Local: {{ $igreja->nome }} <br>
            {{ now()->format('d/m/Y - H:i') }}
        </p>
    </div>

</main>

@endsection