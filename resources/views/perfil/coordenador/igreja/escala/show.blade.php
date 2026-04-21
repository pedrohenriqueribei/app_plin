@extends('perfil.layouts.base')

@section('titulo', 'Escala de professores')

@section('conteudo')

<main class="max-w-5xl mx-auto mt-12 px-4 pb-20">

    @component('msg_feedback_session') @endcomponent

    <div class="bg-white rounded-3xl p-6 shadow-sm border border-gray-100 mb-8 flex flex-col md:flex-row justify-between items-center gap-6">
        <div class="flex items-center gap-4 w-full md:w-auto">
            
            @if($culto->banner)
                <div class="w-20 h-20 md:w-24 md:h-24 rounded-2xl overflow-hidden shadow-md flex-shrink-0 border-2 border-white ring-1 ring-gray-100">
                    <img src="{{ asset('storage/' . $culto->banner) }}" 
                        alt="Banner do Culto" 
                        class="w-full h-full object-cover">
                </div>
            @else
                <div class="bg-indigo-100 p-4 rounded-2xl text-indigo-600 flex-shrink-0">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                </div>
            @endif

            <div>
                <h1 class="text-2xl font-extrabold text-gray-900 leading-tight">Painel do Culto</h1>
                <p class="text-gray-500 font-medium">
                    {{ \Carbon\Carbon::parse($data)->translatedFormat('d \d\e F \d\e Y') }} • 
                    <span class="text-indigo-600 font-bold">{{ $culto->nome }}</span> • 
                    {{ $culto->hr_inicio }}
                </p>
            </div>
        </div>
        
        <a href="{{ route('perfil.coordenador.igreja.escala.create', ['coordenador' => $coordenador, 'igreja' => $igreja, 'culto' => $culto, 'dt_escala' => $data]) }}" 
        class="w-full md:w-auto flex items-center justify-center px-6 py-3 bg-indigo-600 text-white font-bold rounded-2xl hover:bg-indigo-700 transition shadow-lg shadow-indigo-100">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
            </svg>
            Escalar Professores
        </a>
    </div>

    <section class="mb-12">
        <div class="flex items-center gap-2 mb-6">
            <span class="w-2 h-6 bg-yellow-500 rounded-full"></span>
            <h2 class="text-xl font-bold text-gray-800">Escala de Professores</h2>
        </div>

        @if($escalas->count())
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach($escalas as $escala)
                    <div class="bg-white border border-gray-100 rounded-3xl p-5 shadow-sm hover:shadow-md transition-all">
                        <div class="flex items-center gap-4 mb-4">
                            <div class="w-14 h-14 rounded-2xl overflow-hidden shadow-inner bg-gray-50">
                                @if($escala->classe->foto)
                                    <img src="{{ asset('storage/' . $escala->classe->foto) }}" class="w-full h-full object-cover">
                                @else
                                    <div class="w-full h-full flex items-center justify-center text-gray-300"><svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20"><path d="M10.394 2.08a1 1 0 00-.788 0l-7 3a1 1 0 000 1.84L5.25 8.051a.999.999 0 01.356-.257l4-1.714a1 1 0 11.788 1.838L7.667 9.088l1.94.831a1 1 0 00.787 0l7-3a1 1 0 000-1.838l-7-3zM3.31 9.397L5 10.12v4.102a8.969 8.969 0 00-1.05-.174 1 1 0 01-.89-.89 11.115 11.115 0 01.25-3.762zM9.3 16.573A9.026 9.026 0 007 14.935v-3.957l1.818.78a3 3 0 002.364 0l5.508-2.361a11.026 11.026 0 01.25 3.762 1 1 0 01-.89.89 8.968 8.968 0 00-5.35 2.524 1 1 0 01-1.4 0zM6 18a1 1 0 001-1v-2.065a8.935 8.935 0 00-2 .712V17a1 1 0 001 1z"/></svg></div>
                                @endif
                            </div>
                            <div>
                                <h4 class="font-extrabold text-gray-800 leading-tight">{{ $escala->professor->nome }}</h4>
                                <p class="text-xs font-bold text-indigo-500 uppercase tracking-widest">{{ $escala->classe->nome }}</p>
                                <p class="text-xs font-bold text-gray-500 tracking-widest">Apoio: {{ $escala->apoio->primeiro_ultimo_nome ?? 'Sem apoio' }}</p>
                            </div>
                        </div>

                        <div class="mb-5">
                            <span class="px-3 py-1 rounded-full text-xs font-black uppercase
                                {{ $escala->status_label == 'Presente' ? 'bg-emerald-100 text-emerald-700' : 'bg-gray-100 text-gray-500' }}">
                                {{ $escala->status_label }}
                            </span>
                        </div>

                        <div class="flex items-center gap-2 border-t border-gray-50 pt-4">
                            <form action="{{ route('perfil.coordenador.igreja.escala.lancar.presenca', ['escala' => $escala ,'coordenador' => $coordenador, 'igreja' => $igreja, 'professor' => $escala->professor]) }}" method="post" class="flex-1">
                                @csrf @method('PATCH')
                                <button class="group w-full p-2 bg-emerald-50 text-emerald-600 text-xs font-bold rounded-xl hover:bg-emerald-600 hover:text-white transition-colors" title="Lançar presença para o professor">
                                    <ion-icon name="checkmark"></ion-icon>Presente
                                </button>
                            </form>
                            <form action="{{ route('perfil.coordenador.igreja.escala.lancar.falta', ['escala' => $escala ,'coordenador' => $coordenador, 'igreja' => $igreja, 'professor' => $escala->professor]) }}" method="post" class="flex-1">
                                @csrf @method('PATCH')
                                <button class="group w-full p-2 bg-rose-50 text-red-600 font-bold rounded-xl hover:bg-red-600 hover:text-white transition-colors text-xs" title="Lançar falta para o professor"><ion-icon name="close"></ion-icon> Faltou</button>
                            </form>
                            <a href="{{ route('perfil.coordenador.igreja.escala.substituir', ['coordenador' => $coordenador, 'igreja' => $igreja, 'escala' => $escala]) }}" 
                               class="group w-full p-2 bg-yellow-50 text-yellow-400 rounded-xl hover:bg-yellow-600 transition-colors text-xs" title="Substituir professor">
                                <ion-icon name="repeat"></ion-icon> Substituição
                            </a>
                            <a href="{{ route('perfil.coordenador.igreja.escala.edit', ['coordenador' => $coordenador, 'igreja' => $igreja, 'escala' => $escala]) }}" 
                               class="group w-full p-2 bg-orange-50 text-orange-400 rounded-xl hover:bg-orange-600 transition-colors" title="Atualizar escalar">
                                <ion-icon name="create"></ion-icon>
                            </a>
                            <form action="{{ route('perfil.coordenador.igreja.escala.destroy', ['escala' => $escala ,'coordenador' => $coordenador, 'igreja' => $igreja, 'professor' => $escala->professor]) }}" method="post" class="flex-1">
                                @csrf @method('DELETE')
                                <button class="group w-full p-2 bg-red-50 text-red-600 font-bold rounded-xl hover:bg-red-600 hover:text-white transition-colors" title="EXCLUIR ESCALA">
                                    <ion-icon name="trash"></ion-icon>
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="bg-gray-50 border-2 border-dashed border-gray-200 rounded-3xl p-8 text-center">
                <p class="text-gray-400 font-medium">Nenhuma escala definida para este período.</p>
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