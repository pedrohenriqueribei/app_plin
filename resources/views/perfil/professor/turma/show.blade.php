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
            </div>
            
            <a href="{{ route('perfil.professor.escala.index', ['professor' => $professor ]) }}" 
               class="flex items-center gap-2 text-slate-400 hover:text-blue-600 transition-colors font-bold text-sm">
                <ion-icon name="arrow-back-outline"></ion-icon> Voltar para Escalas
            </a>
        </div>
    </div>

    <div class="grid grid-cols-2 md:grid-cols-5 gap-3 mb-10">
        @php
            $stats = [
                ['label' => 'Check-ins', 'val' => $checkinCriancas->count(), 'color' => 'blue', 'icon' => 'people'],
                ['label' => 'Presentes', 'val' => $totalPresentes, 'color' => 'emerald', 'icon' => 'checkmark-circle'],
                ['label' => 'Faltas', 'val' => $totalFaltas, 'color' => 'red', 'icon' => 'close-circle'],
                ['label' => 'Alérgicos', 'val' => $totalComAlergia, 'color' => 'orange', 'icon' => 'shield-alert'],
                ['label' => 'Restrição', 'val' => $totalComRestricaoAlimentar, 'color' => 'indigo', 'icon' => 'fast-food'],
            ];
        @endphp

        @foreach($stats as $item)
            <div class="bg-white p-4 rounded-2xl border border-slate-100 shadow-sm flex flex-col items-center text-center">
                <div class="w-8 h-8 rounded-lg bg-{{ $item['color'] }}-50 text-{{ $item['color'] }}-600 flex items-center justify-center mb-2">
                    <ion-icon name="{{ $item['icon'] }}" class="text-xl"></ion-icon>
                </div>
                <span class="text-2xl font-black text-slate-800">{{ $item['val'] }}</span>
                <span class="text-[10px] uppercase font-bold text-slate-400 tracking-tight">{{ $item['label'] }}</span>
            </div>
        @endforeach
    </div>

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

    <div class="mt-12 flex flex-col items-center gap-4">
        <a href="{{ route('perfil.professor.escala.index', ['professor' => $professor ]) }}" 
           class="px-12 py-3 bg-slate-800 text-white font-bold rounded-2xl hover:bg-black transition-all shadow-xl text-xs uppercase tracking-widest">
            Voltar para Escalas
        </a>
    </div>
</main>
@endsection