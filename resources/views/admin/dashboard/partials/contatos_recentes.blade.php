<div class="bg-white dark:bg-slate-800 rounded-2xl p-6 shadow-sm border border-slate-200 dark:border-slate-700">
    <div class="flex items-center justify-between mb-4">
        <h2 class="font-semibold text-slate-800 dark:text-white">Fale conosco</h2>
        @if($naoLidos > 0)
            <span class="text-xs font-bold px-2 py-1 rounded-full bg-rose-500 text-white">{{ $naoLidos }} novos</span>
        @endif
    </div>
    <div class="space-y-3">
        @forelse($contatos as $c)
            <div class="flex items-start gap-3 p-3 rounded-xl {{ $c->lido ? 'bg-slate-50 dark:bg-slate-700/40' : 'bg-rose-50 dark:bg-rose-900/20' }}">
                <ion-icon name="mail-outline" class="text-lg mt-0.5 {{ $c->lido ? 'text-slate-400' : 'text-rose-500' }}"></ion-icon>
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-medium text-slate-800 dark:text-white truncate">{{ $c->assunto }}</p>
                    <p class="text-xs text-slate-500 dark:text-slate-400">{{ \Illuminate\Support\Carbon::parse($c->created_at)->diffForHumans() }} • prioridade <span class="capitalize font-semibold">{{ $c->prioridade }}</span></p>
                </div>
            </div>
        @empty
            <p class="text-sm text-slate-400 text-center py-6">Sem mensagens.</p>
        @endforelse
    </div>
</div>
