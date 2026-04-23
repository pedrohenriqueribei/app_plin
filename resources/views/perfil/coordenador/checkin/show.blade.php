@extends('perfil.layouts.base')

@section('titulo', 'Detalhes do Check-in')

@section('conteudo')

<main class="max-w-4xl mx-auto px-4 pb-12 mt-24">
    @component('msg_feedback_session') @endcomponent

    <div class="bg-white rounded-[2.5rem] shadow-sm border border-slate-200 overflow-hidden">
        
        <div class="p-8 border-b border-slate-100 bg-slate-50/50 flex flex-col md:flex-row justify-between items-center gap-4">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-2xl bg-blue-600 text-white flex items-center justify-center text-2xl shadow-lg shadow-indigo-100">
                    <x-heroicon-s-qr-code></x-heroicon-s-qr-code>
                </div>
                <div>
                    <h1 class="text-2xl font-black text-slate-800 tracking-tight">Check-in Realizado</h1>
                    <p class="text-xxs font-black uppercase tracking-widest text-slate-400">
                        ID do Registro: #{{ $check_in->id }} • {{ $check_in->created_at 
                            ? $check_in->created_at->format('d/m/Y H:i') 
                            : 'Data não disponível' }}
                    </p>
                </div>
            </div>
            
            <span class="px-6 py-2 bg-emerald-100 text-emerald-700 rounded-full text-xxs font-black uppercase tracking-[0.2em]">
                Confirmado
            </span>
        </div>

        <div class="p-8">
            <div class="grid grid-cols-1 md:grid-cols-12 gap-10">
                
                <div class="md:col-span-4 flex flex-col items-center text-center">
                    <div class="relative group">
                        <div class="w-48 h-48 rounded-[2.5rem] overflow-hidden shadow-2xl border-4 border-white ring-1 ring-slate-100 bg-slate-50">
                            @if($check_in->crianca->foto)
                                <img src="{{ asset('storage/' . $check_in->crianca->foto) }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                            @else
                                <div class="w-full h-full flex items-center justify-center text-slate-300">
                                    <ion-icon name="happy" class="text-7xl"></ion-icon>
                                </div>
                            @endif
                        </div>
                    </div>
                    
                    <h2 class="mt-6 text-2xl font-black text-slate-800 leading-tight">{{ $check_in->crianca->nome }}</h2>
                    <p class="text-sm font-bold text-indigo-500 mt-1">{{ $check_in->classe->nome ?? 'Sem Turma Definida' }}</p>
                    
                    <div class="mt-4 flex gap-2">
                        <span class="px-3 py-1 bg-slate-100 rounded-lg text-xxs font-black text-slate-500 uppercase">{{ $check_in->crianca->idade }} anos</span>
                        <span class="px-3 py-1 bg-slate-100 rounded-lg text-xxs font-black text-slate-500 uppercase">{{ $check_in->crianca->sexo_enum }}</span>
                    </div>
                </div>                

                <div class="md:col-span-8 space-y-8">
                    
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 bg-rose-50/30 p-6 rounded-[2rem] border border-rose-100/50">
                        <div class="sm:col-span-2">
                            <h3 class="text-xxs font-black uppercase text-rose-400 tracking-widest flex items-center gap-2">
                                <ion-icon name="medical"></ion-icon> Protocolo de Saúde
                            </h3>
                        </div>
                        
                        <div>
                            <p class="text-xxs font-black uppercase text-slate-400 tracking-tighter">Alergias</p>
                            <p class="text-sm font-bold {{ $check_in->crianca->alergia ? 'text-rose-600' : 'text-slate-600' }}">
                                {{ $check_in->crianca->alergia ?: 'Nenhuma' }}
                            </p>
                        </div>

                        <div>
                            <p class="text-xxs font-black uppercase text-slate-400 tracking-tighter">Restrição Alimentar</p>
                            <p class="text-sm font-bold {{ $check_in->crianca->restricao_alimentar ? 'text-rose-600' : 'text-slate-600' }}">
                                {{ $check_in->crianca->restricao_alimentar ?: 'Nenhuma' }}
                            </p>
                        </div>

                        <div>
                            <p class="text-xxs font-black uppercase text-slate-400 tracking-tighter">Medicamentos</p>
                            <p class="text-sm font-bold text-slate-600">{{ $check_in->crianca->medicamentos ?: 'Nenhum' }}</p>
                        </div>

                        <div>
                            <p class="text-xxs font-black uppercase text-slate-400 tracking-tighter">PNE</p>
                            <p class="text-sm font-bold text-slate-600">{{ $check_in->crianca->pne ? 'Sim' : 'Não' }}</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 px-4">
                        @if($check_in->culto)
                        <div>
                            <p class="text-xxs font-black uppercase text-slate-400 tracking-tighter">Culto / Celebração</p>
                            <p class="text-sm font-bold text-slate-700">{{ $check_in->culto->nome }}</p>
                        </div>
                        @endif

                        @if($check_in->evento)
                        <div>
                            <p class="text-xxs font-black uppercase text-slate-400 tracking-tighter">Evento Especial</p>
                            <p class="text-sm font-bold text-slate-700">{{ $check_in->evento->nome }}</p>
                        </div>
                        @endif

                        <div>
                            <p class="text-xxs font-black uppercase text-slate-400 tracking-tighter">Responsável pelo Check-in</p>
                            <p class="text-sm font-bold text-slate-700">
                                {{ $check_in->mae->nome ?? $check_in->pai->nome ?? '-' }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Seção de Badges de Autorização --}}
            <section class="md:col-span-8 mt-3">
                <div class="bg-slate-50 rounded-[2rem] border border-slate-100 p-6">
                    
                    <h3 class="text-xxs font-black uppercase text-slate-400 tracking-widest mb-4 flex items-center gap-2">
                        <ion-icon name="shield-checkmark" class="text-emerald-500"></ion-icon>
                        Autorizações e Termos
                    </h3>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        
                        {{-- Uso de imagem --}}
                        <div class="flex items-center gap-4 rounded-2xl px-4 py-4 border
                            {{ $check_in->crianca->autoriza_imagem 
                                ? 'bg-emerald-50 border-emerald-100' 
                                : 'bg-amber-50 border-amber-100' }}">
                            
                            <div class="w-12 h-12 rounded-xl flex items-center justify-center
                                {{ $check_in->crianca->autoriza_imagem 
                                    ? 'bg-emerald-100 text-emerald-600' 
                                    : 'bg-amber-100 text-amber-600' }}">
                                <x-heroicon-o-photo class="w-6 h-6" />
                            </div>

                            <div>
                                <p class="text-sm font-black text-slate-700">Uso de Imagem</p>
                                <p class="text-xs font-bold
                                    {{ $check_in->crianca->autoriza_imagem 
                                        ? 'text-emerald-600' 
                                        : 'text-amber-600' }}">
                                    {{ $check_in->crianca->autoriza_imagem ? 'Permitido' : 'Restrito' }}
                                </p>
                            </div>
                        </div>

                        {{-- Termo de responsabilidade --}}
                        <div class="flex items-center gap-4 rounded-2xl px-4 py-4 border
                            {{ $check_in->crianca->termo_responsabilidade 
                                ? 'bg-blue-50 border-blue-100' 
                                : 'bg-amber-50 border-amber-100' }}">
                            
                            <div class="w-12 h-12 rounded-xl flex items-center justify-center
                                {{ $check_in->crianca->termo_responsabilidade 
                                    ? 'bg-blue-100 text-blue-600' 
                                    : 'bg-amber-100 text-amber-600' }}">
                                @if($check_in->crianca->termo_responsabilidade)
                                    <x-heroicon-o-document-text class="w-6 h-6" />
                                @else
                                    <x-heroicon-o-exclamation-triangle class="w-6 h-6" />
                                @endif
                            </div>

                            <div>
                                <p class="text-sm font-black text-slate-700">Termo de Responsabilidade</p>
                                <p class="text-xs font-bold
                                    {{ $check_in->crianca->termo_responsabilidade 
                                        ? 'text-blue-600' 
                                        : 'text-amber-600' }}">
                                    {{ $check_in->crianca->termo_responsabilidade ? 'Aceito' : 'Pendente' }}
                                </p>
                            </div>
                        </div>

                    </div>
                </div>
            </section>

            <div class="mt-12 grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="p-6 bg-slate-50 rounded-3xl border border-slate-100">
                    <h3 class="text-xxs font-black uppercase text-slate-400 tracking-widest mb-3 flex items-center gap-2">
                        <ion-icon name="chatbubbles" class="text-blue-500"></ion-icon> Obs. do Responsável
                    </h3>
                    <p class="text-sm text-slate-600 italic leading-relaxed">
                        "{{ $check_in->observacao_responsavel ?: 'Sem observações registradas.' }}"
                    </p>
                </div>

                <div class="p-6 bg-amber-50/50 rounded-3xl border border-amber-100">
                    <h3 class="text-xxs font-black uppercase text-amber-500 tracking-widest mb-3 flex items-center gap-2">
                        <ion-icon name="journal"></ion-icon> Diário do Professor
                    </h3>
                    <p class="text-sm text-slate-600  leading-relaxed">
                        {{ $check_in->observacao_professor ?: 'O professor ainda não adicionou notas.' }}
                    </p>
                </div>

                <section class="md:col-span-8 mt-3">
                    <div class="bg-slate-50 rounded-[2rem] border border-slate-100 p-6">
                    <h3 class="text-xs font-black text-slate-400 uppercase tracking-widest mb-6">📢 Histórico de Chamadas (Telão)</h3>
                    
                    @if($check_in->acionamentos->isEmpty())
                        <div class="text-center py-6 text-slate-400 italic text-sm">
                            Nenhum acionamento registrado para este check-in.
                        </div>
                    @else
                        <div class="space-y-3">
                            @foreach($check_in->acionamentos as $acionamento)
                                <div class="flex flex-col md:flex-row items-center gap-4 p-4 rounded-2xl bg-slate-50 border border-slate-100">
                                    <div class="flex-1">
                                        <p class="text-xs font-bold text-slate-700">{{ $acionamento->motivo }}</p>
                                        <p class="text-[10px] text-slate-400 uppercase mt-1 font-medium">
                                            Solicitado em: {{ $acionamento->created_at->format('H:i') }} • 
                                            Avisado: <span class="{{ $acionamento->propagada ? 'text-emerald-500' : 'text-slate-400' }}">{{ $acionamento->propagada ? 'SIM' : 'NÃO' }}</span>
                                        </p>
                                    </div>
                                    
                                    @if($check_in->culto->estaEmAndamento() && !$acionamento->atendida)
                                        
                                                Confirmar Presença do Pai
                                            
                                    @elseif($acionamento->atendida)
                                        <span class="px-4 py-2 bg-emerald-100 text-emerald-600 rounded-xl text-[10px] font-black uppercase">
                                            Atendido
                                        </span>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    @endif
                    </div>
                </section>
            </div>

            <div class="mt-12 pt-8 border-t border-slate-100 flex flex-col md:flex-row items-center justify-between gap-4">
                <a href="{{ url()->previous() }}"  
                    class="flex items-center gap-2 text-slate-400 hover:text-slate-600 transition-all font-bold text-xxs uppercase tracking-widest">
                        <ion-icon name="arrow-back"></ion-icon> Voltar para a página anterior
                    </a>

                <div class="flex flex-col md:flex-row gap-3 w-full md:w-auto">
                    <form action="{{ route('perfil.coordenador.igreja.checkin.crianca.atualizar.turma', ['coordenador' => $coordenador, 'igreja' => $igreja, 'check_in' => $check_in]) }}" method="POST">
                        @csrf @method('PATCH')
                        <button type="submit" 
                                class="w-full md:w-auto px-8 py-3 bg-amber-400 text-white font-black rounded-2xl hover:bg-amber-500 transition-all shadow-lg shadow-amber-100 text-xxs uppercase tracking-widest flex items-center justify-center gap-2">
                            <ion-icon name="swap-horizontal" class="text-lg"></ion-icon> Atualizar Turma da Criança se estiver errado
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</main>

@endsection