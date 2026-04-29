<div class="bg-white dark:bg-slate-800 rounded-2xl p-6 shadow-sm border border-slate-200 dark:border-slate-700">
    <div class="flex items-center justify-between mb-4">
        <h2 class="font-semibold text-slate-800 dark:text-white">Próximas escalas</h2>
        <ion-icon name="people-outline" class="text-xl text-violet-500"></ion-icon>
    </div>
    <div class="space-y-3">
        @forelse($escalas as $es)
            <div class="flex items-center gap-3 p-3 rounded-xl bg-slate-50 dark:bg-slate-700/40">
                <div class="w-10 h-10 rounded-lg bg-violet-100 dark:bg-violet-900/40 flex items-center justify-center text-violet-600 dark:text-violet-300 font-bold text-sm">
                    {{ \Illuminate\Support\Carbon::parse($es->dt_escala)->format('d') }}
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-medium text-slate-800 dark:text-white truncate">{{ $es->professor }}</p>
                    <p class="text-xs text-slate-500 dark:text-slate-400 truncate">{{ $es->classe }} • {{ \Illuminate\Support\Carbon::parse($es->dt_escala)->translatedFormat('D, d/m') }}</p>
                </div>
                <span class="text-[10px] uppercase font-bold px-2 py-1 rounded bg-emerald-100 dark:bg-emerald-900/40 text-emerald-700 dark:text-emerald-300">{{ $es->status ?? 'ok' }}</span>
            </div>
        @empty
            <p class="text-sm text-slate-400 text-center py-6">Nenhuma escala futura.</p>
        @endforelse
    </div>
</div>
