@extends('perfil.layouts.base')

@section('titulo', 'Check-in de Presença')

@section('conteudo')

<main class="max-w-md mx-auto px-4 pb-16 mt-20">

    {{-- Cabeçalho --}}
    <div class="mb-8 text-center">
        <div class="inline-flex items-center justify-center w-16 h-16 rounded-3xl bg-gradient-to-br from-blue-500 to-indigo-600 shadow-lg shadow-blue-200 mb-4">
            <x-heroicon-o-qr-code class="text-white"/>
        </div>

        <h1 class="text-3xl font-black text-slate-800 tracking-tight">
            Olá, {{ explode(' ', $professor->nome)[0] }}
        </h1>

        <p class="text-slate-500 text-sm mt-1 font-medium">
            {{ ($culto || $evento) ? 'Confirme sua presença para continuar.' : 'Central de Check-in' }}
        </p>
    </div>

    @if(($culto || $evento) && $escala)

        <div class="bg-white rounded-[2rem] shadow-2xl shadow-slate-200/70 border border-slate-100 overflow-hidden">

            {{-- Topo do card --}}
            <div class="relative bg-gradient-to-r from-blue-600 to-indigo-600 px-6 py-8 text-white text-center">
                <span class="inline-flex px-4 py-1 rounded-full bg-white/20 backdrop-blur text-[10px] font-black uppercase tracking-[0.25em]">
                    {{ $culto ? 'Culto Ativo' : 'Evento Especial' }}
                </span>

                <h2 class="text-2xl font-black mt-4 tracking-tight">
                    {{ $culto ? $culto->nome : $evento->nome }}
                </h2>

                <p class="text-blue-100 text-sm mt-2">
                    Seu check-in está disponível agora
                </p>
            </div>

            {{-- Conteúdo --}}
            <div class="p-6 space-y-5">

                <div class="grid grid-cols-2 gap-4">
                    <div class="rounded-2xl bg-slate-50 p-4 border border-slate-100">
                        <p class="text-[10px] font-black uppercase tracking-wider text-slate-400 mb-1">Horário</p>
                        <p class="text-sm font-bold text-slate-700">
                            {{ $culto ? $culto->hr_inicio . ' - ' . $culto->hr_fim : $evento->hr_inicio . ' - ' . $evento->hr_fim }}
                        </p>
                    </div>

                    <div class="rounded-2xl bg-slate-50 p-4 border border-slate-100">
                        <p class="text-[10px] font-black uppercase tracking-wider text-slate-400 mb-1">Classe</p>
                        <p class="text-sm font-bold text-slate-700">
                            {{ $escala->classe->nome ?? 'Geral' }}
                        </p>
                    </div>
                </div>

                @if($professor->apoio)
                    <div class="rounded-2xl bg-amber-50 border border-amber-100 p-4 text-center">
                        <p class="text-[10px] font-black uppercase tracking-widest text-amber-500 mb-1">Função</p>
                        <p class="text-sm font-bold text-amber-700">Professor de Apoio</p>
                    </div>
                @endif

                <form action="{{ route('perfil.professor.igreja.checkin.store', [$professor, $igreja]) }}" method="POST">
                    @csrf
                    <input type="hidden" name="escala_id" value="{{ $escala->id }}">
                    <input type="hidden" name="tipo" value="{{ $culto ? 'culto' : 'evento' }}">

                    <button type="submit"
                        class="w-full rounded-2xl bg-gradient-to-r from-blue-600 to-indigo-600 px-6 py-5 text-white font-black uppercase tracking-[0.2em] shadow-lg shadow-blue-200 transition-all hover:shadow-xl hover:scale-[1.02] active:scale-95">

                        <span class="flex items-center justify-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/>
                            </svg>
                            Confirmar Presença
                        </span>
                    </button>
                </form>

            </div>
        </div>

    @else

        <div class="bg-white rounded-[2rem] p-8 shadow-xl shadow-slate-200/70 border border-slate-100 text-center">

            <div class="w-20 h-20 rounded-full bg-slate-100 flex items-center justify-center mx-auto mb-5">
                <svg class="w-10 h-10 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>

            <h2 class="text-xl font-black text-slate-800 mb-2">
                Nenhum check-in disponível
            </h2>

            <p class="text-sm text-slate-500 leading-relaxed mb-6">
                @if(!$culto && !$evento)
                    Não há culto ou evento ativo neste momento.
                @elseif(!$escala)
                    Há um evento ativo, mas você não está escalado agora.
                @endif
            </p>

            <a href="{{ route('perfil.professor.show', $professor) }}"
               class="inline-flex items-center justify-center px-6 py-3 rounded-xl bg-slate-100 text-slate-700 text-xs font-black uppercase tracking-widest hover:bg-slate-200 transition">
                Voltar ao início
            </a>
        </div>

    @endif

    {{-- Rodapé --}}
    <div class="mt-8 text-center">
        <div class="inline-block px-5 py-3 rounded-2xl bg-slate-50 border border-slate-100 shadow-sm">
            <p class="text-[10px] uppercase tracking-widest text-slate-400 font-bold">
                {{ $igreja->nome }}
            </p>
            <p class="text-xs text-slate-500 mt-1 font-semibold">
                {{ now()->format('d/m/Y • H:i') }}
            </p>
        </div>
    </div>

</main>

@endsection