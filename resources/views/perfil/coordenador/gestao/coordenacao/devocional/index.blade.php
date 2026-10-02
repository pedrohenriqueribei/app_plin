@extends('perfil.layouts.base')

@section('titulo', 'Devocionais')

@section('conteudo')
<main class="max-w-7xl mx-auto px-4 py-12">

    {{-- CABEÇALHO DO PAINEL DE DEVOCIONAIS --}}
    <section class="bg-white rounded-[2.5rem] shadow-xl shadow-slate-200/60 border border-slate-100 overflow-hidden mb-8">
        
        {{-- ÁREA DO GRADIENTE E INFORMAÇÕES --}}
        <div class="bg-gradient-to-r from-indigo-600 to-violet-600 px-8 py-10 text-white">
            <div class="flex flex-col lg:flex-row items-center gap-8">
                
                {{-- ÍCONE OU BANNER --}}
                <div class="relative shrink-0">
                    <div class="w-32 h-32 md:w-40 md:h-40 rounded-[2rem] bg-white/10 backdrop-blur-md border border-white/20 flex items-center justify-center text-white shadow-xl">
                        <ion-icon name="book" class="text-6xl opacity-50"></ion-icon>
                    </div>
                    
                    {{-- SELO FLUTUANTE --}}
                    <div class="absolute -bottom-3 left-1/2 -translate-x-1/2 bg-amber-400 text-amber-950 px-4 py-1 rounded-full text-[10px] font-black uppercase tracking-widest shadow-lg whitespace-nowrap">
                        Coordenação
                    </div>
                </div>

                {{-- TEXTOS --}}
                <div class="flex-1 text-center lg:text-left">
                    <div class="flex flex-wrap justify-center lg:justify-start gap-3 mb-4">
                        <span class="px-4 py-1 rounded-full bg-white/20 text-[10px] font-black uppercase tracking-[0.2em] backdrop-blur-sm">
                            {{ now()->translatedFormat('d \d\e F, Y') }}
                        </span>
                        <span class="px-4 py-1 rounded-full bg-indigo-400/30 text-white text-[10px] font-black uppercase tracking-[0.2em] border border-white/10">
                            Material Espiritual
                        </span>
                    </div>

                    <h1 class="text-4xl md:text-5xl font-black tracking-tight leading-none mb-3">
                        Devocionais
                    </h1>

                    <p class="text-indigo-100/80 font-medium text-lg max-w-xl">
                        Gerencie e organize a jornada espiritual da sua comunidade com conteúdos edificantes.
                    </p>
                </div>

                {{-- AÇÕES DO CABEÇALHO --}}
                <div class="flex flex-col gap-3 w-full lg:w-auto">
                    <a href="{{ route('perfil.coordenador.igreja.coordenacao.devocional.create', [$coordenador, $igreja]) }}" 
                    class="inline-flex items-center justify-center px-8 py-4 bg-white text-indigo-600 rounded-2xl font-black text-xs uppercase tracking-widest shadow-xl hover:bg-indigo-50 transition-all hover:scale-105 active:scale-95 group">
                        <ion-icon name="add-circle" class="mr-2 text-lg group-hover:rotate-90 transition-transform"></ion-icon>
                        Novo Devocional
                    </a>
                    
                    {{-- LINK DE COMPARTILHAMENTO --}}
                    <button type="button" 
                            onclick="copiarLinkCompartilhamento(this)"
                            class="inline-flex items-center justify-center px-8 py-3 bg-white/10 backdrop-blur rounded-2xl text-[10px] font-black text-white uppercase tracking-widest hover:bg-white/20 active:scale-95 transition-all">
                        <ion-icon name="share-social-outline" class="mr-2 text-sm"></ion-icon>
                        <span class="btn-texto">Compartilhar</span>
                    </button>
                </div>
            </div>
        </div>

        {{-- BARRA DE STATUS RÁPIDA (SUB-CABEÇALHO) --}}
        <div class="grid grid-cols-2 md:grid-cols-4 border-t border-slate-50 bg-slate-50/50">
            <a href="{{ route('perfil.coordenador.igreja.coordenacao.devocional.publicados', [$coordenador, $igreja]) }}">
                <div class="p-6 border-r border-slate-100 text-center hover:bg-purple-300">
                    <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Total Publicado</p>
                    <p class="text-2xl font-black text-slate-700">{{ $devocionais->count() }}</p>
                </div>
            </a>

            <div class="p-6 border-r border-slate-100 text-center hover:bg-purple-300">
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Em Criação</p>
                <p class="text-2xl font-black text-slate-700"> -- </p>
            </div>

            <div class="p-6 border-r border-slate-100 text-center hover:bg-purple-300">
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Leituras Hoje</p>
                <p class="text-2xl font-black text-slate-700"> -- </p>
            </div>

            <div class="p-6 text-center hover:bg-purple-300">
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Status do Módulo</p>
                <div class="flex items-center justify-center gap-2 mt-1">
                    <span class="relative flex h-3 w-3">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-3 w-3 bg-emerald-500"></span>
                    </span>
                    <span class="text-sm font-black text-slate-700 uppercase tracking-tighter">Ativo ({{ $devocionais_ativos->count() }})</span>
                </div>
            </div>
        </div>
    </section>

    {{-- ALERTAS --}}
    @if(session('success'))
        <div class="mb-8 flex items-center p-4 bg-emerald-50 dark:bg-emerald-500/10 border-l-4 border-emerald-500 rounded-r-2xl shadow-sm animate-fade-in-down">
            <div class="flex-shrink-0 text-emerald-500">
                <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
            </div>
            <div class="ml-3 text-emerald-800 dark:text-emerald-400 font-medium">
                {{ session('success') }}
            </div>
        </div>
    @endif

    <div class="flex items-center justify-between gap-4 mb-6 pb-4 border-b border-slate-200/80">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-2xl bg-indigo-50 border border-indigo-100 flex items-center justify-center text-indigo-600 shadow-sm shrink-0">
                <ion-icon name="book" class="text-xl"></ion-icon>
            </div>
            <div>
                <div class="flex items-center gap-2">
                    <h2 class="text-xl md:text-2xl font-black text-slate-800 tracking-tight">
                        Devocionais ativos
                    </h2>
                    <span class="px-2.5 py-0.5 bg-emerald-100 text-emerald-800 text-[10px] font-black uppercase tracking-wider rounded-md border border-emerald-200">
                        Em andamento
                    </span>
                </div>
                <p class="text-xs text-slate-500 font-medium mt-0.5">
                    Acompanhe e gerencie os devocionais disponíveis
                </p>
            </div>
        </div>

        @if(isset($devocionais_ativos))
            <span class="text-xs font-bold text-slate-400 bg-slate-100 px-3 py-1.5 rounded-xl border border-slate-200/60 shrink-0">
                {{ $devocionais_ativos->count() }} {{ Str::plural('item', $devocionais_ativos->count()) }}
            </span>
        @endif
    </div>

    {{-- LISTAGEM ATIVOS--}}
    @if($devocionais_ativos->count())
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($devocionais_ativos as $devocional)
                <div class="group bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-[2.5rem] shadow-sm hover:shadow-2xl hover:shadow-indigo-500/10 dark:hover:border-indigo-500/30 transition-all duration-500 flex flex-col overflow-hidden">
                    
                    <div class="p-8 pb-4">
                        <div class="flex justify-between items-start mb-4">
                            <span class="px-3 py-1 bg-indigo-50 dark:bg-indigo-500/10 text-indigo-600 dark:text-indigo-400 text-xs font-bold uppercase tracking-widest rounded-full">
                                {{ $devocional->tarefas_count }} Tarefas
                            </span>
                        </div>
                        
                        <h2 class="text-2xl font-bold text-slate-800 dark:text-white group-hover:text-indigo-600 dark:group-hover:text-indigo-400 transition-colors line-clamp-1">
                            {{ $devocional->titulo }}
                        </h2>
                        <p class="mt-3 text-slate-500 dark:text-slate-400 line-clamp-2 text-sm leading-relaxed">
                            {{ $devocional->descricao ?? 'Sem descrição disponível.' }}
                        </p>
                    </div>

                    <div class="px-8 py-4 space-y-6 flex-1">
                        {{-- DATAS COM DESIGN DE BADGE --}}
                        <div class="flex items-center gap-2 p-2 bg-slate-50 dark:bg-slate-800/50 rounded-2xl border border-slate-100 dark:border-slate-800">
                            <div class="flex-1 text-center border-r border-slate-200 dark:border-slate-700 px-2">
                                <span class="block text-[10px] text-slate-400 uppercase font-bold tracking-tighter">Início</span>
                                <span class="text-sm font-semibold text-slate-700 dark:text-slate-200">{{ optional($devocional->data_inicio)->translatedFormat('d \\d\\e F \\d\\e Y') }}</span>
                            </div>
                            <div class="flex-1 text-center px-2">
                                <span class="block text-[10px] text-slate-400 uppercase font-bold tracking-tighter">Fim</span>
                                <span class="text-sm font-semibold text-slate-700 dark:text-slate-200">{{ optional($devocional->data_fim)->translatedFormat('d \\d\\e F \\d\\e Y') }}</span>
                            </div>
                        </div>

                        {{-- TAREFAS AVATARS --}}
                        <div>
                            <div class="flex -space-x-3 overflow-hidden">
                                @foreach($devocional->tarefas->take(5) as $tarefa)
                                    @if($tarefa->imagem)
                                        <img class="inline-block h-10 w-10  ring-4 ring-white dark:ring-slate-900 object-cover" src="{{ asset('storage/' . $tarefa->imagem) }}" alt="">
                                    @else
                                        <div class="inline-flex items-center justify-center h-10 w-10 rounded-full bg-slate-200 dark:bg-slate-700 ring-4 ring-white dark:ring-slate-900 text-xs font-bold text-slate-500 uppercase">
                                            {{ substr($tarefa->titulo, 0, 1) }}
                                        </div>
                                    @endif
                                @endforeach
                                @if($devocional->tarefas_count > 5)
                                    <div class="inline-flex items-center justify-center h-10 w-10 rounded-full bg-indigo-600 ring-4 ring-white dark:ring-slate-900 text-[10px] font-bold text-white uppercase">
                                        +{{ $devocional->tarefas_count - 5 }}
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    {{-- ACTIONS --}}
                    <div class="px-6 py-6 bg-slate-50/50 dark:bg-slate-800/30 border-t border-slate-100 dark:border-slate-800 mt-auto flex items-center justify-between gap-2">
                        <a href="{{ route('perfil.coordenador.igreja.coordenacao.devocional.show', [$coordenador, $igreja, $devocional]) }}"
                           class="flex-1 inline-flex items-center justify-center px-4 py-2.5 rounded-xl bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-200 hover:bg-slate-50 dark:hover:bg-slate-700 transition font-bold text-xs uppercase tracking-widest">
                            Ver Detalhes
                        </a>

                        <div class="flex gap-2">
                            <a href="{{ route('perfil.coordenador.igreja.coordenacao.devocional.edit', [$coordenador, $igreja, $devocional]) }}"
                               class="p-2.5 rounded-xl bg-amber-50 dark:bg-amber-500/10 text-amber-600 hover:bg-amber-600 hover:text-white transition-all shadow-sm shadow-amber-200/50 dark:shadow-none"
                               title="Editar">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                            </a>

                            <form action="{{ route('perfil.coordenador.igreja.coordenacao.devocional.destroy', [$coordenador, $igreja, $devocional]) }}"
                                  method="POST" onsubmit="return confirm('Excluir este devocional apagará todas as tarefas vinculadas. Confirmar?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="p-2.5 rounded-xl bg-rose-50 dark:bg-rose-500/10 text-rose-600 hover:bg-rose-600 hover:text-white transition-all shadow-sm shadow-rose-200/50 dark:shadow-none" title="Excluir">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-12">
            {{ $devocionais_ativos->links() }}
        </div>
    @else
        {{-- EMPTY STATE MODERNIZADO --}}
        <div class="relative overflow-hidden bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-[3rem] p-20 text-center shadow-xl shadow-slate-200/50 dark:shadow-none">
            <div class="relative z-10 max-w-sm mx-auto">
                <div class="w-24 h-24 mx-auto rounded-3xl bg-indigo-50 dark:bg-indigo-500/10 flex items-center justify-center mb-8 rotate-12 group-hover:rotate-0 transition-transform">
                    <svg class="w-12 h-12 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                    </svg>
                </div>
                <h2 class="text-3xl font-black text-slate-800 dark:text-white mb-4">Sem devocionais?</h2>
                <p class="text-slate-500 dark:text-slate-400 mb-10 leading-relaxed text-lg">
                    Sua jornada de fé compartilhada começa aqui. Crie o primeiro plano devocional hoje.
                </p>
                <a href="{{ route('perfil.coordenador.igreja.coordenacao.devocional.create',[$coordenador, $igreja]) }}"
                   class="inline-flex items-center px-8 py-4 bg-indigo-600 hover:bg-indigo-700 text-white rounded-2xl font-bold transition-all shadow-lg shadow-indigo-200 dark:shadow-none uppercase tracking-widest text-sm">
                    Começar agora
                </a>
            </div>
            {{-- ELEMENTO DECORATIVO --}}
            <div class="absolute -bottom-10 -right-10 w-64 h-64 bg-indigo-50 dark:bg-indigo-900/10 rounded-full blur-3xl"></div>
        </div>
    @endif

