@extends('perfil.layouts.base')

@section('titulo', $devocional->titulo)

@section('conteudo')
<main class="max-w-5xl mx-auto px-4 py-8 md:py-12">

    {{-- BOTÃO VOLTAR --}}
    <div class="mb-6">
        <a href="{{ route('perfil.mae.devocional.index', ['igreja' => $igreja, 'mae' => $mae ?? auth('mae')->user()]) }}" 
           class="inline-flex items-center gap-2 text-xs font-black uppercase tracking-widest text-slate-500 hover:text-indigo-600 transition-colors">
            <ion-icon name="arrow-back-outline" class="text-base"></ion-icon>
            Voltar para os devocionais
        </a>
    </div>

    {{-- CABEÇALHO DO DEVOCIONAL --}}
    <section class="bg-white dark:bg-slate-900 rounded-[2.5rem] shadow-xl shadow-slate-200/50 dark:shadow-none border border-slate-100 dark:border-slate-800 p-8 md:p-12 mb-10 relative overflow-hidden">
        <div class="flex flex-col md:flex-row items-start md:items-center justify-between gap-6 relative z-10">
            <div>
                <div class="flex flex-wrap items-center gap-2 mb-4">
                    <span class="px-3.5 py-1 bg-indigo-50 dark:bg-indigo-900/30 text-indigo-600 dark:text-indigo-400 text-xs font-bold uppercase tracking-widest rounded-full border border-indigo-100 dark:border-indigo-800">
                        {{ $devocional->tarefas->count() }} {{ Str::plural('Dia', $devocional->tarefas->count()) }} de Jornada
                    </span>

                    @if($devocional->status_devocional)
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-slate-50 dark:bg-slate-800 text-slate-600 dark:text-slate-300 text-[10px] font-black uppercase tracking-wider rounded-full border border-slate-200/60 dark:border-slate-700">
                            <span class="relative flex h-2 w-2">
                                <span class="animate-ping absolute inline-flex h-full w-full rounded-full {{ method_exists($devocional->status_devocional, 'corPing') ? $devocional->status_devocional->corPing() : 'bg-emerald-400' }} opacity-75"></span>
                                <span class="relative inline-flex rounded-full h-2 w-2 {{ method_exists($devocional->status_devocional, 'corDot') ? $devocional->status_devocional->corDot() : 'bg-emerald-500' }}"></span>
                            </span>
                            {{ method_exists($devocional->status_devocional, 'label') ? $devocional->status_devocional->label() : $devocional->status_devocional }}
                        </span>
                    @endif
                </div>

                <h1 class="text-3xl md:text-4xl font-black text-slate-800 dark:text-white tracking-tight mb-4">
                    {{ $devocional->titulo }}
                </h1>

                @if($devocional->descricao)
                    <p class="text-slate-600 dark:text-slate-300 text-base leading-relaxed max-w-3xl">
                        {{ $devocional->descricao }}
                    </p>
                @endif
            </div>

            {{-- PERÍODO --}}
            <div class="bg-slate-50 dark:bg-slate-800/60 p-5 rounded-2xl border border-slate-100 dark:border-slate-800 shrink-0 w-full md:w-auto text-center md:text-left">
                <span class="block text-[10px] font-black uppercase tracking-widest text-slate-400 mb-1">Período do Plano</span>
                <div class="text-sm font-bold text-slate-700 dark:text-slate-200 flex items-center justify-center md:justify-start gap-2">
                    <ion-icon name="calendar-outline" class="text-indigo-600"></ion-icon>
                    <span>{{ optional($devocional->data_inicio)->format('d/m/Y') }}</span>
                    <span>até</span>
                    <span>{{ $devocional->data_fim ? $devocional->data_fim->format('d/m/Y') : 'Contínuo' }}</span>
                </div>
            </div>
        </div>
    </section>

    {{-- CRONOGRAMA DE TAREFAS / ETAPAS --}}
    <div class="space-y-8">
        <div class="flex items-center gap-3 pb-2 border-b border-slate-200 dark:border-slate-800">
            <div class="w-8 h-8 rounded-full bg-emerald-100 dark:bg-emerald-900/30 text-emerald-600 dark:text-emerald-400 flex items-center justify-center font-bold text-sm">
                <ion-icon name="checkmark-done-outline" class="text-lg"></ion-icon>
            </div>
            <h2 class="text-xl font-bold text-slate-800 dark:text-white">Etapas da Leitura</h2>
        </div>

        @forelse($devocional->tarefas as $index => $tarefa)
            <article class="bg-white dark:bg-slate-900 border border-slate-100 dark:border-slate-800 rounded-[2.5rem] shadow-lg shadow-slate-100 dark:shadow-none p-6 md:p-10 relative">
                
                {{-- NÚMERO DO DIA & DIA DA SEMANA --}}
                <div class="flex flex-wrap items-center justify-between gap-4 mb-6 pb-4 border-b border-slate-100 dark:border-slate-800">
                    <div class="flex items-center gap-3">
                        <span class="w-10 h-10 rounded-2xl bg-indigo-600 text-white font-black text-sm flex items-center justify-center shadow-md shadow-indigo-200 dark:shadow-none">
                            {{ $index + 1 }}
                        </span>
                        <div>
                            <span class="block text-[10px] font-black uppercase tracking-widest text-indigo-600 dark:text-indigo-400">Dia {{ $index + 1 }}</span>
                            <h3 class="text-xl font-bold text-slate-800 dark:text-white">{{ $tarefa->titulo }}</h3>
                        </div>
                    </div>

                    @if($tarefa->dia_semana)
                        <span class="px-3 py-1 bg-amber-50 dark:bg-amber-900/20 text-amber-700 dark:text-amber-400 text-xs font-bold rounded-xl border border-amber-200/50">
                            {{ method_exists($tarefa->dia_semana, 'label') ? $tarefa->dia_semana->label() : $tarefa->dia_semana }}
                        </span>
                    @endif
                </div>

                <div class="grid grid-cols-1 {{ $tarefa->imagem ? 'lg:grid-cols-3' : '' }} gap-8 items-start">
    
                    {{-- COLUNA DA ESQUERDA: IMAGEM + BOTÃO DE CONCLUSÃO --}}
                    @if($tarefa->imagem)
                        <div class="lg:col-span-1 flex flex-col gap-4">
                            
                            {{-- IMAGEM DA TAREFA --}}
                            <div class="rounded-2xl overflow-hidden border border-slate-100 dark:border-slate-800 bg-slate-50 dark:bg-slate-800 shadow-sm">
                                <img src="{{ Storage::url($tarefa->imagem) }}" alt="{{ $tarefa->titulo }}" class="w-full h-48 lg:h-52 object-cover">
                            </div>

                            {{-- BOTÃO CONCLUÍDO --}}
                            <form action="#" method="POST" class="w-full">
                                @csrf
                                <button type="submit" 
                                    class="w-full h-12 flex items-center justify-center gap-2 rounded-2xl bg-emerald-500 hover:bg-emerald-600 active:scale-95 text-white font-black text-xs uppercase tracking-widest shadow-lg shadow-emerald-200 dark:shadow-none transition-all">
                                    <ion-icon name="checkmark-circle" class="text-xl"></ion-icon>
                                    <span>Concluído</span>
                                </button>
                            </form>

                        </div>
                    @endif

                    {{-- COLUNA DE CONTEÚDO --}}
                    <div class="{{ $tarefa->imagem ? 'lg:col-span-2' : '' }} space-y-6">
                        
                        {{-- SUGESTÃO DE LEITURA --}}
                        @if($tarefa->sugestao_leitura)
                            <div class="bg-slate-50 dark:bg-slate-800/40 p-5 rounded-2xl border border-slate-100 dark:border-slate-800">
                                <span class="text-xs font-black uppercase tracking-widest text-indigo-600 dark:text-indigo-400 mb-2 flex items-center gap-1.5">
                                    <ion-icon name="book-outline" class="text-base"></ion-icon>
                                    Texto de Apoio / Leitura Sugerida
                                </span>
                                <div class="text-slate-700 dark:text-slate-300 text-sm leading-relaxed whitespace-pre-line">
                                    {{ $tarefa->sugestao_leitura }}
                                </div>
                            </div>
                        @endif

                        {{-- VÍDEO INCORPORADO (SE HOUVER) --}}
                        @if($tarefa->video_url)
                            @php
                                $embedUrl = null;
                                $url = $tarefa->video_url;

                                if (preg_match('/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/ ]{11})/', $url, $matches)) {
                                    $embedUrl = "https://www.youtube-nocookie.com/embed/" . $matches[1];
                                } elseif (preg_match('/vimeo\.com\/(?:.*\/)?([0-9]+)/', $url, $matches)) {
                                    $embedUrl = "https://player.vimeo.com/video/" . $matches[1];
                                }
                            @endphp

                            <div class="bg-indigo-50/50 dark:bg-slate-800/60 p-6 rounded-3xl border border-indigo-100 dark:border-slate-800 space-y-4">
                                
                                @if($tarefa->video_texto)
                                    <div class="flex items-center gap-2">
                                        <ion-icon name="videocam-outline" class="text-indigo-600 dark:text-indigo-400 text-lg"></ion-icon>
                                        <span class="text-xs font-black text-slate-700 dark:text-slate-200 uppercase tracking-wider">
                                            {{ $tarefa->video_texto }}
                                        </span>
                                    </div>
                                @endif

                                @if($embedUrl)
                                    <div class="relative w-full overflow-hidden rounded-2xl shadow-lg bg-black aspect-video">
                                        <iframe 
                                            class="absolute top-0 left-0 w-full h-full border-0"
                                            src="{{ $embedUrl }}" 
                                            title="{{ $tarefa->video_texto ?? 'Vídeo da tarefa' }}"
                                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" 
                                            allowfullscreen>
                                        </iframe>
                                    </div>
                                @else
                                    <div class="flex items-center justify-between gap-4 p-4 bg-white dark:bg-slate-900 rounded-2xl border border-indigo-100 dark:border-slate-800">
                                        <span class="text-xs text-slate-500 truncate">{{ $tarefa->video_url }}</span>
                                        <a href="{{ $tarefa->video_url }}" target="_blank" rel="noopener noreferrer" 
                                        class="inline-flex items-center justify-center gap-2 px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl font-bold text-xs uppercase tracking-wider shadow-md transition-all shrink-0">
                                            <ion-icon name="open-outline" class="text-base"></ion-icon>
                                            Abrir Vídeo
                                        </a>
                                    </div>
                                @endif

                            </div>
                        @endif

                        {{-- CASO NÃO HOUVER IMAGEM, O BOTÃO É EXIBIDO AQUI NO FINAL --}}
                        @if(!$tarefa->imagem)
                            <div class="pt-2">
                                <form action="#" method="POST" class="w-full sm:w-auto">
                                    @csrf
                                    <button type="submit" 
                                        class="px-8 h-12 inline-flex items-center justify-center gap-2 rounded-2xl bg-emerald-500 hover:bg-emerald-600 active:scale-95 text-white font-black text-xs uppercase tracking-widest shadow-lg shadow-emerald-200 dark:shadow-none transition-all">
                                        <ion-icon name="checkmark-circle" class="text-xl"></ion-icon>
                                        <span>Marcar como Concluído</span>
                                    </button>
                                </form>
                            </div>
                        @endif

                    </div>
                </div>

            </article>
        @empty
            <div class="bg-white dark:bg-slate-900 rounded-3xl p-8 text-center border border-slate-100 dark:border-slate-800">
                <p class="text-slate-500">Nenhuma atividade cadastrada para este devocional.</p>
            </div>
        @endforelse
    </div>

</main>
@endsection