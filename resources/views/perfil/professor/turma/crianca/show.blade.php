@extends('perfil.layouts.base')

@section('titulo', 'Check-in da Criança')

@section('conteudo')

<div class="max-w-5xl mx-auto pb-12 space-y-8 mt-10">
    
    <div class="bg-slate-800 rounded-[2.5rem] p-8 text-white shadow-lg flex flex-col md:flex-row items-center gap-8 overflow-hidden relative">
        <div class="relative z-10">
            @if($check_in->crianca->foto)
                <img src="{{ asset('storage/' . $check_in->crianca->foto) }}" 
                     class="w-32 h-32 rounded-[2rem] object-cover border-4 border-slate-700 shadow-2xl">
            @else
                <div class="w-32 h-32 rounded-[2rem] bg-slate-700 flex items-center justify-center text-slate-500 text-5xl">
                    <ion-icon name="person"></ion-icon>
                </div>
            @endif
        </div>

        <div class="relative z-10 text-center md:text-left flex-1">
            <span class="px-3 py-1 bg-amber-400 text-slate-900 text-[10px] font-black rounded-full uppercase tracking-widest">
                Ficha de Check-in
            </span>
            <h1 class="text-3xl font-bold font-[Poppins] mt-2">{{ $check_in->crianca->nome }}</h1>
            <p class="text-slate-400 text-sm italic">Check-in realizado em {{ $check_in->created_at_formatado }}</p>
        </div>

        <div class="relative z-10 bg-slate-700/50 p-6 rounded-[2rem] backdrop-blur-sm border border-slate-600">
            <p class="text-[10px] text-slate-400 font-black uppercase tracking-widest mb-1">Status de Presença</p>
            <p class="text-xl font-bold {{ $check_in->presenca ? 'text-emerald-400' : 'text-amber-400' }}">
                <ion-icon name="radio-button-on-outline" class="align-middle mr-1"></ion-icon>
                {{ $check_in->presenca_formatada ?? 'Aguardando Chamada' }}
            </p>
        </div>
        
        <ion-icon name="qr-code-outline" class="absolute -right-10 -bottom-10 text-[15rem] text-white/5"></ion-icon>
    </div>

    @component('msg_feedback_session')
    @endcomponent

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        
        <div class="space-y-6">
            <div class="bg-white rounded-[2rem] p-6 shadow-sm border border-slate-100">
                <h3 class="text-xs font-black text-slate-400 uppercase tracking-widest mb-4 flex items-center gap-2">
                    <ion-icon name="information-circle" class="text-lg text-blue-500"></ion-icon>
                    Informações Base
                </h3>
                <div class="space-y-3 text-sm">
                    <div class="flex justify-between border-b border-slate-50 pb-2">
                        <span class="text-slate-500">Idade</span>
                        <span class="font-bold text-slate-700">{{ $check_in->crianca->idade }} anos</span>
                    </div>
                    <div class="flex justify-between border-b border-slate-50 pb-2">
                        <span class="text-slate-500">Sexo</span>
                        <span class="font-bold text-slate-700">{{ $check_in->crianca->sexo_enum }}</span>
                    </div>
                    <div class="flex justify-between border-b border-slate-50 pb-2">
                        <span class="text-slate-500">PNE</span>
                        <span class="font-black {{ $check_in->crianca->pne ? 'text-rose-500' : 'text-slate-700' }}">
                            {{ $check_in->crianca->pne ? 'Sim' : 'Não' }}
                        </span>
                    </div>
                    <div class="pt-2">
                        <span class="text-slate-500 block mb-1">Responsável:</span>
                        <span class="font-bold text-slate-700 block">{{ $check_in->mae->nome ?? $check_in->pai->nome }}</span>
                        <span class="text-blue-600 font-medium text-xs">{{ $check_in->mae->telefone ?? $check_in->pai->telefone }}</span>
                    </div>
                </div>
            </div>

            <div class="bg-rose-50 rounded-[2rem] p-6 border border-rose-100">
                <h3 class="text-xs font-black text-rose-600 uppercase tracking-widest mb-4 flex items-center gap-2">
                    <ion-icon name="medkit" class="text-lg"></ion-icon>
                    Saúde e Alergias
                </h3>
                <div class="space-y-4 text-xs text-rose-800">
                    <div>
                        <p class="font-black uppercase text-[9px] opacity-70">Alergias</p>
                        <p class="font-bold">{{ $check_in->crianca->alergia ?: 'Nenhuma' }}</p>
                    </div>
                    <div>
                        <p class="font-black uppercase text-[9px] opacity-70">Restrição Alimentar</p>
                        <p class="font-bold">{{ $check_in->crianca->restricao_alimentar ?: 'Nenhuma' }}</p>
                    </div>
                    <div>
                        <p class="font-black uppercase text-[9px] opacity-70">Medicamentos</p>
                        <p class="font-bold">{{ $check_in->crianca->medicamentos ?: 'Nenhum' }}</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="lg:col-span-2 space-y-6">
            
            <div class="bg-white rounded-[2rem] p-8 shadow-sm border border-slate-100">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div>
                        <h3 class="text-xs font-black text-slate-400 uppercase tracking-widest mb-3">📝 Nota do Responsável</h3>
                        <div class="bg-slate-50 p-4 rounded-2xl border border-slate-100 text-sm text-slate-600 italic">
                            {{ $check_in->observacao_responsavel ?: 'Nenhuma observação deixada pelos pais.' }}
                        </div>
                    </div>
                    <div>
                        <h3 class="text-xs font-black text-slate-400 uppercase tracking-widest mb-3">📚 Nota do Professor</h3>
                        <form action="{{ route('perfil.professor.escala.turma.checkin.observacao', ['professor' => $professor, 'escala' => $escala, 'check_in' => $check_in]) }}" method="post" class="space-y-3">
                            @csrf @method('PATCH')
                            <textarea name="observacao_professor" rows="2" class="w-full rounded-2xl border-slate-200 text-sm focus:ring-amber-500 focus:border-amber-500" placeholder="Escreva aqui as notas da aula...">{{ $check_in->observacao_professor }}</textarea>
                            
                            @if($escala->estaNoHorarioDoCulto())
                                <button type="submit" class="w-full py-2 bg-amber-400 text-white rounded-xl text-[10px] font-black uppercase tracking-widest hover:bg-amber-500 transition-all shadow-lg shadow-amber-100">
                                    Atualizar Observação
                                </button>
                            @endif
                        </form>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-[2rem] p-8 shadow-sm border border-slate-100">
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
                                
                                @if($escala->estaNoHorarioDoCulto() && !$acionamento->atendida)
                                    <form action="{{ route('perfil.professor.escala.turma.chamar.responsavel.confirmar', ['professor' => $professor, 'escala' => $escala, 'check_in' => $acionamento->checkin, 'chamada' => $acionamento]) }}" method="post">
                                        @csrf @method('PATCH')
                                        <button type="submit" class="px-4 py-2 bg-white text-blue-600 border border-blue-200 rounded-xl text-[10px] font-black uppercase tracking-tighter hover:bg-blue-600 hover:text-white transition-all">
                                            Confirmar Presença do Pai
                                        </button>
                                    </form>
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

            <div class="flex justify-center pt-4">
                <a href="{{ route('perfil.professor.escala.turma.show', ['professor' => $professor, 'escala' => $escala]) }}" 
                   class="px-10 py-4 bg-slate-200 text-slate-600 rounded-2xl font-black text-xs uppercase tracking-widest hover:bg-slate-300 transition-all flex items-center gap-2">
                    <ion-icon name="arrow-back-outline"></ion-icon> Voltar para Turma
                </a>
            </div>
        </div>
    </div>
</div>

@endsection