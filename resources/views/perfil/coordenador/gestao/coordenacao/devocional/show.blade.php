@extends('perfil.layouts.base')

@section('titulo', 'Detalhes do Devocional')
@vite(['resources/css/app.css', 'resources/js/app.js'])
@section('conteudo')

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

    {{-- CABEÇALHO DO PAINEL DE DETALHES (PADRÃO PREMIUM) --}}
    <section class="bg-white rounded-[2.5rem] shadow-xl shadow-slate-200/60 border border-slate-100 overflow-hidden mb-12">
        
        {{-- ÁREA DO GRADIENTE E INFORMAÇÕES --}}
        <div class="bg-gradient-to-r from-sky-400 to-teal-600 px-8 py-10 text-white">
            <div class="flex flex-col lg:flex-row items-center gap-8">
                
                {{-- ÍCONE OU BANNER --}}
                <div class="relative shrink-0">
                    <div class="w-32 h-32 md:w-40 md:h-40 rounded-[2rem] bg-white/10 backdrop-blur-md border border-white/20 flex items-center justify-center text-white shadow-xl overflow-hidden">
                        @if($devocional->tarefas->whereNotNull('imagem')->first())
                            <img src="{{ asset('storage/' . $devocional->tarefas->whereNotNull('imagem')->first()->imagem) }}" class="w-full h-full object-cover opacity-60">
                        @else
                            <ion-icon name="book" class="text-6xl opacity-50"></ion-icon>
                        @endif
                    </div>
                    
                    {{-- SELO FLUTUANTE --}}
                    <div class="absolute -bottom-3 left-1/2 -translate-x-1/2 bg-amber-400 text-amber-950 px-4 py-1 rounded-full text-[10px] font-black uppercase tracking-widest shadow-lg whitespace-nowrap">
                        Visualização
                    </div>
                </div>

                {{-- TEXTOS --}}
                <div class="flex-1 text-center lg:text-left">
                    <div class="flex flex-wrap justify-center lg:justify-start gap-3 mb-4">
                        <span class="px-4 py-1 rounded-full bg-white/20 text-[10px] font-black uppercase tracking-[0.2em] backdrop-blur-sm">
                            Criado em {{ optional($devocional->created_at)->format('d/m/Y') }}
                        </span>
                        <span class="px-4 py-1 rounded-full bg-indigo-400/30 text-white text-[10px] font-black uppercase tracking-[0.2em] border border-white/10">
                            ID: #{{ str_pad($devocional->id, 4, '0', STR_PAD_LEFT) }}
                        </span>
                    </div>

                    <h1 class="text-3xl md:text-5xl font-black tracking-tight leading-none mb-3">
                        {{ $devocional->titulo }}
                    </h1>

                    <p class="text-indigo-100/80 font-medium text-lg max-w-xl line-clamp-2">
                        {{ $devocional->descricao ?: 'Detalhes e cronograma completo deste plano devocional.' }}
                    </p>
                </div>

                {{-- AÇÕES DO CABEÇALHO --}}
                <div class="flex flex-col gap-3 w-full lg:w-auto">
                    <a href="{{ route('perfil.coordenador.igreja.coordenacao.devocional.edit', compact('coordenador', 'igreja', 'devocional')) }}" 
                        class="inline-flex items-center justify-center px-8 py-4 bg-white text-indigo-600 rounded-2xl font-black text-xs uppercase tracking-widest shadow-xl hover:bg-indigo-50 transition-all hover:scale-105 active:scale-95 group">
                        <ion-icon name="create" class="mr-2 text-lg group-hover:rotate-12 transition-transform"></ion-icon>
                        Editar Conteúdo
                    </a>
                    
                    <a href="{{ route('perfil.coordenador.igreja.coordenacao.devocional.index', compact('coordenador', 'igreja')) }}" 
                        class="inline-flex items-center justify-center px-8 py-3 bg-white/10 backdrop-blur rounded-2xl text-[10px] font-black text-white uppercase tracking-widest hover:bg-white/20 transition">
                        <ion-icon name="arrow-back" class="mr-2"></ion-icon>
                        Voltar à Lista
                    </a>
                </div>
            </div>
        </div>

        {{-- BARRA DE STATUS RÁPIDA (SUB-CABEÇALHO) --}}
        <div class="grid grid-cols-2 md:grid-cols-4 border-t border-slate-50 bg-slate-50/50">
            <div class="p-6 border-r border-slate-100 text-center">
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Início</p>
                <p class="text-xl font-black text-slate-700">{{ optional($devocional->data_inicio)->format('d/m/Y') }}</p> 
            </div>
            <div class="p-6 border-r border-slate-100 text-center">
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Término</p>
                <p class="text-xl font-black text-slate-700">{{ optional($devocional->data_fim)->format('d/m/Y') ?? 'A definir' }}</p>
            </div>
            <div class="p-6 border-r border-slate-100 text-center">
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Tarefas</p>
                <p class="text-xl font-black text-indigo-600">{{ $devocional->tarefas->count() }} etapas</p>
            </div>
            <div class="p-6 text-center">
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Status</p>
                <div class="flex items-center justify-center gap-2 mt-1">
                    <span class="relative flex h-3 w-3">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full {{ $devocional->status_devocional?->corPing() ?? 'bg-slate-400' }} opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-3 w-3 {{ $devocional->status_devocional?->corDot() ?? 'bg-slate-500' }}"></span>
                    </span>
                    <span class="text-sm font-black text-slate-700 uppercase tracking-tighter"> {{ $devocional->status_devocional->label() }} </span>
                </div>
            </div>
        </div>
    </section>

    {{-- LISTAGEM DE TAREFAS --}}
    <div class="space-y-8 relative">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-2xl font-black text-slate-800 flex items-center gap-3">
                <span class="w-10 h-10 rounded-xl bg-indigo-100 text-indigo-600 flex items-center justify-center">
                    <ion-icon name="list"></ion-icon>
                </span>
                Cronograma de Atividades
            </h2>
        </div>

        @forelse($devocional->tarefas->sortBy('ordem') as $tarefa)
            <div class="bg-white rounded-[2rem] shadow-lg shadow-slate-200/50 border border-slate-100 overflow-hidden group hover:border-indigo-200 transition-all">
                <div class="flex flex-col lg:flex-row">
                    
                    @if($tarefa->imagem)
                        <div class="lg:w-72 h-56 lg:h-auto overflow-hidden shrink-0">
                            <img src="{{ asset('storage/' . $tarefa->imagem) }}" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110">
                        </div>
                    @endif

                    <div class="p-8 flex-1">
                        <div class="flex items-center gap-3 mb-4">
                            <span class="bg-indigo-600 text-white px-3 py-1 rounded-lg text-[10px] font-black uppercase">
                                Etapa {{ $tarefa->ordem }}
                            </span>
                            @if($tarefa->dia_semana)
                                <span class="bg-slate-100 text-slate-600 px-3 py-1 rounded-lg text-[10px] font-black uppercase">
                                    {{ $tarefa->dia_semana->label() }}
                                </span>
                            @endif
                        </div>

                        <h3 class="text-2xl font-black text-slate-800 mb-4 group-hover:text-indigo-600 transition-colors">
                            {{ $tarefa->titulo }}
                        </h3>

                        @if($tarefa->sugestao_leitura)
                            <div class="bg-slate-50 border border-slate-100 rounded-2xl p-5 text-slate-600 italic leading-relaxed mb-6">
                                "{{ $tarefa->sugestao_leitura }}"
                            </div>
                        @endif

                        @if($tarefa->video_url)
                            @php
                                // Extrai o ID do vídeo do YouTube de URLs curtas ou padrão
                                $pattern = '/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/\s]{11})/';
                                preg_match($pattern, $tarefa->video_url, $matches);
                                $youtubeId = $matches[1] ?? null;
                            @endphp

                            <div class="space-y-2">
                                {{-- Título do Vídeo / Conteúdo --}}
                                <div class="flex items-center gap-2">
                                    <span class="w-2 h-2 rounded-full bg-red-500"></span>
                                    <p class="text-xs font-black text-slate-500 uppercase tracking-widest">
                                        {{ $tarefa->video_texto ?: 'Vídeo de Apoio' }}
                                    </p>
                                </div>

                                @if($youtubeId)
                                    {{-- Player do YouTube Responsivo (Aspect Ratio 16:9) --}}
                                    <div class="relative w-full aspect-video rounded-2xl overflow-hidden shadow-sm border border-slate-200/80 bg-black">
                                        <iframe 
                                            class="absolute top-0 left-0 w-full h-full"
                                            src="https://www.youtube.com/embed/{{ $youtubeId }}" 
                                            title="{{ $tarefa->video_texto ?: 'Vídeo da tarefa' }}" 
                                            frameborder="0" 
                                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" 
                                            referrerpolicy="strict-origin-when-cross-origin" 
                                            allowfullscreen>
                                        </iframe>
                                    </div>
                                @else
                                    {{-- Fallback em link caso o link não seja um vídeo válido do YouTube --}}
                                    <div class="flex items-center gap-4 p-4 rounded-2xl border border-dashed border-slate-200 bg-slate-50">
                                        <div class="w-10 h-10 rounded-full bg-red-100 text-red-600 flex items-center justify-center shrink-0">
                                            <ion-icon name="logo-youtube" class="text-xl"></ion-icon>
                                        </div>
                                        <div class="flex-1 min-w-0">
                                            <a href="{{ $tarefa->video_url }}" target="_blank" class="text-xs font-bold text-indigo-600 hover:underline truncate block">
                                                {{ $tarefa->video_texto ?: 'Clique para assistir ao vídeo externo' }}
                                            </a>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <div class="bg-white rounded-[2.5rem] border-2 border-dashed border-slate-200 p-20 text-center">
                <ion-icon name="cloud-offline" class="text-6xl text-slate-200 mb-4"></ion-icon>
                <h3 class="text-xl font-bold text-slate-400 uppercase tracking-widest">Nenhuma tarefa registrada</h3>
            </div>
        @endforelse
    </div>
</div>

@endsection