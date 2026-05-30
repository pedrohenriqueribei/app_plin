@extends('perfil.layouts.base')

@section('titulo', 'Coordenação do Departamento Infantil')

@section('conteudo')
<div class="max-w-5xl mx-auto my-12 px-4">

    <header class="relative mb-12 animate-in fade-in slide-in-from-top-4 duration-700">
        {{-- Detalhe Decorativo de Fundo (Aura sutil) --}}
        <div class="absolute -top-24 -left-20 w-96 h-96 bg-indigo-100/50 rounded-full blur-[120px] opacity-60 pointer-events-none"></div>

        <div class="relative flex flex-col lg:flex-row justify-between items-start lg:items-end gap-8">
            
            <div class="flex flex-col md:flex-row items-center md:items-end gap-6 md:gap-8">
                {{-- Container da Logo --}}
                @if($igreja->departamentoInfantil->logo)
                    <div class="relative shrink-0">
                        {{-- Efeito de sombra/profundidade atrás da logo --}}
                        <div class="absolute inset-0 bg-indigo-200/30 blur-2xl rounded-full transform scale-75 translate-y-4"></div>
                        
                        <div class="relative w-32 h-32 md:w-40 md:h-40 rounded-[2.5rem] bg-white p-3 shadow-2xl shadow-slate-200/60 border border-slate-100 overflow-hidden group">
                            <img src="{{ asset('storage/' . $igreja->departamentoInfantil->logo) }}" 
                                alt="Logo {{ $igreja->departamentoInfantil->nome }}" 
                                class="w-full h-full object-contain group-hover:scale-110 transition-transform duration-500">
                        </div>
                    </div>
                @endif

                <div class="space-y-2 text-center md:text-left">
                    {{-- Título Principal --}}
                    <h1 class="text-4xl md:text-5xl font-black text-slate-900 tracking-tighter leading-none">
                        Coordenação <span class="text-transparent bg-clip-text bg-gradient-to-r from-indigo-600 to-sky-500">{{ $igreja->departamentoInfantil->nome }}</span>
                    </h1>
                    <span class="text-transparent bg-clip-text bg-gradient-to-r from-indigo-600 to-sky-500">{{ $igreja->departamentoInfantil->nome_completo }}</span>
                    
                    {{-- Descritivo com Ícone Sutil --}}
                    <div class="flex items-center gap-2 pt-1">
                        <div class="w-5 h-[1px] bg-indigo-200"></div>
                        <p class="text-slate-500 text-sm font-medium tracking-tight">
                            Gestão estratégica de atividades, equipes e programações ministeriais.
                        </p>
                    </div>
                </div>
            </div>

            {{-- Ação: Botão Voltar (Estilo Glassmorphism) --}}
            <div class="flex items-center">
                <a href="{{ route('perfil.coordenador.show', ['coordenador' => $coordenador]) }}" 
                class="group flex items-center gap-3 px-6 py-3 bg-white border border-slate-200 rounded-2xl shadow-sm shadow-slate-200/50 text-[11px] font-black uppercase tracking-widest text-slate-600 hover:text-indigo-600 hover:border-indigo-200 hover:shadow-indigo-100 transition-all duration-300">
                    
                    <div class="p-1.5 bg-slate-50 rounded-lg group-hover:bg-indigo-50 group-hover:text-indigo-600 transition-colors">
                        <svg class="w-4 h-4 transform group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                        </svg>
                    </div>
                    Voltar ao Perfil
                </a>
            </div>

        </div>

        {{-- Linha de Separação Estilizada --}}
        <div class="w-full h-[1px] bg-gradient-to-r from-slate-100 via-slate-200 to-transparent mt-8"></div>
    </header>

    @component('msg_feedback_session') @endcomponent

    <!-- MENU RÁPIDO -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 mb-12">
        @php
            $actions = [
                ['route' => 'perfil.coordenador.igreja.checkin.hoje', 'color' => 'green', 'icon' => 'phone-portrait', 'title' => 'Check-ins', 'desc' => 'Monitoração de hoje'],
                ['route' => 'perfil.coordenador.igreja.agenda.index', 'color' => 'blue', 'icon' => 'calendar', 'title' => 'Agenda', 'desc' => 'Planejamento semanal'],
                ['route' => 'perfil.coordenador.igreja.escala.index', 'color' => 'red', 'icon' => 'easel', 'title' => 'Escala', 'desc' => 'Gestão de equipe'],
                ['route' => 'perfil.coordenador.igreja.aniversarios', 'color' => 'purple', 'icon' => 'gift', 'title' => 'Aniversariantes', 'desc' => 'Lista de Aniversariantes do Mês' ],
                ['route' => 'perfil.coordenador.igreja.coordenacao.criancas.index',  'color' => 'orange', 'icon' => 'body', 'title' => 'Nossas Crianças', 'desc' => 'Todas nossas crianças da plataforma'],
                ['route' => 'perfil.coordenador.igreja.coordenacao.devocional.index','color' => 'yellow', 'icon' => 'book', 'title' => 'Devocionais', 'desc' => 'Estudos e meditações entre família' ]
            ];
        @endphp

        @foreach($actions as $action)
        <a href="{{ route($action['route'], ['coordenador' => $coordenador, 'igreja' => $igreja]) }}" 
           class="group p-6 bg-white rounded-2xl border border-gray-100 shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
            <div class="flex items-center gap-4">
                <div class="p-3 bg-{{ $action['color'] }}-50 text-{{ $action['color'] }}-600 rounded-xl group-hover:bg-{{ $action['color'] }}-600 group-hover:text-white transition-colors">
                    <ion-icon name="{{ $action['icon'] }}" size="large" ></ion-icon>
                </div>
                <div>
                    <h3 class="font-bold text-gray-900">{{ $action['title'] }}</h3>
                    <p class="text-sm text-gray-500">{{ $action['desc'] }}</p>
                </div>
            </div>
        </a>
        @endforeach
    </div>


    <!-- AO PESQUISAR IR PARA ESTE LOCAL DA PÁGINA -->
    @if($hasSearch)
        <script>
            window.location.hash = 'search';
        </script>
    @endif

    <!-- COORDENADORES -->
    <section class="mb-12">
        <div class="flex items-center justify-between mb-6">
            <h3 class="text-xl font-bold text-gray-800 flex items-center gap-2">
                <span class="w-2 h-6 bg-violet-500 rounded-full"></span> 
                Coordenadores
            </h3>
            <span class="text-sm font-medium text-gray-500 bg-gray-100 px-3 py-1 rounded-full">
                {{ $igreja->coordenadores()->ativos()->count() }} Coordenadores
            </span>
        </div>

        <div class="mb-6">
            <form action="{{ route('perfil.coordenador.igreja.coordenacao.index', [$coordenador, $igreja]) }}" method="GET" class="relative group">
                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                    <ion-icon name="search" class="text-slate-400 text-xl group-focus-within:text-violet-500 transition-colors"></ion-icon>
                </div>
                
                <input type="text" 
                    name="search_coordenador" 
                    value="{{ request('search_coordenador') }}" 
                    placeholder="Buscar coordenador pelo nome..." 
                    class="block w-full pl-12 pr-4 py-4 bg-white border border-slate-100 rounded-[1.5rem] shadow-sm focus:ring-4 focus:ring-violet-100 focus:border-violet-200 outline-none transition-all text-slate-600 font-medium">
                
                @if(request('search_coordenador'))
                    <a href="{{ route('perfil.coordenador.igreja.coordenacao.index', [$coordenador, $igreja]) }}" class="absolute inset-y-0 right-0 pr-4 flex items-center text-slate-400 hover:text-red-500">
                        <ion-icon name="close-circle" class="text-xl"></ion-icon>
                    </a>
                @endif
            </form>
        </div>

        @if($coordenadores && count($coordenadores) > 0)
            <div id="search-coordenadores" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                @foreach($coordenadores as $coord)
                    <a href="#" 
                    class="group bg-white border border-gray-100 rounded-2xl p-5 shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-300 flex flex-col items-center text-center">
                        
                        <div class="relative w-24 h-24 mb-4">
                            @if($coord->foto)
                                <img src="{{ asset('storage/' . $coord->foto) }}" 
                                    class="w-full h-full object-cover rounded-full border-4 border-white shadow-md relative z-10">
                            @else
                                <div class="w-full h-full bg-gray-200 rounded-full flex items-center justify-center text-gray-500 text-xl">
                                    {{ substr($coord->nome, 0, 1) }}
                                </div>
                            @endif
                        </div>
                            
                        <h4 class="font-bold text-gray-800 group-hover:text-violet-600 transition-colors line-clamp-1">
                            {{ $coord->nome }}
                        </h4>
                        
                        <div class="mt-auto pt-4 w-full border-t border-gray-50 flex justify-center">
                            <span class="text-xs font-semibold text-gray-400 group-hover:text-violet-600 flex items-center gap-1 transition-colors">
                                {{ $coord->funcao}}
                            </span>
                        </div>
                    </a>
                @endforeach
            </div>
        @else
            <div class="bg-gray-50 border-2 border-dashed border-gray-200 rounded-2xl p-10 text-center text-gray-400">
                <p>Nenhum coordenador cadastrado nesta unidade.</p>
            </div>
        @endif

        {{-- LINKS DE PAGINAÇÃO --}}
        <div class="mt-8">
            {{ $coordenadores->withQueryString()->links() }}
        </div>
    </section>

    <!-- PROFESSORES -->
    <section class="mb-12">

        <div class="flex justify-end mb-6">
            <a href="{{ route('perfil.coordenador.professor.create', $coordenador) }}" 
            class="inline-flex items-center justify-center px-4 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium rounded-lg shadow-sm transition-colors duration-200 ease-in-out focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                </svg>
                Cadastrar Professor
            </a>
        </div>

        <div class="flex items-center justify-between mb-6">
            <h3 class="text-xl font-bold text-gray-800 flex items-center gap-2">
                <span class="w-2 h-6 bg-yellow-500 rounded-full"></span> 
                Professores
            </h3>
            <span class="text-sm font-medium text-gray-500 bg-gray-100 px-3 py-1 rounded-full">
                {{ $igreja->professores()->ativos()->count() }} Professores
            </span>
        </div>

        <div class="mb-6">
            <form action="{{ route('perfil.coordenador.igreja.coordenacao.index', [$coordenador, $igreja]) }}" method="GET" class="relative group">
                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                    <ion-icon name="search" class="text-slate-400 text-xl group-focus-within:text-violet-500 transition-colors"></ion-icon>
                </div>
                
                <input type="text" 
                    name="search" 
                    value="{{ request('search') }}" 
                    placeholder="Buscar professor pelo nome..." 
                    class="block w-full pl-12 pr-4 py-4 bg-white border border-slate-100 rounded-[1.5rem] shadow-sm focus:ring-4 focus:ring-violet-100 focus:border-violet-200 outline-none transition-all text-slate-600 font-medium">
                
                @if(request('search'))
                    <a href="{{ route('perfil.coordenador.igreja.coordenacao.index', [$coordenador, $igreja]) }}" class="absolute inset-y-0 right-0 pr-4 flex items-center text-slate-400 hover:text-red-500">
                        <ion-icon name="close-circle" class="text-xl"></ion-icon>
                    </a>
                @endif
            </form>
        </div>

        @if($professores && count($professores) > 0)
            <div id="search" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                @foreach($professores as $professor)
                    <a href="{{ route('perfil.coordenador.professor.show', [$coordenador, $professor]) }}" 
                    class="group bg-white border border-gray-100 rounded-2xl p-5 shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-300 flex flex-col items-center text-center">
                        
                        <div class="relative w-24 h-24 mb-4">

                            @if($professor->foto)
                                <img src="{{ asset('storage/' . $professor->foto) }}" 
                                    class="w-full h-full object-cover rounded-full border-4 border-white shadow-md relative z-10">
                            @else
                                <div class="w-full h-full bg-gray-200 rounded-full flex items-center justify-center text-gray-500 text-xl">
                                    {{ substr($professor->nome, 0, 1) }}
                                </div>
                            @endif

                            @if($professor->apoio)
                                <span class="absolute bottom-0 left-1/2 -translate-x-1/2 
                                            bg-purple-300 text-purple-800 text-[10px] font-bold 
                                            px-2 py-0.5 rounded-full shadow-md z-20">
                                    Apoio
                                </span>
                            @endif

                        </div>
                            
                        <h4 class="font-bold text-gray-800 group-hover:text-yellow-600 transition-colors line-clamp-1">
                            {{ $professor->nome }}
                        </h4>
                        
                        <div class="mt-2 flex flex-wrap justify-center gap-1">
                            @forelse($professor->classeAlunos as $classe) 
                                <span class="inline-block px-2 py-0.5 bg-yellow-50 text-yellow-600 text-[10px] font-bold uppercase rounded-md border border-yellow-100">
                                    {{ $classe->nome }}
                                </span>
                            @empty
                                <span class="text-[10px] text-gray-400 italic">Sem turma alocada</span>
                            @endforelse
                        </div>
                        
                        <div class="mt-auto pt-4 w-full border-t border-gray-50 flex justify-center">
                            <span class="text-xs font-semibold text-gray-400 group-hover:text-yellow-600 flex items-center gap-1 transition-colors">
                                Ver perfil completo
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M9 5l7 7-7 7"/></svg>
                            </span>
                        </div>
                    </a>
                @endforeach
            </div>
        @else
            <div class="bg-gray-50 border-2 border-dashed border-gray-200 rounded-2xl p-10 text-center text-gray-400">
                <p>Nenhum professor cadastrado nesta unidade.</p>
            </div>
        @endif

        {{-- LINKS DE PAGINAÇÃO --}}
        <div class="mt-8">
            {{ $professores->withQueryString()->links() }}
        </div>
    </section>

    <!-- EVENTOS -->
    <section class="mb-12">
        <div class="flex flex-col md:flex-row md:items-center justify-between mb-8 gap-4">
            <div>
                <h3 class="text-xl font-bold text-gray-800 flex items-center gap-2">
                    <span class="w-2 h-6 bg-purple-600 rounded-full"></span> 
                    Próximos Eventos
                </h3>
                <p class="text-sm text-gray-500">Gestão de congressos e inscrições.</p>
            </div>
            <a href="{{ route('perfil.coordenador.igreja.evento.create', ['coordenador' => $coordenador, 'igreja' => $igreja]) }}" 
            class="inline-flex items-center justify-center px-5 py-2.5 bg-purple-600 hover:bg-purple-700 text-white text-sm font-bold rounded-xl transition shadow-lg shadow-purple-100 group">
                <svg class="w-4 h-4 mr-2 group-hover:rotate-90 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Cadastrar Evento
            </a>
        </div>

        @if($igreja->eventos && count($igreja->eventos) > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($igreja->eventos as $evento)
                    <div class="group bg-white rounded-3xl border border-gray-100 shadow-sm hover:shadow-2xl transition-all duration-500 overflow-hidden flex flex-col">
                        
                        <div class="relative h-44 overflow-hidden">
                            <img src="{{ $evento->banner ? asset('storage/' . $evento->banner) : asset('img/default-event.png') }}" 
                                alt="{{ $evento->nome }}" 
                                class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                            
                            <div class="absolute bottom-4 right-4">
                                <span class="px-3 py-1.5 bg-purple-500 text-white text-sm font-bold rounded-lg shadow-lg">
                                    {{ $evento->taxa_inscricao > 0 ? $evento->taxa_inscricao_formatado : 'Gratuito' }}
                                </span>
                            </div>
                        </div>

                        <div class="p-6 flex-1 flex flex-col">
                            <div class="flex items-center gap-2 text-purple-600 text-xs font-bold uppercase tracking-tighter mb-2">
                                <span class="px-2 py-0.5 bg-purple-50 rounded">{{ $evento->tipo_evento_enum }}</span>
                                <span>•</span>
                                <span>{{ $evento->dt_inicio_formatado }}</span>
                            </div>

                            <h4 class="text-xl font-extrabold text-gray-800 leading-tight mb-4 group-hover:text-purple-600 transition-colors">
                                {{ $evento->nome }}
                            </h4>

                            <div class="bg-gray-50 rounded-2xl p-3 mb-4">
                                <p class="text-[10px] text-gray-400 uppercase font-bold mb-1">Período de Inscrições</p>
                                <div class="flex items-center gap-2 text-gray-700 text-xs font-semibold">
                                    <svg class="w-4 h-4 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                    <span>{{ $evento->dt_inicio_inscricoes_formatado }} até {{ $evento->dt_limite_inscricoes_formatado }}</span>
                                </div>
                            </div>

                            <div class="mt-auto pt-4 border-t border-gray-50 flex items-center justify-between">
                                <a href="{{ route('perfil.coordenador.igreja.evento.show', ['coordenador' => $coordenador, 'igreja' => $igreja, 'evento' => $evento]) }}" 
                                class="text-sm font-bold text-gray-900 flex items-center gap-1 hover:gap-2 transition-all">
                                    Gerenciar Inscrições
                                    <svg class="w-4 h-4 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            @endif
    </section>
</div>

@endsection