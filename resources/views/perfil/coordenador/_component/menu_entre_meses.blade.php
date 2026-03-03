{{-- Cabeçalho de Navegação de Meses com Botão Hoje --}}
<div class="flex items-center justify-between w-full gap-2 md:gap-4">

    {{-- Botão Mês anterior --}}
    <a href="{{ route('perfil.coordenador.igreja.agenda.index', [
            'coordenador' => $coordenador,
            'igreja' => $igreja,
            'month' => $mesAtual->copy()->subMonth()->month,
            'year' => $mesAtual->copy()->subMonth()->year,
        ]) }}"
       class="flex items-center justify-center w-10 h-10 md:w-auto md:px-4 md:py-2 bg-white border border-gray-200 text-gray-600 rounded-xl hover:bg-gray-50 hover:text-indigo-600 hover:border-indigo-200 transition-all shadow-sm group"
       title="Mês anterior">
        <svg class="w-5 h-5 md:mr-2 group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
        </svg>
        <span class="hidden md:inline font-bold text-sm">Anterior</span>
    </a>

    {{-- Centro: Mês Atual + Botão Hoje --}}
    <div class="flex flex-col items-center flex-1">
        <div class="flex items-center gap-3">
            <h2 class="text-lg md:text-xl font-extrabold text-gray-800 tracking-tight">
                {{ ucfirst($mesAtual->translatedFormat('F')) }}
            </h2>
            
            {{-- Botão Ir para Hoje (visível apenas se não estiver no mês atual) --}}
            @if(!$mesAtual->isCurrentMonth() || !$mesAtual->isCurrentYear())
                <a href="{{ route('perfil.coordenador.igreja.agenda.index', ['coordenador' => $coordenador, 'igreja' => $igreja]) }}" 
                   class="px-2 py-1 bg-indigo-100 text-indigo-700 text-[10px] font-bold uppercase rounded-md hover:bg-indigo-600 hover:text-white transition-colors">
                    Hoje
                </a>
            @endif
        </div>
        <span class="text-xs font-semibold text-indigo-500 uppercase tracking-widest">
            {{ $mesAtual->format('Y') }}
        </span>
    </div>

    {{-- Botão Próximo mês --}}
    <a href="{{ route('perfil.coordenador.igreja.agenda.index', [
            'coordenador' => $coordenador,
            'igreja' => $igreja,
            'month' => $mesAtual->copy()->addMonth()->month,
            'year' => $mesAtual->copy()->addMonth()->year,
        ]) }}"
       class="flex items-center justify-center w-10 h-10 md:w-auto md:px-4 md:py-2 bg-white border border-gray-200 text-gray-600 rounded-xl hover:bg-gray-50 hover:text-indigo-600 hover:border-indigo-200 transition-all shadow-sm group"
       title="Próximo mês">
        <span class="hidden md:inline font-bold text-sm">Próximo</span>
        <svg class="w-5 h-5 md:ml-2 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
        </svg>
    </a>

</div>