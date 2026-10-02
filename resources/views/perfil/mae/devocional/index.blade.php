@extends('perfil.layouts.base')

@section('titulo', 'Devocionais')

@section('conteudo')
<main class="max-w-7xl mx-auto px-4 py-8 md:py-12">

    {{-- CABEÇALHO DA TELA DE DEVOCIONAIS (MÃE/RESPONSÁVEL) --}}
    <section class="bg-white dark:bg-slate-900 rounded-[2.5rem] shadow-xl shadow-slate-200/60 dark:shadow-none border border-slate-100 dark:border-slate-800 overflow-hidden mb-10">
        
        <div class="bg-gradient-to-r from-indigo-600 via-indigo-700 to-violet-700 px-8 py-10 text-white relative">
            <div class="flex flex-col lg:flex-row items-center justify-between gap-8 relative z-10">
                
                {{-- BANNER/ÍCONE DA ILUSTRAÇÃO --}}
                <div class="flex flex-col sm:flex-row items-center gap-6 text-center sm:text-left">
                    <div class="w-24 h-24 sm:w-28 sm:h-28 rounded-[2rem] bg-white/10 backdrop-blur-md border border-white/20 flex items-center justify-center text-white shadow-2xl shrink-0">
                        <ion-icon name="heart-dislike-outline" class="hidden"></ion-icon>
                        <ion-icon name="book-open" class="text-5xl text-amber-300"></ion-icon>
                    </div>

                    <div>
                        <div class="flex flex-wrap justify-center sm:justify-start gap-2 mb-3">
                            <span class="px-3 py-1 rounded-full bg-white/20 text-[10px] font-black uppercase tracking-[0.2em] backdrop-blur-sm">
                                Jornada Espiritual
                            </span>
                            <span class="px-3 py-1 rounded-full bg-amber-400/20 text-amber-200 text-[10px] font-black uppercase tracking-[0.2em] border border-amber-300/20">
                                {{ $igreja->nome ?? 'Minha Igreja' }}
                            </span>
                        </div>

                        <h1 class="text-3xl sm:text-4xl font-black tracking-tight leading-none mb-2">
                            Devocionais da Família
                        </h1>

                        <p class="text-indigo-100/90 font-medium text-sm sm:text-base max-w-xl">
                            Acompanhe e realize os planos de leitura diária junto com seus filhos.
                        </p>
                    </div>
                </div>

                {{-- CONTADOR RÁPIDO DE PLANOS --}}
                <div class="flex items-center gap-4 bg-white/10 backdrop-blur-md px-6 py-4 rounded-2xl border border-white/15 shrink-0">
                    <div class="text-center">
                        <span class="block text-2xl font-black text-amber-300">{{ $devocionais->count() }}</span>
                        <span class="text-[10px] font-black uppercase tracking-widest text-indigo-100">Disponíveis</span>
                    </div>
                    <div class="w-px h-8 bg-white/20"></div>
                    <div class="text-center">
                        <span class="block text-2xl font-black text-emerald-300">
                            {{ $devocionais->sum('tarefas_count') }}
                        </span>
                        <span class="text-[10px] font-black uppercase tracking-widest text-indigo-100">Atividades</span>
                    </div>
                </div>
            </div>

            {{-- ELEMENTO DECORATIVO AO FUNDO --}}
            <div class="absolute -right-10 -bottom-10 w-64 h-64 bg-violet-500/20 rounded-full blur-3xl pointer-events-none"></div>
        </div>

        {{-- SUB-BARRA INFORMATIVA --}}
        <div class="px-8 py-4 bg-slate-50/80 dark:bg-slate-800/50 border-t border-slate-100 dark:border-slate-800 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs font-semibold text-slate-500 dark:text-slate-400">
            <div class="flex items-center gap-2">
                <ion-icon name="calendar-outline" class="text-indigo-600 text-base"></ion-icon>
                <span>Hoje: <strong class="text-slate-700 dark:text-slate-200">{{ now()->translatedFormat('d \d\e F, Y') }}</strong></span>
            </div>

            <div class="flex items-center gap-2">
                <span class="relative flex h-2.5 w-2.5">
                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                    <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-emerald-500"></span>
                </span>
                <span class="text-slate-600 dark:text-slate-300 font-bold uppercase tracking-wider text-[11px]">Planos Ativos</span>
            </div>
        </div>
    </section>

    {{-- CABEÇALHO DA SEÇÃO DE CARDS --}}
    <div class="flex items-center justify-between gap-4 mb-6 pb-2 border-b border-slate-200/80 dark:border-slate-800">
        <div class="flex items-center gap-3">
            <div class="w-9 h-9 rounded-xl bg-indigo-50 dark:bg-indigo-900/30 border border-indigo-100 dark:border-indigo-800 flex items-center justify-center text-indigo-600 dark:text-indigo-400 shrink-0">
                <ion-icon name="sparkles" class="text-lg"></ion-icon>
            </div>
            <h2 class="text-xl font-black text-slate-800 dark:text-white tracking-tight">
                Planos em Andamento
            </h2>
        </div>

        <span class="text-xs font-bold text-slate-400 bg-slate-100 dark:bg-slate-800 px-3 py-1.5 rounded-xl">
            {{ $devocionais->count() }} {{ Str::plural('plano', $devocionais->count()) }}
        </span>
    </div>

    {{-- LISTAGEM DOS DEVOCIONAIS --}}
    @if($devocionais->count())
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($devocionais as $devocional)
                <div class="group bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-[2.5rem] shadow-sm hover:shadow-2xl hover:shadow-indigo-500/10 dark:hover:border-indigo-500/30 transition-all duration-300 flex flex-col overflow-hidden">
                    
                    {{-- TOPO DO CARD --}}
                    <div class="p-8 pb-4">
                        <div class="flex justify-between items-start gap-2 mb-4">
                            <span class="px-3 py-1 bg-indigo-50 dark:bg-indigo-500/10 text-indigo-600 dark:text-indigo-400 text-xs font-bold uppercase tracking-widest rounded-full border border-indigo-100 dark:border-indigo-900/30">
                                {{ $devocional->tarefas_count ?? $devocional->tarefas->count() }} {{ Str::plural('Etapa', $devocional->tarefas_count ?? $devocional->tarefas->count()) }}
                            </span>

                            {{-- BADGE DE STATUS DINÂMICO DO ENUM --}}
                            @if($devocional->status_devocional)
                                <div class="flex items-center gap-1.5 px-3 py-1 bg-slate-50 dark:bg-slate-800 rounded-full border border-slate-100 dark:border-slate-700">
                                    <span class="relative flex h-2 w-2">
                                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full {{ method_exists($devocional->status_devocional, 'corPing') ? $devocional->status_devocional->corPing() : 'bg-emerald-400' }} opacity-75"></span>
                                        <span class="relative inline-flex rounded-full h-2 w-2 {{ method_exists($devocional->status_devocional, 'corDot') ? $devocional->status_devocional->corDot() : 'bg-emerald-500' }}"></span>
                                    </span>
                                    <span class="text-[10px] font-black uppercase text-slate-600 dark:text-slate-300 tracking-wider">
                                        {{ method_exists($devocional->status_devocional, 'label') ? $devocional->status_devocional->label() : $devocional->status_devocional }}
                                    </span>
                                </div>
                            @endif
                        </div>
                        
                        <h2 class="text-2xl font-black text-slate-800 dark:text-white group-hover:text-indigo-600 dark:group-hover:text-indigo-400 transition-colors line-clamp-1">
                            {{ $devocional->titulo }}
                        </h2>

                        <p class="mt-3 text-slate-500 dark:text-slate-400 line-clamp-2 text-sm leading-relaxed">
                            {{ $devocional->descricao ?? 'Sem descrição informada para este plano.' }}
                        </p>
                    </div>

                    {{-- CORPO E DATAS --}}
                    <div class="px-8 py-4 space-y-6 flex-1">
                        <div class="flex items-center gap-2 p-3 bg-slate-50 dark:bg-slate-800/50 rounded-2xl border border-slate-100 dark:border-slate-800">
                            <div class="flex-1 text-center border-r border-slate-200 dark:border-slate-700 px-2">
                                <span class="block text-[10px] text-slate-400 uppercase font-black tracking-tighter">Início</span>
                                <span class="text-xs font-bold text-slate-700 dark:text-slate-200">
                                    {{ optional($devocional->data_inicio)->translatedFormat('d/m/Y') }}
                                </span>
                            </div>
                            <div class="flex-1 text-center px-2">
                                <span class="block text-[10px] text-slate-400 uppercase font-black tracking-tighter">Término</span>
                                <span class="text-xs font-bold text-slate-700 dark:text-slate-200">
                                    {{ $devocional->data_fim ? $devocional->data_fim->translatedFormat('d/m/Y') : 'Contínuo' }}
                                </span>
                            </div>
                        </div>
                    </div>

                    {{-- AÇÃO DO CARD --}}
                    <div class="px-8 py-6 bg-slate-50/50 dark:bg-slate-800/30 border-t border-slate-100 dark:border-slate-800 mt-auto">
                        <a href="{{ route('perfil.mae.devocional.show', [$igreja, $devocional]) }}"
                           class="w-full inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-2xl bg-indigo-600 hover:bg-indigo-700 text-white font-black text-xs uppercase tracking-widest shadow-lg shadow-indigo-200 dark:shadow-none transition-all group-hover:scale-[1.02] active:scale-95">
                            <span>Iniciar Leitura</span>
                            <ion-icon name="arrow-forward" class="text-base"></ion-icon>
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        {{-- EMPTY STATE --}}
        <div class="relative overflow-hidden bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-[3rem] p-12 sm:p-20 text-center shadow-xl shadow-slate-200/40 dark:shadow-none">
            <div class="relative z-10 max-w-md mx-auto">
                <div class="w-20 h-20 mx-auto rounded-3xl bg-indigo-50 dark:bg-indigo-900/20 flex items-center justify-center mb-6 text-indigo-600 dark:text-indigo-400">
                    <ion-icon name="book-outline" class="text-4xl"></ion-icon>
                </div>

                <h3 class="text-2xl font-black text-slate-800 dark:text-white mb-3">
                    Nenhum devocional disponível no momento
                </h3>

                <p class="text-slate-500 dark:text-slate-400 leading-relaxed text-sm">
                    Sua igreja ainda não possui planos devocionais ativos cadastrados para este período. Fique de olho, em breve teremos novidades!
                </p>
            </div>

            {{-- ELEMENTO ILUSTRATIVO DECORATIVO --}}
            <div class="absolute -bottom-12 -left-12 w-48 h-48 bg-indigo-50 dark:bg-indigo-950/20 rounded-full blur-2xl"></div>
        </div>
    @endif

</main>
@endsection