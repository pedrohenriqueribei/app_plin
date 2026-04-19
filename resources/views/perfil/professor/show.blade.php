@extends('perfil.layouts.base')

@section('titulo', 'Perfil Professor')

@section('conteudo')

<div class="max-w-7xl mx-auto space-y-6 pb-12 px-4">
    
    @component('msg_feedback_session')
    @endcomponent

    {{-- CARD DE HEADER --}}
    <div class="bg-white rounded-[2.5rem] shadow-sm border border-slate-100 overflow-hidden">
        @if($professor->sexo == \App\Enums\Sexo::MASCULINO)
        <div class="h-40 bg-gradient-to-r from-indigo-600 via-blue-600 to-blue-500"></div>
        @else
        <div class="h-40 bg-gradient-to-r from-pink-400  to-pink-300"></div>
        @endif
        <div class="px-8 pb-8">
            <div class="relative flex flex-col md:flex-row items-center md:items-end -mt-20 gap-6">
                <div class="relative">
                    @if($professor->foto)
                        <img src="{{ asset('storage/' . $professor->foto) }}" alt="Foto" class="w-44 h-44 rounded-[2.5rem] object-cover border-8 border-white shadow-2xl">
                    @else
                        <div class="w-44 h-44 rounded-[2.5rem] bg-slate-100 border-8 border-white shadow-2xl flex items-center justify-center">
                            <ion-icon name="person" class="text-6xl text-slate-300"></ion-icon>
                        </div>
                    @endif
                </div>

                <div class="flex-1 text-center md:text-left pb-4">
                    <h1 class="text-4xl font-black text-slate-900 tracking-tight">{{ $professor->nome }}</h1>
                    <p class="text-blue-600 font-bold uppercase text-xs tracking-[0.2em] mt-1">{{ $professor->igreja->nome }}</p>
                </div>

                @php
                    $percentual = $professor->percentual_presenca;
                    $cores = match (true) {
                        $percentual >= 70 => 'bg-emerald-50 text-emerald-600 border-emerald-100',
                        $percentual >= 50 => 'bg-amber-50 text-amber-600 border-amber-100',
                        default => 'bg-rose-50 text-rose-600 border-rose-100',
                    };
                @endphp
                <div class="flex flex-col items-center p-5 rounded-[2rem] border-2 {{ $cores }} min-w-[140px]">
                    <span class="text-[10px] uppercase font-black tracking-widest opacity-70">Assiduidade</span>
                    <span class="text-4xl font-black">{{ $percentual }}%</span>
                </div>
            </div>
        </div>
    </div>

    {{-- GRID PRINCIPAL --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        
        {{-- COLUNA ESQUERDA (SIDEBAR) - 4 Colunas --}}
        <div class="lg:col-span-4 space-y-6">
            
            {{-- Dados Pessoais --}}
            <div class="bg-white p-8 rounded-[2rem] shadow-sm border border-slate-100">
                <h3 class="text-xs font-black text-slate-400 uppercase tracking-widest mb-6 flex items-center gap-2">
                    <ion-icon name="finger-print" class="text-lg text-blue-500"></ion-icon>
                    Identificação
                </h3>
                <div class="space-y-5">
                    <div>
                        <p class="text-slate-400 font-bold uppercase text-[9px] tracking-widest mb-1">E-mail</p>
                        <p class="text-slate-700 font-black text-sm break-all">{{ $professor->email }}</p>
                    </div>
                    <div>
                        <p class="text-slate-400 font-bold uppercase text-[9px] tracking-widest mb-1">WhatsApp</p>
                        <p class="text-slate-700 font-black text-sm">{{ $professor->telefone }}</p>
                    </div>
                    <div class="flex gap-8">
                        <div>
                            <p class="text-slate-400 font-bold uppercase text-[9px] tracking-widest mb-1">Sexo</p>
                            <p class="text-slate-700 font-black text-sm">{{ $professor->sexo_enum }}</p>
                        </div>
                        <div>
                            <p class="text-slate-400 font-bold uppercase text-[9px] tracking-widest mb-1">Nascimento</p>
                            <p class="text-slate-700 font-black text-sm">{{ $professor->dt_nascimento_formatado }}</p>
                        </div>
                    </div>
                    <hr class="border-slate-50">
                    <div>
                        @if($professor->apoio)
                            <span class="flex items-center justify-center gap-2 py-3 bg-amber-50 text-amber-600 rounded-xl text-xs font-black uppercase tracking-tighter border border-amber-100">
                                <ion-icon name="people-outline" class="text-lg"></ion-icon> Professor de Apoio
                            </span>
                        @else
                            <span class="flex items-center justify-center gap-2 py-3 bg-blue-50 text-blue-600 rounded-xl text-xs font-black uppercase tracking-tighter border border-blue-100">
                                <ion-icon name="school-outline" class="text-lg"></ion-icon> Professor Titular
                            </span>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Atalhos Rápidos --}}
            <div class="space-y-3">
                <a href="{{ route('perfil.professor.escala.index', ['professor' => $professor]) }}" 
                   class="flex items-center justify-between w-full p-5 text-white rounded-[1.5rem] shadow-xl shadow-slate-200 @if($professor->sexo == \App\Enums\Sexo::MASCULINO) hover:bg-blue-600 bg-blue-900 @else hover:bg-pink-400 bg-pink-600 @endif transition-all group">
                    <span class="font-black text-xs uppercase tracking-widest">Minhas Escalas</span>
                    <ion-icon name="list" class="text-xl text-slate-300  @if($professor->sexo == \App\Enums\Sexo::MASCULINO) group-hover:text-blue-600 @endif"></ion-icon>
                </a>

                <a href="{{ route('perfil.professor.igreja.agenda.index', ['professor' => $professor, 'igreja' => $professor->igreja->id ]) }}" 
                   class="flex items-center justify-between w-full p-5 bg-white text-slate-700 border border-slate-200 rounded-[1.5rem] shadow-sm @if($professor->sexo == \App\Enums\Sexo::MASCULINO) hover:border-blue-600 @else hover:border-pink-500 @endif transition-all group">
                    <span class="font-black text-xs uppercase tracking-widest">Agenda Ministerial</span>
                    <ion-icon name="calendar" class="text-xl opacity-50 group-hover:opacity-100"></ion-icon>
                </a>

            </div>

            {{-- Ações de Conta --}}
            <div class="p-6 bg-slate-50 rounded-[1.5rem] border border-dashed border-slate-200">
                <div class="flex flex-col gap-4">
                    <a href="{{ route('perfil.professor.form.password', ['professor' => $professor]) }}" class="text-[10px] font-black uppercase tracking-widest text-slate-500 hover:text-blue-600 flex items-center gap-2">
                        <ion-icon name="key-outline"></ion-icon> Alterar Minha Senha
                    </a>
                    <a href="{{ route('perfil.professor.edit', ['professor' => $professor]) }}" class="text-[10px] font-black uppercase tracking-widest text-slate-500 hover:text-blue-600 flex items-center gap-2">
                        <ion-icon name="create-outline"></ion-icon> Editar Informações
                    </a>
                </div>
            </div>
        </div>

        {{-- COLUNA DIREITA (MAIN CONTENT) - 8 Colunas --}}
        <div class="lg:col-span-8 space-y-8">
            
            {{-- SEÇÃO: ESCALAS PENDENTES (O que você pediu antes) --}}
            <section class="bg-white rounded-[2.5rem] p-8 shadow-sm border border-slate-200">
                <div class="flex items-center justify-between mb-8">
                    <h2 class="text-xl font-black text-slate-400 flex items-center gap-2">
                        <ion-icon name="calendar-number-outline" class="text-lg text-rose-500"></ion-icon>
                        Escalas Aguardando Confirmação
                    </h2>
                    <span class="px-4 py-1 bg-rose-50 text-rose-600 text-[10px] font-black rounded-full border border-rose-100 {{ $pendentes->count() > 0 ? 'animate-pulse' : '' }}">
                        {{ $pendentes->count() }} Pendência(s)
                    </span>
                </div>

                @if($pendentes->isEmpty())
                    <div class="py-12 text-center border-2 border-dashed border-slate-50 rounded-[2rem]">
                        <div class="bg-emerald-50 border border-emerald-100 p-8 rounded-[2rem] text-center">
                            <ion-icon name="happy" class="text-2xl text-emerald-700 mb-2"></ion-icon>
                            <p class="text-xs font-black text-emerald-700 uppercase tracking-widest">🎉 Nenhuma escala pendente no momento.</p>
                        </div>
                        
                    </div>
                @else
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        @foreach($pendentes as $escala)
                            <div class="bg-slate-50/50 border border-slate-100 p-5 rounded-[2rem] hover:bg-white hover:shadow-xl hover:shadow-slate-200/50 transition-all duration-300">
                                <div class="flex items-center gap-4 mb-4">
                                    <div class="w-12 h-12 bg-white rounded-2xl flex flex-col items-center justify-center shadow-sm border border-slate-100">
                                        <span class="text-sm font-black text-slate-800">{{ $escala->dt_escala->format('d') }}</span>
                                        <span class="text-[8px] font-black text-blue-500 uppercase">{{ $escala->dt_escala->locale('pt_BR')->shortMonthName }}</span>
                                    </div>
                                    <div>
                                        <h4 class="text-sm font-black text-slate-800 tracking-tight">{{ $escala->classe->nome }}</h4>
                                        <p class="text-[10px] font-bold text-slate-400 uppercase">{{ $escala->nome_hora }}</p>
                                    </div>
                                </div>
                                <div class="grid grid-cols-2 gap-2">
                                    <form action="{{ route('perfil.professor.escala.confirmar', [$professor, $escala]) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <button class="w-full py-2 bg-emerald-600 text-white rounded-xl text-[9px] font-black uppercase tracking-widest hover:bg-slate-900 transition-all">Confirmar</button>
                                    </form>
                                    <form action="{{ route('perfil.professor.escala.naoconfirmar', [$professor, $escala]) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <button class="w-full py-2 bg-white border border-slate-200 text-slate-400 rounded-xl text-[9px] font-black uppercase tracking-widest hover:text-rose-600">Recusar</button>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </section>

            {{-- MINHAS CLASSES --}}
            <div class="bg-white p-8 rounded-[2.5rem] shadow-sm border border-slate-200">
                <h3 class="text-xl font-black text-slate-400 mb-8 flex items-center gap-2">
                    <ion-icon name="school-outline" class="text-lg text-blue-500"></ion-icon>
                    Suas Turmas Atuais
                </h3>
                
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    @forelse($professor->classeAlunos as $classe)
                        <div class="flex items-center gap-4 p-4 bg-slate-50 rounded-2xl border border-slate-100">
                            <div class="w-12 h-12 rounded-xl bg-white flex items-center justify-center shadow-sm overflow-hidden">
                                @if($classe->foto)
                                    <img src="{{ asset('storage/' . $classe->foto) }}" class="w-full h-full object-cover">
                                @else
                                    <ion-icon name="image-outline" class="text-xl text-slate-200"></ion-icon>
                                @endif
                            </div>
                            <div>
                                <p class="text-xs font-black text-slate-800">{{ $classe->nome }}</p>
                                <p class="text-[10px] font-bold text-blue-500 uppercase">{{ $classe->idade_min }} - {{ $classe->idade_max }} anos</p>
                            </div>
                        </div>
                    @empty
                        <p class="text-xs text-slate-400 font-medium">Nenhuma turma vinculada.</p>
                    @endforelse
                </div>
            </div>

            {{-- TAREFAS PENDENTES --}}
            <div class="bg-white p-8 rounded-[2.5rem] shadow-sm border border-slate-200">
                 <h3 class="text-xl font-black text-slate-400 mb-8 flex items-center gap-2">
                    <ion-icon name="checkbox-outline" class="text-lg text-amber-500"></ion-icon>
                    Tarefas de Eventos
                </h3>

                @if($tarefas->isEmpty())
                    <div class="bg-emerald-50 border border-emerald-100 p-8 rounded-[2rem] text-center">
                        <p class="text-xs font-black text-emerald-700 uppercase tracking-widest">🎉 Tudo pronto! Sem pendências.</p>
                    </div>
                @else
                    <div class="space-y-4">
                        @foreach($tarefas as $tarefa)
                            <div class="flex items-center justify-between p-5 bg-slate-50 rounded-[1.8rem] border border-slate-100 group">
                                <div class="flex items-start gap-4">
                                    <div class="mt-1 w-2 h-2 rounded-full bg-amber-400 shadow-lg shadow-amber-200 animate-pulse"></div>
                                    <div>
                                        <h4 class="text-xs font-black text-slate-800 uppercase tracking-tight">{{ $tarefa->tarefa }}</h4>
                                        <p class="text-[10px] font-bold text-slate-400 uppercase">{{ $tarefa->equipe->evento->nome ?? 'Evento' }}</p>
                                    </div>
                                </div>
                                <a href="{{ route('perfil.professor.igreja.evento.show', ['professor' => $professor, 'igreja' => $professor->igreja, 'evento' => $tarefa->equipe->evento]) }}" 
                                   class="w-10 h-10 bg-white text-slate-400 rounded-xl flex items-center justify-center hover:bg-slate-900 hover:text-white transition-all">
                                    <ion-icon name="arrow-forward"></ion-icon>
                                </a>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

        </div> {{-- FIM COLUNA DIREITA --}}
    </div> {{-- FIM GRID PRINCIPAL --}}
</div>

@endsection