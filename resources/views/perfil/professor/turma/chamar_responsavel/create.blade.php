@extends('perfil.layouts.base')

@section('titulo', 'Chamar Responsável')

@section('conteudo')

<div class="max-w-4xl mx-auto pb-12 space-y-8 mt-10">
    
    <div class="bg-rose-600 rounded-[2.5rem] p-8 text-white shadow-lg flex justify-between items-center overflow-hidden relative">
        <div class="relative z-10">
            <span class="text-rose-200 text-[10px] font-black uppercase tracking-[0.2em]">Ação de Emergência</span>
            <h1 class="text-3xl font-bold font-[Poppins] mt-1">Acionar Responsável</h1>
            <p class="text-rose-100 text-sm mt-2">Esta solicitação será enviada imediatamente para o Painel da Mídia.</p>
        </div>
        <ion-icon name="alert-circle-outline" class="absolute -right-8 -bottom-8 text-[12rem] text-white/10"></ion-icon>
    </div>

    @component('msg_feedback_session')
    @endcomponent

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        
        <div class="lg:col-span-1 space-y-6">
            <div class="bg-white rounded-[2.5rem] p-6 shadow-sm border border-slate-100 text-center">
                <div class="relative inline-block">
                    @if($check_in->crianca->foto)
                        <img src="{{ asset('storage/' . $check_in->crianca->foto) }}" 
                             class="w-32 h-32 rounded-[2rem] object-cover border-4 border-slate-50 shadow-md mx-auto">
                    @else
                        <div class="w-32 h-32 rounded-[2rem] bg-slate-50 flex items-center justify-center text-slate-300 text-5xl border-2 border-slate-100 mx-auto">
                            <ion-icon name="person"></ion-icon>
                        </div>
                    @endif
                </div>
                
                <h2 class="text-xl font-black text-slate-800 mt-4">{{ $check_in->crianca->nome }}</h2>
                <p class="text-sm text-slate-500 font-medium">{{ $check_in->crianca->idade }} anos • {{ $check_in->crianca->sexo_enum }}</p>
                
                <div class="mt-6 pt-6 border-t border-slate-50 space-y-3 text-left">
                    <div class="flex items-center justify-between text-xs">
                        <span class="text-slate-400 font-bold uppercase">PNE</span>
                        <span class="font-black {{ $check_in->crianca->pne ? 'text-rose-500' : 'text-slate-600' }}">
                            {{ $check_in->crianca->pne ? 'SIM' : 'NÃO' }}
                        </span>
                    </div>
                    <div class="flex items-center justify-between text-xs">
                        <span class="text-slate-400 font-bold uppercase">Classe</span>
                        <span class="font-black text-slate-600">{{ $check_in->classe->nome ?? '-' }}</span>
                    </div>
                </div>
            </div>

            @if($check_in->crianca->alergia || $check_in->crianca->restricao_alimentar)
                <div class="bg-amber-50 rounded-[2rem] p-6 border border-amber-100">
                    <h3 class="flex items-center gap-2 text-amber-700 font-black text-xs uppercase tracking-widest mb-3">
                        <ion-icon name="warning" class="text-lg"></ion-icon> Alertas de Saúde
                    </h3>
                    <div class="space-y-2 text-xs text-amber-800">
                        @if($check_in->crianca->alergia) <p><strong>Alergia:</strong> {{ $check_in->crianca->alergia }}</p> @endif
                        @if($check_in->crianca->restricao_alimentar) <p><strong>Restrição:</strong> {{ $check_in->crianca->restricao_alimentar }}</p> @endif
                        @if($check_in->crianca->medicamentos) <p><strong>Medicamentos:</strong> {{ $check_in->crianca->medicamentos }}</p> @endif
                    </div>
                </div>
            @endif
        </div>

        <div class="lg:col-span-2 space-y-6">
            
            <div class="bg-white rounded-[2.5rem] p-8 shadow-sm border border-slate-100">
                <h2 class="text-sm font-black text-slate-400 uppercase tracking-[0.2em] mb-6">Informações de Contato</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 text-sm">
                    <div>
                        <p class="text-slate-400 text-[10px] font-black uppercase mb-1">Responsável</p>
                        <p class="text-slate-700 font-bold text-lg">{{ $check_in->mae->nome ?? $check_in->pai->nome }}</p>
                    </div>
                    <div>
                        <p class="text-slate-400 text-[10px] font-black uppercase mb-1">Telefone / WhatsApp</p>
                        <p class="text-slate-700 font-bold text-lg italic">{{ $check_in->mae->telefone ?? $check_in->pai->telefone }}</p>
                    </div>
                </div>

                <div class="mt-8 grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="bg-slate-50 p-4 rounded-2xl">
                        <p class="text-slate-400 text-[10px] font-black uppercase mb-2">Obs. do Responsável</p>
                        <p class="text-slate-600 text-xs italic">"{{ $check_in->observacao_responsavel ?: 'Sem observações registradas.' }}"</p>
                    </div>
                    <div class="bg-slate-50 p-4 rounded-2xl">
                        <p class="text-slate-400 text-[10px] font-black uppercase mb-2">Obs. do Professor</p>
                        <p class="text-slate-600 text-xs italic">"{{ $check_in->observacao_professor ?: 'Sem observações.' }}"</p>
                    </div>
                </div>
            </div>

            <div class="bg-slate-50 rounded-[2.5rem] p-8 border-2 border-slate-100">
                <h2 class="text-sm font-black text-slate-800 uppercase tracking-[0.2em] mb-4">Motivo da Solicitação</h2>
                
                <form action="{{ route('perfil.professor.escala.turma.chamar.responsavel.store', ['professor' => $professor, 'escala' => $escala, 'check_in' => $check_in]) }}" method="POST">
                    @csrf
                    <div class="space-y-4">
                        <textarea 
                            name="motivo" 
                            id="motivo" 
                            rows="3" 
                            required
                            placeholder="Ex: Choro excessivo, mal estar, troca de fralda..."
                            class="w-full rounded-3xl border-slate-200 border-2 focus:ring-rose-500 focus:border-rose-500 p-4 text-slate-700"
                        ></textarea>

                        <button type="submit" class="w-full py-5 bg-rose-600 text-white rounded-[2rem] font-black text-sm uppercase tracking-widest shadow-lg shadow-rose-200 hover:bg-rose-700 transition-all flex items-center justify-center gap-3 active:scale-95">
                            <ion-icon name="megaphone" class="text-xl"></ion-icon> Enviar para o Telão agora
                        </button>
                    </div>
                </form>
            </div>

            <div class="text-center">
                <a href="{{ url()->previous() }}" class="text-slate-400 text-[10px] font-black uppercase tracking-widest hover:text-slate-600 transition-colors">
                   <ion-icon name="arrow-back-outline" class="align-middle"></ion-icon> Cancelar e Voltar
                </a>
            </div>
        </div>
    </div>
</div>

@endsection