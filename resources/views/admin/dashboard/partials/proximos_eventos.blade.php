<div class="bg-white dark:bg-slate-800 rounded-2xl p-6 shadow-sm border border-slate-200 dark:border-slate-700">
    <div class="flex items-center justify-between mb-4">
        <h2 class="font-semibold text-slate-800 dark:text-white">Próximos eventos</h2>
        <ion-icon name="calendar-outline" class="text-xl text-amber-500"></ion-icon>
    </div>
    <div class="space-y-3">
        @forelse($eventos as $e)
            <div class="flex items-center justify-between p-3 rounded-xl bg-slate-50 dark:bg-slate-700/40 hover:bg-slate-100 dark:hover:bg-slate-700 transition">
                <div class="min-w-0">
                    <p class="font-medium text-slate-800 dark:text-white truncate">{{ $e->nome }}</p>
                    <p class="text-xs text-slate-500 dark:text-slate-400">{{ \Illuminate\Support\Carbon::parse($e->dt_inicio)->format('d/m/Y') }} • {{ $e->igreja ?? '—' }}</p>
                </div>
                <span class="text-xs font-bold px-2 py-1 rounded-lg bg-amber-100 dark:bg-amber-900/40 text-amber-700 dark:text-amber-300">{{ $e->inscritos }}</span>
            </div>
        @empty
            <p class="text-sm text-slate-400 text-center py-6">Nenhum evento futuro.</p>
        @endforelse
    </div>
</div>
