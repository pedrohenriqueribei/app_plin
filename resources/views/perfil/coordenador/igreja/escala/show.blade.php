@extends('perfil.layouts.base')

@section('titulo', 'Escala de professores')

@section('conteudo')

<main class="max-w-5xl mx-auto mt-12 px-4 pb-20">

    @component('msg_feedback_session') @endcomponent

    {{-- CABEÇALHO DO PAINEL DO CULTO --}}
    <section class="bg-white rounded-[2.5rem] shadow-xl shadow-slate-200/60 border border-slate-100 overflow-hidden mb-8">
        
        {{-- ÁREA DO GRADIENTE E INFORMAÇÕES --}}
        <div class="bg-gradient-to-r from-blue-600 to-sky-600 px-8 py-10 text-white">
            <div class="flex flex-col lg:flex-row items-center gap-8">
                
                {{-- BANNER DO CULTO OU ÍCONE --}}
                <div class="relative shrink-0">
                    @if($culto->banner)
                        <div class="w-32 h-32 md:w-40 md:h-40 rounded-[2rem] overflow-hidden shadow-2xl border-4 border-white/20 ring-1 ring-white/10">
                            <img src="{{ asset('storage/' . $culto->banner) }}" 
                                alt="Banner do Culto" 
                                class="w-full h-full object-cover">
                        </div>
                    @else
                        <div class="w-32 h-32 md:w-40 md:h-40 rounded-[2rem] bg-white/10 backdrop-blur-md border border-white/20 flex items-center justify-center text-white shadow-xl">
                            <ion-icon name="calendar" class="text-6xl opacity-50"></ion-icon>
                        </div>
                    @endif
                    
                    {{-- SELO DE HORÁRIO FLUTUANTE --}}
                    <div class="absolute -bottom-3 left-1/2 -translate-x-1/2 bg-amber-400 text-amber-950 px-4 py-1 rounded-full text-[10px] font-black uppercase tracking-widest shadow-lg whitespace-nowrap">
                        Início: {{ $culto->hr_inicio }}
                    </div>
                </div>

                {{-- TEXTOS --}}
                <div class="flex-1 text-center lg:text-left">
                    <div class="flex flex-wrap justify-center lg:justify-start gap-3 mb-4">
                        <span class="px-4 py-1 rounded-full bg-white/20 text-[10px] font-black uppercase tracking-[0.2em] backdrop-blur-sm">
                            {{ \Carbon\Carbon::parse($data)->translatedFormat('d \d\e F, Y') }}
                        </span>
                        <span class="px-4 py-1 rounded-full bg-indigo-400/30 text-white text-[10px] font-black uppercase tracking-[0.2em] border border-white/10">
                            Painel Administrativo
                        </span>
                    </div>

                    <h1 class="text-4xl md:text-5xl font-black tracking-tight leading-none mb-3">
                        {{ $culto->nome }}
                    </h1>

                    <p class="text-indigo-100/80 font-medium text-lg max-w-xl">
                        Gestão centralizada de check-ins, escalas e presença ministerial.
                    </p>
                </div>

                {{-- AÇÕES DO CABEÇALHO --}}
                <div class="flex flex-col gap-3 w-full lg:w-auto">
                    <a href="{{ route('perfil.coordenador.igreja.escala.create', ['coordenador' => $coordenador, 'igreja' => $igreja, 'culto' => $culto, 'dt_escala' => $data]) }}" 
                    class="inline-flex items-center justify-center px-8 py-4 bg-white text-blue-600 rounded-2xl font-black text-xs uppercase tracking-widest shadow-xl hover:bg-indigo-50 transition-all hover:scale-105 active:scale-95 group">
                        <ion-icon name="person-add" class="mr-2 text-lg group-hover:rotate-12 transition-transform"></ion-icon>
                        Escalar Professores
                    </a>
                    
                    <a href="{{ route('perfil.coordenador.igreja.escala.index', ['coordenador' => $coordenador, 'igreja' => $igreja]) }}" class="inline-flex items-center justify-center px-8 py-3 bg-white/10 backdrop-blur rounded-2xl text-[10px] font-black text-white uppercase tracking-widest hover:bg-white/20 transition">
                        <ion-icon name="chevron-back" class="mr-2"></ion-icon>
                        Voltar para escala
                    </a>
                </div>
            </div>
        </div>

        {{-- BARRA DE STATUS RÁPIDA (SUB-CABEÇALHO) --}}
        <div class="grid grid-cols-2 md:grid-cols-4 border-t border-slate-50 bg-slate-50/50">
            <div class="p-6 border-r border-slate-100 text-center">
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Total Check-ins</p>
                <p class="text-2xl font-black text-slate-700">{{ $culto->checkins->count() }}</p>
            </div>
            <div class="p-6 border-r border-slate-100 text-center">
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Professores</p>
                <p class="text-2xl font-black text-slate-700">{{ $escalasDoDia->count() }}</p>
            </div>
            <div class="p-6 border-r border-slate-100 text-center">
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Capacidade de crianças</p>
                <p class="text-2xl font-black text-emerald-600">{{ number_format($capacidade, 2, ',', '.') }}%</p>
            </div>
            
            <div class="p-6 text-center">
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Status do Culto</p>
                @if($culto->estaEmAndamento($data))
                    <div class="flex items-center justify-center gap-2 mt-1">
                        <span class="relative flex h-3 w-3">
                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-3 w-3 bg-emerald-500"></span>
                        </span>
                        <span class="text-sm font-black text-slate-700 uppercase tracking-tighter">Ao Vivo</span>
                    </div>
                @else
                    <span class="text-sm font-black text-slate-700 uppercase tracking-tighter">OFF</span>
                @endif
            </div>
        </div>
    </section>

    <section class="mb-12">
        {{-- TÍTULO DA SEÇÃO --}}
        <div class="flex items-center justify-between mb-8">
            <div class="flex items-center gap-3">
                <span class="w-2.5 h-8 bg-amber-400 rounded-full shadow-[0_0_15px_rgba(251,191,36,0.4)]"></span>
                <div>
                    <h2 class="text-2xl font-black text-slate-800 tracking-tight">Escala Ministerial</h2>
                    <p class="text-xs font-bold text-slate-400 uppercase tracking-widest">Controle de Presença por Classe</p>
                </div>
            </div>
            
            <span class="px-4 py-1.5 bg-slate-100 text-slate-500 rounded-2xl text-[10px] font-black uppercase tracking-widest border border-slate-200">
                {{ $escalasDoDia->count() }} Classes Escaladas
            </span>
        </div>

        @if($escalasDoDia->count())
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($escalasDoDia as $escala)
                    <div class="group bg-white border border-slate-100 rounded-[2.5rem] p-6 shadow-xl shadow-slate-200/40 hover:shadow-indigo-100/50 transition-all duration-500 hover:-translate-y-1">
                        
                        {{-- HEADER DO CARD: CLASSE --}}
                        <div class="flex items-center gap-4 mb-6">
                            <div class="w-16 h-16 rounded-[1.2rem] overflow-hidden shadow-md ring-4 ring-slate-50">
                                @if($escala->classe->foto)
                                    <img src="{{ asset('storage/' . $escala->classe->foto) }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                                @else
                                    <div class="w-full h-full bg-gradient-to-br from-indigo-50 to-blue-50 flex items-center justify-center text-indigo-300">
                                        <ion-icon name="school" class="text-3xl"></ion-icon>
                                    </div>
                                @endif
                            </div>
                            <div>
                                <p class="text-[10px] font-black text-slate-500 uppercase tracking-[0.2em] mb-0.5">Gestão de Turma</p>
                                <h4 class="font-black text-blue-800 text-lg leading-tight">{{ $escala->classe->nome }}</h4>
                            </div>
                        </div>

                        <div class="space-y-4">
                            {{-- BLOCO: PROFESSOR TITULAR --}}
                            <div class="relative p-4 rounded-3xl bg-slate-50 border border-slate-100 group/item">
                                <div class="flex justify-between items-start mb-4">
                                    <div>
                                        <p class="text-[9px] font-black uppercase text-slate-400 tracking-widest mb-1">Professor Titular</p>
                                        <p class="font-black text-slate-700 leading-tight">{{ $escala->professor?->nome }}</p>
                                    </div>
                                    <span class="px-3 py-1 rounded-xl text-[9px] font-black uppercase tracking-tighter shadow-sm
                                        bg-{{ $escala->status?->color() }}-100 text-{{ $escala->status?->color() }}-700 border border-{{ $escala->status?->color() }}-200">
                                        {{ $escala->status?->label() ?? 'Pendente' }}
                                    </span>
                                </div>

                                {{-- AÇÕES TITULAR --}}
                                <div class="flex gap-2">
                                    @if($escala->professor)
                                    <form action="{{ route('perfil.coordenador.igreja.escala.lancar.presenca', ['escala' => $escala ,'coordenador' => $coordenador, 'igreja' => $igreja, 'professor' => $escala->professor]) }}" method="post" class="flex-1">
                                        @csrf @method('PATCH')
                                        <button class="w-full py-2.5 bg-white text-emerald-600 text-[10px] font-black uppercase tracking-widest rounded-xl shadow-sm border border-emerald-100 hover:bg-emerald-500 hover:text-white hover:border-emerald-500 transition-all active:scale-95">
                                            Presente
                                        </button>
                                    </form>
                                    <form action="{{ route('perfil.coordenador.igreja.escala.lancar.falta', ['escala' => $escala ,'coordenador' => $coordenador, 'igreja' => $igreja, 'professor' => $escala->professor]) }}" method="post" class="flex-1">
                                        @csrf @method('PATCH')
                                        <button class="w-full py-2.5 bg-white text-rose-500 text-[10px] font-black uppercase tracking-widest rounded-xl shadow-sm border border-rose-100 hover:bg-rose-500 hover:text-white hover:border-rose-500 transition-all active:scale-95">
                                            Faltou
                                        </button>
                                    </form>
                                    @else
                                    <div class="p-4 rounded-3xl border-2 border-dashed border-slate-100 flex flex-col items-center justify-center text-center">
                                        <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Sem Professor Definido</p>
                                    </div>
                                @endif
                                </div>
                            </div>

                            {{-- BLOCO: PROFESSOR APOIO --}}
                            @if($escala->apoio)
                                <div class="relative p-4 rounded-3xl bg-indigo-50/50 border border-indigo-100/50">
                                    <div class="flex justify-between items-start mb-4">
                                        <div>
                                            <p class="text-[9px] font-black uppercase text-indigo-400 tracking-widest mb-1">Apoio de Sala</p>
                                            <p class="font-black text-slate-700 leading-tight">{{ $escala->apoio->nome }}</p>
                                        </div>
                                        <span class="px-3 py-1 rounded-xl text-[9px] font-black uppercase tracking-tighter shadow-sm
                                            bg-{{ $escala->status_apoio?->color() }}-100 text-{{ $escala->status_apoio?->color() }}-700 border border-{{ $escala->status_apoio?->color() }}-200">
                                            {{ $escala->status_apoio?->label() ?? 'Pendente' }}
                                        </span>
                                    </div>

                                    <div class="flex gap-2">
                                        <form action="{{ route('perfil.coordenador.igreja.escala.lancar.presenca', ['escala' => $escala ,'coordenador' => $coordenador, 'igreja' => $igreja, 'professor' => $escala->apoio]) }}" method="post" class="flex-1">
                                            @csrf @method('PATCH')
                                            <button class="w-full py-2.5 bg-white text-indigo-600 text-[10px] font-black uppercase tracking-widest rounded-xl shadow-sm border border-indigo-100 hover:bg-indigo-500 hover:text-white hover:border-indigo-500 transition-all active:scale-95">
                                                Presente
                                            </button>
                                        </form>
                                        <form action="{{ route('perfil.coordenador.igreja.escala.lancar.falta', ['escala' => $escala ,'coordenador' => $coordenador, 'igreja' => $igreja, 'professor' => $escala->apoio]) }}" method="post" class="flex-1">
                                            @csrf @method('PATCH')
                                            <button class="w-full py-2.5 bg-white text-rose-500 text-[10px] font-black uppercase tracking-widest rounded-xl shadow-sm border border-rose-100 hover:bg-rose-500 hover:text-white hover:border-rose-500 transition-all active:scale-95">
                                                Faltou
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            @else
                                <div class="p-4 rounded-3xl border-2 border-dashed border-slate-100 flex flex-col items-center justify-center text-center">
                                    <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Sem Apoio Definido</p>
                                </div>
                            @endif
                        </div>
                        <div class="flex items-center gap-2 mt-2">
                            <a href="{{ route('perfil.coordenador.igreja.escala.edit', ['coordenador' => $coordenador, 'igreja' => $igreja, 'escala' => $escala]) }}" class="flex-1">
                                <button class="w-full py-2.5 bg-white text-amber-500 text-[10px] font-black uppercase tracking-widest rounded-xl shadow-sm border border-amber-100 hover:bg-amber-500 hover:text-white transition-all active:scale-95">
                                    Modificar Escala
                                </button>
                            </a>

                            <form action="{{ route('perfil.coordenador.igreja.escala.destroy', ['coordenador' => $coordenador, 'igreja' => $igreja, 'escala' => $escala]) }}" 
                                method="POST" 
                                onsubmit="return confirm('Excluir permanentemente?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="px-3 py-2.5 text-red-400 hover:text-red-600 transition rounded-xl border border-red-100" title="Excluir esta escala">
                                    <x-heroicon-s-trash class="w-4 h-4"></x-heroicon-s-trash>
                                </button>
                            </form>

                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="bg-slate-50 border-2 border-dashed border-slate-200 rounded-[3rem] p-16 text-center">
                <div class="w-20 h-20 bg-slate-100 rounded-full flex items-center justify-center mx-auto mb-4 text-slate-300 text-4xl">
                    <ion-icon name="calendar"></ion-icon>
                </div>
                <h3 class="text-lg font-black text-slate-800">Nenhuma escala para este culto</h3>
                <p class="text-slate-500 text-sm max-w-xs mx-auto mt-1">Comece escalando os professores clicando no botão acima.</p>
            </div>
        @endif
    </section>

    <section>
        <div class="flex items-center justify-between mb-6">
            <div class="flex items-center gap-2">
                <span class="w-2 h-6 bg-indigo-500 rounded-full"></span>
                <h2 class="text-xl font-bold text-gray-800">Check-in de Crianças</h2>
            </div>
            @if(isset($culto) && $culto->checkins->count() > 0)
                <a href="{{ route('perfil.coordenador.igreja.culto.checkins.index', ['coordenador' => $coordenador, 'igreja' => $igreja, 'culto' => $culto, 'data' => $data ]) }}" 
                   class="text-xs font-black uppercase tracking-wider bg-green-600 text-white px-5 py-2.5 rounded-xl hover:bg-green-700 transition-colors shadow-lg shadow-green-200">
                    Ver Detalhes de check-in's de crianças
                </a>
            @endif
            <div class="bg-indigo-600 text-white px-4 py-1 rounded-full text-sm font-black">
                TOTAL: {{ $culto->checkins->count() }}
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            @forelse ($culto->igreja->classeAlunos as $classe)
                <div class="bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden flex flex-col">
                    <div class="bg-gray-50 p-4 border-b border-gray-100 flex justify-between items-center">
                        <div>
                            <h3 class="font-black text-gray-800 uppercase text-sm tracking-tight">{{ $classe->nome }}</h3>
                            <p class="text-[10px] text-gray-400 font-bold uppercase">{{ $classe->idade_min }} a {{ $classe->idade_max }} ANOS</p>
                        </div>
                        @php
                            $checkinsClasse = $culto->checkins->filter(function ($checkin) use ($classe) {
                                $idade = $checkin->crianca->idade;
                                return $idade >= $classe->idade_min && $idade <= $classe->idade_max;
                            });
                        @endphp
                        <span class="bg-white px-3 py-1 rounded-lg border border-gray-200 text-xs font-bold text-gray-600">
                            {{ $checkinsClasse->count() }} crianças
                        </span>
                    </div>

                    <div class="p-4 flex-1">
                        @if ($checkinsClasse->isNotEmpty())
                            <ul class="divide-y divide-gray-50">
                                @foreach ($checkinsClasse as $checkin)
                                    <li class="py-3 flex items-center justify-between group">
                                        <div class="flex items-center gap-3">
                                            <div class="w-10 h-10 rounded-full overflow-hidden border-2 border-white shadow-sm ring-2 ring-gray-50">
                                                <img src="{{ $checkin->crianca->foto ? asset('storage/' . $checkin->crianca->foto) : asset('img/default-avatar.png') }}" class="w-full h-full object-cover">
                                            </div>

                                            <a href="{{ route('perfil.coordenador.igreja.checkin.crianca.show', ['coordenador' => $coordenador, 'igreja' => $igreja, 'check_in' => $checkin]) }}" 
                                                       class="text-sm font-bold text-gray-700 hover:text-green-600">
                                                <div>
                                                    <p class="text-sm font-bold text-gray-800 hover:text-green-600">{{ $checkin->crianca->nome }}</p>
                                                    <p class="text-[10px] text-gray-400 font-medium">Resp: {{ $checkin->mae->nome ?? $checkin->pai->nome ?? 'N/A' }}</p>
                                                </div>
                                            </a>
                                        </div>
                                        <span class="text-[10px] font-bold px-2 py-0.5 rounded-md {{ $checkin->crianca->sexo_enum == 'Masculino' ? 'bg-blue-50 text-blue-500' : 'bg-pink-50 text-pink-500' }}">
                                            {{ substr($checkin->crianca->sexo_enum, 0, 1) }}
                                        </span>
                                    </li>
                                @endforeach
                            </ul>
                        @else
                            <div class="h-full flex items-center justify-center py-6">
                                <p class="text-xs text-gray-300 italic">Nenhum aluno nesta classe ainda.</p>
                            </div>
                        @endif
                    </div>
                </div>
            @empty
                <p class="col-span-full text-center text-gray-400">Nenhuma classe cadastrada.</p>
            @endforelse
        </div>
    </section>

    <div class="botao_centralizado">
        <a href="{{ route('perfil.coordenador.igreja.escala.index', ['coordenador' => $coordenador, 'igreja' => $igreja]) }}" 
           class="botao_escuro">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            Voltar para Escala Semanal
        </a>
    </div>

</main>

@endsection