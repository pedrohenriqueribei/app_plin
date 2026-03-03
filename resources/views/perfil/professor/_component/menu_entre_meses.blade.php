{{-- Navegação corrigida com parâmetro 'professor' --}}
<div class="flex items-center gap-2 bg-gray-50 p-2 rounded-xl border border-gray-100">
    <a href="{{ route('perfil.professor.igreja.agenda.index', ['professor' => $professor, 'igreja' => $igreja, 'mes' => $dataAtual->copy()->subMonth()->format('m'), 'ano' => $dataAtual->copy()->subMonth()->format('Y')]) }}" 
        class="p-2 hover:bg-white hover:shadow-sm rounded-lg transition-all text-gray-600">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
    </a>
    
    <span class="text-sm font-black text-gray-700 uppercase px-4 tracking-widest">
        {{ $dataAtual->translatedFormat('F \d\e Y') }}
    </span>

    <a href="{{ route('perfil.professor.igreja.agenda.index', ['professor' => $professor, 'igreja' => $igreja, 'mes' => $dataAtual->copy()->addMonth()->format('m'), 'ano' => $dataAtual->copy()->addMonth()->format('Y')]) }}" 
        class="p-2 hover:bg-white hover:shadow-sm rounded-lg transition-all text-gray-600">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
    </a>
</div>