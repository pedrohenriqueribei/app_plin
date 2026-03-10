@extends('perfil.layouts.base')

@section('titulo', 'Detalhes do Check-in')

@section('conteudo')

<main class="max-w-4xl mx-auto px-4 pb-12 mt-24">
    @component('msg_feedback_session') @endcomponent

    <div class="bg-white rounded-[2.5rem] shadow-sm border border-slate-200 overflow-hidden">
        
        <div class="p-8 border-b border-slate-100 bg-slate-50/50 flex flex-col md:flex-row justify-between items-center gap-4">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-2xl bg-indigo-600 text-white flex items-center justify-center text-2xl shadow-lg shadow-indigo-100">
                    <ion-icon name="qr-code-outline"></ion-icon>
                </div>
                <div>
                    <h1 class="text-2xl font-black text-slate-800 tracking-tight">Check-in Realizado</h1>
                    <p class="text-xxs font-black uppercase tracking-widest text-slate-400">ID do Registro: #{{ $checkin->id }} • {{ $checkin->created_at->format('d/m/Y H:i') }}</p>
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
                            @if($checkin->crianca->foto)
                                <img src="{{ asset('storage/' . $checkin->crianca->foto) }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                            @else
                                <div class="w-full h-full flex items-center justify-center text-slate-300">
                                    <ion-icon name="happy-outline" class="text-7xl"></ion-icon>
                                </div>
                            @endif
                        </div>
                    </div>
                    
                    <h2 class="mt-6 text-2xl font-black text-slate-800 leading-tight">{{ $checkin->crianca->nome }}</h2>
                    <p class="text-sm font-bold text-indigo-500 mt-1">{{ $checkin->classe->nome ?? 'Sem Turma Definida' }}</p>
                    
                    <div class="mt-4 flex gap-2">
                        <span class="px-3 py-1 bg-slate-100 rounded-lg text-xxs font-black text-slate-500 uppercase">{{ $checkin->crianca->idade }} anos</span>
                        <span class="px-3 py-1 bg-slate-100 rounded-lg text-xxs font-black text-slate-500 uppercase">{{ $checkin->crianca->sexo_enum }}</span>
                    </div>
                </div>

                <div class="md:col-span-8 space-y-8">
                    
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 bg-rose-50/30 p-6 rounded-[2rem] border border-rose-100/50">
                        <div class="sm:col-span-2">
                            <h3 class="text-xxs font-black uppercase text-rose-400 tracking-widest flex items-center gap-2">
                                <ion-icon name="medical-outline"></ion-icon> Protocolo de Saúde
                            </h3>
                        </div>
                        
                        <div>
                            <p class="text-xxs font-black uppercase text-slate-400 tracking-tighter">Alergias</p>
                            <p class="text-sm font-bold {{ $checkin->crianca->alergia ? 'text-rose-600' : 'text-slate-600' }}">
                                {{ $checkin->crianca->alergia ?: 'Nenhuma' }}
                            </p>
                        </div>

                        <div>
                            <p class="text-xxs font-black uppercase text-slate-400 tracking-tighter">Restrição Alimentar</p>
                            <p class="text-sm font-bold {{ $checkin->crianca->restricao_alimentar ? 'text-rose-600' : 'text-slate-600' }}">
                                {{ $checkin->crianca->restricao_alimentar ?: 'Nenhuma' }}
                            </p>
                        </div>

                        <div>
                            <p class="text-xxs font-black uppercase text-slate-400 tracking-tighter">Medicamentos</p>
                            <p class="text-sm font-bold text-slate-600">{{ $checkin->crianca->medicamentos ?: 'Nenhum' }}</p>
                        </div>

                        <div>
                            <p class="text-xxs font-black uppercase text-slate-400 tracking-tighter">PNE</p>
                            <p class="text-sm font-bold text-slate-600">{{ $checkin->crianca->pne ? 'Sim' : 'Não' }}</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 px-4">
                        @if($checkin->culto)
                        <div>
                            <p class="text-xxs font-black uppercase text-slate-400 tracking-tighter">Culto / Celebração</p>
                            <p class="text-sm font-bold text-slate-700">{{ $checkin->culto->nome }}</p>
                        </div>
                        @endif

                        @if($checkin->evento)
                        <div>
                            <p class="text-xxs font-black uppercase text-slate-400 tracking-tighter">Evento Especial</p>
                            <p class="text-sm font-bold text-slate-700">{{ $checkin->evento->nome }}</p>
                        </div>
                        @endif

                        <div>
                            <p class="text-xxs font-black uppercase text-slate-400 tracking-tighter">Responsável pelo Check-in</p>
                            <p class="text-sm font-bold text-slate-700">
                                {{ $checkin->mae->nome ?? $checkin->pai->nome ?? '-' }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-12 grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="p-6 bg-slate-50 rounded-3xl border border-slate-100">
                    <h3 class="text-xxs font-black uppercase text-slate-400 tracking-widest mb-3 flex items-center gap-2">
                        <ion-icon name="chatbubble-ellipses-outline" class="text-indigo-500"></ion-icon> Obs. do Responsável
                    </h3>
                    <p class="text-sm text-slate-600 italic leading-relaxed">
                        "{{ $checkin->observacao_responsavel ?: 'Sem observações registradas.' }}"
                    </p>
                </div>

                <div class="p-6 bg-amber-50/50 rounded-3xl border border-amber-100">
                    <h3 class="text-xxs font-black uppercase text-amber-500 tracking-widest mb-3 flex items-center gap-2">
                        <ion-icon name="journal-outline"></ion-icon> Diário do Professor
                    </h3>
                    <p class="text-sm text-slate-600  leading-relaxed">
                        {{ $checkin->observacao_professor ?: 'O professor ainda não adicionou notas.' }}
                    </p>
                </div>
            </div>

            <div class="mt-12 pt-8 border-t border-slate-100 flex flex-col md:flex-row items-center justify-between gap-4">
                <a href="{{ route('perfil.coordenador.igreja.show', ['coordenador' => $coordenador, 'igreja' => $coordenador->igreja]) }}" 
                   class="flex items-center gap-2 text-slate-400 hover:text-slate-600 transition-all font-bold text-xxs uppercase tracking-widest">
                    <ion-icon name="arrow-back-outline"></ion-icon> Voltar para a Igreja
                </a>

                <div class="flex flex-col md:flex-row gap-3 w-full md:w-auto">
                    <form action="{{ route('perfil.coordenador.checkin.crianca.atualizar.turma', ['coordenador' => $coordenador, 'checkin' => $checkin]) }}" method="POST">
                        @csrf @method('PATCH')
                        <button type="submit" 
                                class="w-full md:w-auto px-8 py-3 bg-amber-400 text-white font-black rounded-2xl hover:bg-amber-500 transition-all shadow-lg shadow-amber-100 text-xxs uppercase tracking-widest flex items-center justify-center gap-2">
                            <ion-icon name="swap-horizontal-outline" class="text-lg"></ion-icon> Atualizar Turma da Criança se estiver errado
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</main>

@endsection