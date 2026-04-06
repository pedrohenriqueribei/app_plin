@extends('perfil.layouts.base')

@section('titulo', 'Painel da Igreja')

@section('conteudo')
<div class="max-w-5xl mx-auto my-12 px-4">
    
    <div class="flex flex-col md:flex-row justify-between items-center mb-8 gap-4">
        <div>
            <h1 class="text-3xl font-extrabold text-gray-900 tracking-tight">Painel da Igreja</h1>
            <p class="text-gray-500">Gerenciamento de atividades, equipes e programações.</p>
        </div>
        <a href="{{ route('perfil.coordenador.show', ['coordenador' => $coordenador]) }}" 
           class="flex items-center gap-2 px-4 py-2 bg-white border border-gray-300 rounded-lg shadow-sm text-sm font-medium text-gray-700 hover:bg-gray-50 transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            Voltar ao Perfil
        </a>
    </div>

    @component('msg_feedback_session') @endcomponent

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden mb-8">
        <div class="p-8">
            <div class="flex flex-col md:flex-row gap-8 items-center md:items-start">
                @if($igreja->logo)
                    <div class="relative group">
                        <div class="absolute -inset-1 bg-gradient-to-r from-blue-600 to-indigo-600 rounded-2xl blur opacity-25 group-hover:opacity-50 transition duration-1000"></div>
                        <img src="{{ asset('storage/' . $igreja->logo) }}" alt="logo" class="relative w-44 h-44 object-cover rounded-2xl shadow-lg border-4 border-white">
                    </div>
                @endif

                <div class="flex-1 grid grid-cols-1 md:grid-cols-2 gap-y-4 gap-x-8">
                    <div class="md:col-span-2">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $igreja->ativo ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                            {{ $igreja->ativo ? 'Ativa' : 'Inativa' }}
                        </span>
                        <h2 class="text-2xl font-bold text-gray-800 mt-2">{{ $igreja->nome }}</h2>
                    </div>
                    
                    <div class="text-sm"><p class="text-gray-500 uppercase text-xs font-semibold">CNPJ</p><p class="text-gray-900 font-medium">{{ $igreja->cnpj }}</p></div>
                    <div class="text-sm"><p class="text-gray-500 uppercase text-xs font-semibold">Razão Social</p><p class="text-gray-900 font-medium">{{ $igreja->razao_social }}</p></div>
                    <div class="text-sm"><p class="text-gray-500 uppercase text-xs font-semibold">Telefone</p><p class="text-gray-900 font-medium">{{ $igreja->telefone }}</p></div>
                    <div class="text-sm"><p class="text-gray-500 uppercase text-xs font-semibold">Tipo de Unidade</p><p class="text-gray-900 font-medium">{{ $igreja->tipo_formatado }}</p></div>
                </div>
            </div>
        </div>
    </div>

    <!-- MENU RÁPIDO -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 mb-12">
        @php
            $actions = [
                ['route' => 'perfil.coordenador.igreja.checkin.hoje', 'color' => 'emerald', 'icon' => 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z', 'title' => 'Check-ins', 'desc' => 'Monitoração de hoje'],
                ['route' => 'perfil.coordenador.igreja.agenda.index', 'color' => 'blue', 'icon' => 'M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z', 'title' => 'Agenda', 'desc' => 'Planejamento semanal'],
                ['route' => 'perfil.coordenador.igreja.escala.index', 'color' => 'rose', 'icon' => 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z', 'title' => 'Escala', 'desc' => 'Gestão de equipe'],
                ['route' => 'perfil.coordenador.igreja.aniversarios', 'color' => 'yellow', 'icon' => 'M12 22a8 8 0 008-8V9a2 2 0 00-2-2H6a2 2 0 00-2 2v5a8 8 0 008 8z M12 7V2 M10 3a2 2 0 114 0 2 2 0 01-4 0z M7 12v-1 M12 12v-1 M17 12v-1', 'title' => 'Aniversariantes', 'desc' => 'Lista de Aniversariantes do Mês' ]
            ];
        @endphp

        @foreach($actions as $action)
        <a href="{{ route($action['route'], ['coordenador' => $coordenador, 'igreja' => $igreja]) }}" 
           class="group p-6 bg-white rounded-2xl border border-gray-100 shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
            <div class="flex items-center gap-4">
                <div class="p-3 bg-{{ $action['color'] }}-50 text-{{ $action['color'] }}-600 rounded-xl group-hover:bg-{{ $action['color'] }}-600 group-hover:text-white transition-colors">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $action['icon'] }}"></path></svg>
                </div>
                <div>
                    <h3 class="font-bold text-gray-900">{{ $action['title'] }}</h3>
                    <p class="text-sm text-gray-500">{{ $action['desc'] }}</p>
                </div>
            </div>
        </a>
        @endforeach
    </div>

    <!-- PASTORES -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-12">
        
        <section class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm">
            <h3 class="text-lg font-bold text-gray-800 mb-6 flex items-center gap-2">
                <span class="w-2 h-6 bg-indigo-600 rounded-full"></span> Pastores
            </h3>
            <div class="space-y-4">
                @forelse($igreja->pastores as $pastor)
                <div class="flex items-center gap-4 p-3 rounded-xl hover:bg-gray-50 transition">
                    <img src="{{ $pastor->foto ? asset('storage/' . $pastor->foto) : asset('img/default-user.png') }}" class="w-12 h-12 rounded-full object-cover border-2 border-indigo-100">
                    <span class="font-medium text-gray-700">{{ $pastor->nome }}</span>
                </div>
                @empty
                    <p class="text-sm text-gray-400 italic">Nenhum pastor cadastrado.</p>
                @endforelse
            </div>
        </section>

        <section class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm">
            <h3 class="text-lg font-bold text-gray-800 mb-6 flex items-center gap-2">
                <span class="w-2 h-6 bg-blue-600 rounded-full"></span> Classes & Turmas
            </h3>
            <div class="grid grid-cols-1 gap-3">
                @forelse($igreja->classeAlunos as $turma)
                <a href="{{ route('perfil.coordenador.igreja.classe.show', ['coordenador' => $coordenador, 'classeAluno' => $turma , 'igreja' => $igreja]) }}" 
                   class="flex items-center justify-between p-4 border border-gray-100 rounded-xl hover:bg-blue-50 hover:border-blue-200 transition group">
                    <div class="flex items-center gap-3">
                        @if($turma->foto)
                            <img src="{{ asset('storage/' . $turma->foto) }}" class="w-10 h-10 rounded-full object-cover">
                        @else
                            <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center text-blue-600 font-bold">
                                {{ substr($turma->nome, 0, 1) }}
                            </div>
                        @endif
                        <span class="font-semibold text-gray-700 group-hover:text-blue-700">{{ $turma->nome }}</span>
                    </div>
                    <svg class="w-5 h-5 text-gray-300 group-hover:text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </a>
                @empty
                    <p class="text-sm text-gray-400 italic">Nenhuma turma cadastrada.</p>
                @endforelse
            </div>
        </section>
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
            <form action="{{ route('perfil.coordenador.igreja.show', [$coordenador, $igreja]) }}" method="GET" class="relative group">
                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                    <ion-icon name="search-outline" class="text-slate-400 text-xl group-focus-within:text-violet-500 transition-colors"></ion-icon>
                </div>
                
                <input type="text" 
                    name="search_coordenador" 
                    value="{{ request('search_coordenador') }}" 
                    placeholder="Buscar coordenador pelo nome..." 
                    class="block w-full pl-12 pr-4 py-4 bg-white border border-slate-100 rounded-[1.5rem] shadow-sm focus:ring-4 focus:ring-violet-100 focus:border-violet-200 outline-none transition-all text-slate-600 font-medium">
                
                @if(request('search_coordenador'))
                    <a href="{{ route('perfil.coordenador.igreja.show', [$coordenador, $igreja]) }}" class="absolute inset-y-0 right-0 pr-4 flex items-center text-slate-400 hover:text-red-500">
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
            <form action="{{ route('perfil.coordenador.igreja.show', [$coordenador, $igreja]) }}" method="GET" class="relative group">
                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                    <ion-icon name="search-outline" class="text-slate-400 text-xl group-focus-within:text-violet-500 transition-colors"></ion-icon>
                </div>
                
                <input type="text" 
                    name="search" 
                    value="{{ request('search') }}" 
                    placeholder="Buscar professor pelo nome..." 
                    class="block w-full pl-12 pr-4 py-4 bg-white border border-slate-100 rounded-[1.5rem] shadow-sm focus:ring-4 focus:ring-violet-100 focus:border-violet-200 outline-none transition-all text-slate-600 font-medium">
                
                @if(request('search'))
                    <a href="{{ route('perfil.coordenador.igreja.show', [$coordenador, $igreja]) }}" class="absolute inset-y-0 right-0 pr-4 flex items-center text-slate-400 hover:text-red-500">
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

    <!-- CULTOS -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden mb-8">
        <div class="border-b border-gray-100 p-6 flex justify-between items-center">
            <h3 class="text-xl font-bold text-gray-800">Programação de Cultos</h3>
            <a href="{{ route('perfil.coordenador.igreja.culto.create', ['coordenador' => $coordenador, 'igreja' => $igreja]) }}" 
               class="inline-flex items-center px-4 py-2 bg-emerald-600 text-white rounded-lg text-sm font-semibold hover:bg-emerald-700 transition shadow-sm">
                + Novo Culto
            </a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-gray-50 text-gray-500 text-xs uppercase tracking-wider">
                    <tr>
                        <th class="px-6 py-4 font-semibold">Culto</th>
                        <th class="px-6 py-4 font-semibold">Dia</th>
                        <th class="px-6 py-4 font-semibold">Horário</th>
                        <th class="px-6 py-4 font-semibold"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($igreja->cultos as $culto)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                @if($culto->banner)
                                    <img src="{{ asset('storage/' . $culto->banner) }}" class="w-10 h-10 rounded object-cover shadow-sm">
                                @endif
                                <span class="font-bold text-gray-700">{{ $culto->nome }}</span>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-gray-600 text-sm font-medium">{{ $culto->dia_semana_enum }}</td>
                        <td class="px-6 py-4">
                            <span class="px-2 py-1 bg-gray-100 text-gray-600 rounded text-xs font-mono">{{ $culto->hr_inicio }} - {{ $culto->hr_fim }}</span>
                        </td>
                        <td class="px-6 py-4 text-right">
                            <a href="{{ route('perfil.coordenador.igreja.culto.show', ['coordenador' => $coordenador, 'igreja' => $igreja, 'culto' => $culto]) }}" class="text-indigo-600 hover:text-indigo-900 font-semibold text-sm">Detalhes</a>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="4" class="px-6 py-8 text-center text-gray-400 italic">Nenhum culto agendado.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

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

    <!-- ENDEREÇO -->
    @if($igreja->endereco)
    <div class="bg-gray-900 rounded-2xl p-8 text-white shadow-lg relative overflow-hidden">
        <div class="absolute top-0 right-0 p-8 opacity-10">
            <svg class="w-32 h-32" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5a2.5 2.5 0 010-5 2.5 2.5 0 010 5z"/></svg>
        </div>
        <h3 class="text-lg font-bold mb-6 flex items-center gap-2"> Localização </h3>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 text-sm">
            <div>
                <p class="text-gray-400 uppercase text-xs font-bold tracking-widest mb-1">Endereço</p>
                <p>{{ $igreja->endereco->logradouro }}, {{ $igreja->endereco->numero }}</p>
                <p>{{ $igreja->endereco->bairro }}</p>
            </div>
            <div>
                <p class="text-gray-400 uppercase text-xs font-bold tracking-widest mb-1">Cidade</p>
                <p>{{ $igreja->endereco->cidade }} - {{ $igreja->endereco->estado }}</p>
                <p>CEP: {{ $igreja->endereco->cep }}</p>
            </div>
            <div>
                <p class="text-gray-400 uppercase text-xs font-bold tracking-widest mb-1">Complemento</p>
                <p>{{ $igreja->endereco->complemento ?: 'Sem observações' }}</p>
            </div>
        </div>
    </div>
    @endif

</div>
@endsection