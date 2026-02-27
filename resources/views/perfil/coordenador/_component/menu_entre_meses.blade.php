{{-- Cabeçalho --}}
    <div class="flex items-center justify-between mt-6 mb-6">

        {{-- Mês anterior --}}
        <a href="{{ route('perfil.coordenador.igreja.calendario.index', [
            'coordenador' => $coordenador,
            'igreja' => $igreja,
            'month' => $mesAtual->copy()->subMonth()->month,
            'year' => $mesAtual->copy()->subMonth()->year,
        ]) }}"
           class="px-4 py-2 bg-gray-200 rounded hover:bg-gray-300">
            ← Mês anterior
        </a>

        {{-- Título --}}
        <h2 class="text-xl font-bold">
            {{ ucfirst($mesAtual->translatedFormat('F \d\e Y')) }}
        </h2>

        {{-- Próximo mês --}}
        <a href="{{ route('perfil.coordenador.igreja.calendario.index', [
            'coordenador' => $coordenador,
            'igreja' => $igreja,
            'month' => $mesAtual->copy()->addMonth()->month,
            'year' => $mesAtual->copy()->addMonth()->year,
        ]) }}"
           class="px-4 py-2 bg-gray-200 rounded hover:bg-gray-300">
            Próximo mês →
        </a>

    </div>