</main>
@endsection

@section('scripts')
<style>
    .animate-fade-in-down {
        animation: fadeInDown 0.5s ease-out;
    }
    @keyframes fadeInDown {
        0% { opacity: 0; transform: translateY(-10px); }
        100% { opacity: 1; transform: translateY(0); }
    }
</style>

<script>
    function copiarLinkCompartilhamento(button) {
        // Pega a URL atual da página
        const urlCompartilhamento = "{{ route('') }}";

        // Copia a URL para a área de transferência do usuário
        navigator.clipboard.writeText(urlCompartilhamento).then(() => {
            const icon = button.querySelector('ion-icon');
            const span = button.querySelector('.btn-texto');

            // Armazena os valores originais
            const iconOriginal = icon.getAttribute('name');
            const textoOriginal = span.textContent;

            // Altera visualmente para dar feedback ao usuário
            icon.setAttribute('name', 'checkmark-circle-outline');
            span.textContent = 'Link Copiado!';
            button.classList.add('bg-emerald-500/30', 'text-emerald-200');

            // Restaura o estado original após 2.5 segundos
            setTimeout(() => {
                icon.setAttribute('name', iconOriginal);
                span.textContent = textoOriginal;
                button.classList.remove('bg-emerald-500/30', 'text-emerald-200');
            }, 2500);
        }).catch(err => {
            console.error('Erro ao copiar link: ', err);
            alert('Não foi possível copiar o link.');
        });
    }
</script>
@endsection