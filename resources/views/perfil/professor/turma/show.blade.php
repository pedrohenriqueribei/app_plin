@extends('perfil.layouts.base')

@section('titulo', 'Minha Turma')

@section('conteudo')
<main class="max-w-5xl mx-auto px-4 pb-12 mt-24">
    @component('msg_feedback_session') @endcomponent

    <div class="bg-white rounded-3xl shadow-sm border border-slate-200 p-6 mb-8">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div>
                <div class="flex items-center gap-2 mb-2">
                    <span class="px-3 py-1 bg-blue-100 text-blue-700 text-[10px] font-black uppercase tracking-widest rounded-full">
                        {{ $escala->dt_escala_formatado }}
                    </span>
                    <span class="px-3 py-1 bg-amber-100 text-amber-700 text-[10px] font-black uppercase tracking-widest rounded-full">
                        {{ $escala->classe->nome }}
                    </span>
                </div>
                <h1 class="text-3xl font-black text-slate-800 tracking-tight">{{ $escala->culto->nome }}</h1>
                <p class="text-slate-500 font-medium">Prof. {{ $escala->professor->nome }}</p>
                <span class="p-2 m-2 font-extrabold text-{{ $escala->status->color() }}-600 bg-{{ $escala->status->color() }}-100 px-2 py-1 rounded">
                    {{ $escala->status->label() }}
                </span>
                <p class="text-slate-400 font-thin">Apoio de sala: {{ $escala->apoio->nome ?? 'Sem apoio de sala' }}</p>
                @if(!$escala->apoio)
                    <form action="{{ route('perfil.professor.escala.definir.apoio', ['professor' => $professor, 'escala' => $escala]) }}" method="POST" class="space-y-6">
                        @csrf
                        @method('PATCH')    
                        
                        <!-- Botão de submit -->
                        <div>
                            <button type="submit"
                                    title="Quero ser apoio desta turma"
                                    class="rounded-md bg-orange-600 py-1 px-2.5 border border-transparent text-center text-sm text-white transition-all shadow-sm hover:shadow focus:bg-orange-500 focus:shadow-none active:bg-orange-500 hover:bg-orange-500 active:shadow-none disabled:pointer-events-none disabled:opacity-50 disabled:shadow-none">
                                Ser Apoio
                            </button>
                        </div>
                    </form>
                @endif
            </div>
            
            <a href="{{ route('perfil.professor.escala.index', ['professor' => $professor ]) }}" 
               class="flex items-center gap-2 text-slate-400 hover:text-blue-600 transition-colors font-bold text-sm">
                <ion-icon name="arrow-back-outline"></ion-icon> Voltar para Escalas
            </a>
        </div>
    </div>

    @if($escala->isFuture() && $professor == $escala->professor)
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-10 p-2 bg-slate-50/50 rounded-[2rem] border border-slate-100">
    
        {{-- Formulário para Confirmar --}}
        <form action="{{ route('perfil.professor.escala.confirmar', [$professor, $escala]) }}" method="POST" class="w-full">
            @csrf
            @method('PATCH')
            <button type="submit" class="w-full group relative overflow-hidden bg-white p-4 rounded-[1.5rem] border border-transparent hover:border-emerald-200 transition-all text-left">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 bg-emerald-100 text-emerald-600 rounded-xl flex items-center justify-center group-hover:scale-110 transition-transform">
                        <x-heroicon-o-face-smile/>
                    </div>
                    <div>
                        <p class="text-[10px] font-black text-emerald-500 uppercase tracking-tighter">Eu vou!</p>
                        <h4 class="font-bold text-slate-700">Confirmar Presença</h4>
                    </div>
                </div>
            </button>
        </form>

        {{-- Formulário para Recusar --}}
        <form action="{{ route('perfil.professor.escala.naoconfirmar', [$professor, $escala]) }}" method="POST" class="w-full">
            @csrf
            @method('PATCH')
            <button type="submit" class="w-full group relative overflow-hidden bg-white p-4 rounded-[1.5rem] border border-transparent hover:border-orange-200 transition-all text-left">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 bg-orange-50 text-orange-500 rounded-xl flex items-center justify-center group-hover:scale-110 transition-transform">
                        <x-heroicon-o-face-frown/>
                    </div>
                    <div>
                        <p class="text-[10px] font-black text-orange-400 uppercase tracking-tighter">Não posso</p>
                        <h4 class="font-bold text-slate-700">Recusar Escala</h4>
                    </div>
                </div>
            </button>
        </form>
    </div>
    @endif

    <div class="grid grid-cols-2 md:grid-cols-5 gap-3 mb-10">
        @php
            $stats = [
                ['label' => 'Check-ins', 'val' => $checkinCriancas->count(), 'color' => 'blue', 'icon' => 'users'],
                ['label' => 'Presentes', 'val' => $totalPresentes, 'color' => 'emerald', 'icon' => 'check'],
                ['label' => 'Faltas', 'val' => $totalFaltas, 'color' => 'red', 'icon' => 'x-mark'],
                ['label' => 'Alérgicos', 'val' => $totalComAlergia, 'color' => 'orange', 'icon' => 'exclamation-circle'],
                ['label' => 'Restrição Alimentar', 'val' => $totalComRestricaoAlimentar, 'color' => 'indigo', 'icon' => 'chart-pie'],
            ];
        @endphp

        @foreach($stats as $item)
            <div class="bg-white p-4 rounded-2xl border border-slate-100 shadow-sm flex flex-col items-center text-center">
                <div class="w-8 h-8 rounded-lg bg-{{ $item['color'] }}-50 text-{{ $item['color'] }}-600 flex items-center justify-center mb-2">
                    @svg('heroicon-o-' . $item['icon'], 'w-6 h-6')
                </div>
                <span class="text-2xl font-black text-slate-800">{{ $item['val'] }}</span>
                <span class="text-[10px] uppercase font-bold text-slate-400 tracking-tight">{{ $item['label'] }}</span>
            </div>
        @endforeach
    </div>

    <!-- Funcionalidade do professor fazer check-in da criança -->
    @if ($escala->culto->estaEmAndamento())
    <div class="bg-blue-600 rounded-3xl shadow-lg shadow-blue-200 p-6 mb-10 overflow-hidden relative">
        <div class="absolute top-0 right-0 -mt-4 -mr-4 w-24 h-24 bg-blue-500 rounded-full opacity-50"></div>
        
        <div class="relative flex flex-col md:flex-row items-center justify-between gap-6">
            <div class="text-white">
                <h3 class="text-lg font-black uppercase tracking-tight">Check-in Manual</h3>
                <p class="text-blue-100 text-xs font-medium">A criança está em sala mas não consta na lista? Adicione-a agora.</p>
            </div>

            <form action="{{ route('perfil.professor.escala.turma.checkin.manual', ['professor' => $professor, 'escala' => $escala]) }}" 
                method="POST" 
                class="flex-1 w-full max-w-md flex gap-2">
                @csrf

                <div class="flex-1 relative">
                    <input 
                        list="criancas-list"
                        id="crianca_input"
                        placeholder="Digite o nome da criança..."
                        class="w-full h-12 pl-4 pr-10 rounded-2xl border-none bg-white/10 text-white placeholder-blue-200 focus:bg-blue-500 focus:text-slate-800 focus:ring-4 focus:ring-blue-400/30 transition-all font-bold text-sm">

                    <datalist id="criancas-list">
                        @foreach($criancasDisponiveis as $crianca)
                            <option 
                                value="{{ $crianca->nome }} ({{ $crianca->idade }} anos)" 
                                data-id="{{ $crianca->id }}">
                            </option>
                        @endforeach
                    </datalist>

                    <input type="hidden" name="crianca_id" id="crianca_id">
                </div>

                <button type="submit" 
                    class="h-12 px-6 bg-white text-blue-600 font-black rounded-2xl hover:bg-blue-50 transition-all shadow-lg active:scale-95 flex items-center gap-2 text-[10px] uppercase tracking-widest">
                    <ion-icon name="add-circle" class="text-lg"></ion-icon> Incluir
                </button>
            </form>
        </div>
    </div>
    @endif
    
    <!-- Lista de criança com check-ins realizados -->
    <div class="space-y-4">
        <h2 class="text-lg font-bold text-slate-700 flex items-center gap-2 px-2">
            <ion-icon name="list-outline"></ion-icon>
            Lista de Chamada
        </h2>

        @if($checkinCriancas->isEmpty())
            <div class="bg-white rounded-3xl p-12 text-center border-2 border-dashed border-slate-200">
                <ion-icon name="qr-code-outline" class="text-5xl text-slate-200 mb-4"></ion-icon>
                <p class="text-slate-500 font-medium">Nenhum check-in realizado para este culto.</p>
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @foreach($checkinCriancas as $checkin)
                    <div class="bg-white rounded-2xl shadow-sm border {{ $checkin->observacao_responsavel ? 'border-amber-200 ring-1 ring-amber-100' : 'border-slate-200' }} overflow-hidden">
                        <div class="p-4 flex gap-4">
                            <div class="relative">
                                <div class="w-20 h-20 rounded-xl overflow-hidden bg-slate-100 border border-slate-200">
                                    @if($checkin->crianca->foto)
                                        <img src="{{ asset('storage/' . $checkin->crianca->foto) }}" class="w-full h-full object-cover">
                                    @else
                                        <div class="w-full h-full flex items-center justify-center text-slate-300">
                                            <ion-icon name="person" class="text-3xl"></ion-icon>
                                        </div>
                                    @endif
                                </div>
                                <span class="absolute -bottom-2 -right-2 px-2 py-0.5 rounded-md bg-white border shadow-sm text-[10px] font-bold text-slate-600">
                                    {{ $checkin->crianca->idade }} anos
                                </span>
                            </div>

                            <div class="flex-1 min-w-0">
                                <a href="{{ route('perfil.professor.escala.turma.checkin.crianca', ['professor' => $professor, 'escala' => $escala, 'check_in' => $checkin]) }}" 
                                   class="text-base font-bold text-slate-800 hover:text-blue-600 truncate block">
                                    {{ $checkin->crianca->nome }}
                                </a>

                                @if($checkin->crianca->sexo == 'F' || $checkin->crianca->sexo_enum == 'Feminino')
                                    <span class="px-2 py-0.5 bg-rose-100 text-rose-600 text-[9px] font-black uppercase rounded-full tracking-tighter shadow-sm border border-rose-200">
                                        Menina
                                    </span>
                                @else
                                    <span class="px-2 py-0.5 bg-blue-100 text-blue-600 text-[9px] font-black uppercase rounded-full tracking-tighter shadow-sm border border-blue-200">
                                        Menino
                                    </span>
                                @endif
                                
                                <p class="text-xs text-slate-500 mb-2">
                                    Resp: <span class="font-semibold">{{ $checkin->mae->nome ?? $checkin->pai->nome ?? '-' }}</span>
                                </p>
                                
                                <div class="flex flex-wrap gap-2">
                                    @if($checkin->presenca_formatada == 'Presente')
                                        <span class="px-2 py-0.5 bg-emerald-100 text-emerald-700 text-[10px] font-bold rounded-md">Presente</span>
                                    @elseif($checkin->presenca_formatada == 'Falta')
                                        <span class="px-2 py-0.5 bg-red-100 text-red-700 text-[10px] font-bold rounded-md">Faltou</span>
                                    @else
                                        <span class="px-2 py-0.5 bg-slate-100 text-slate-500 text-[10px] font-bold rounded-md tracking-wider uppercase">Aguardando</span>
                                    @endif
                                </div>
                            </div>
                        </div>

                        @if($checkin->observacao_responsavel)
                            <div class="px-4 py-2 bg-amber-50 border-t border-amber-100 text-[11px] text-amber-800 font-medium">
                                <ion-icon name="warning-outline" class="inline mr-1"></ion-icon>
                                <strong>Obs:</strong> {{ $checkin->observacao_responsavel }}
                            </div>
                        @endif

                        @if($escala->estaNoHorarioDoCulto())
                            <div class="grid grid-cols-3 border-t border-slate-100 bg-slate-50/50">
                                <form action="{{ route('perfil.professor.escala.turma.chamada.presenca', ['professor' => $professor, 'escala' => $escala, 'check_in' => $checkin]) }}" method="POST" class="contents">
                                    @csrf @method('PATCH')
                                    <button type="submit" class="py-3 text-[10px] font-bold text-emerald-600 hover:bg-emerald-50 border-r border-slate-100 uppercase tracking-tighter transition-colors">
                                        <ion-icon name="checkmark" class="block mx-auto text-lg"></ion-icon> Presença
                                    </button>
                                </form>

                                <form action="{{ route('perfil.professor.escala.turma.chamada.falta', ['professor' => $professor, 'escala' => $escala, 'check_in' => $checkin]) }}" method="POST" class="contents">
                                    @csrf @method('PATCH')
                                    <button type="submit" class="py-3 text-[10px] font-bold text-red-500 hover:bg-red-50 border-r border-slate-100 uppercase tracking-tighter transition-colors">
                                        <ion-icon name="close" class="block mx-auto text-lg"></ion-icon> Falta
                                    </button>
                                </form>

                                @if($checkin->temChamadaEmAberto())
                                    <a href="{{ route('perfil.professor.escala.turma.checkin.crianca', ['professor' => $professor, 'escala' => $escala, 'check_in' => $checkin]) }}" 
                                       class="py-3 text-[10px] font-bold text-amber-600 bg-amber-50 hover:bg-amber-100 uppercase tracking-tighter text-center transition-colors">
                                        <ion-icon name="notifications" class="block mx-auto text-lg animate-bounce"></ion-icon> Ver Chamado
                                    </a>
                                @else
                                    <a href="{{ route('perfil.professor.escala.turma.chamar.responsavel.create', ['professor' => $professor, 'escala' => $escala, 'check_in' => $checkin]) }}" 
                                       class="py-3 text-[10px] font-bold text-blue-600 hover:bg-blue-50 uppercase tracking-tighter text-center transition-colors">
                                        <ion-icon name="megaphone" class="block mx-auto text-lg"></ion-icon> Chamar Pai
                                    </a>
                                @endif
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    <p class="text-xs text-gray-600">Escala criada por: {{ $escala->criador->nome ?? 'sem registro' }}</p>
    <p class="text-xs text-gray-600">Escala atualizada por: {{ $escala->atualizador->nome ?? 'sem registro' }}</p>

    <div class="mt-12 flex flex-col items-center gap-4">
        <a href="{{ route('perfil.professor.escala.index', ['professor' => $professor ]) }}" 
           class="px-12 py-3 bg-slate-800 text-white font-bold rounded-2xl hover:bg-black transition-all shadow-xl text-xs uppercase tracking-widest">
            Voltar para Escalas
        </a>
    </div>
</main>
@endsection

{{-- Script para capturar o id da criança --}}

@section('scripts')
<script>
document.getElementById('crianca_input').addEventListener('input', function () {
    let input = this.value;
    let options = document.querySelectorAll('#criancas-list option');

    options.forEach(option => {
        if(option.value === input){
            document.getElementById('crianca_id').value = option.dataset.id;
        }
    });
});
</script>
@endsection