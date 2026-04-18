@extends('perfil.layouts.base')

@section('titulo', 'Check-ins de Hoje')

@section('conteudo')

<main class="max-w-5xl mx-auto mt-12 mb-12 px-4">
    
    @component('msg_feedback_session')
    @endcomponent

    <div class="flex flex-col md:flex-row items-center justify-between mb-10 gap-4">
        <div>
            <h1 class="text-3xl font-black text-gray-900 tracking-tight">
                Check-ins de <span class="text-blue-600">Hoje</span>
            </h1>
            <p class="text-gray-500 text-sm font-medium">Controle de entrada em tempo real</p>
        </div>
        
        <div class="flex gap-3">
            <a href="{{ route('perfil.coordenador.igreja.coordenacao.index', ['coordenador' => $coordenador, 'igreja' => $igreja]) }}" 
               class="inline-flex items-center px-4 py-2 bg-white border border-gray-200 rounded-xl shadow-sm text-sm font-bold text-gray-600 hover:bg-gray-50 transition-all">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                Voltar
            </a>
        </div>
    </div>

    @if($checkins_culto->isNotEmpty())
        @component('perfil.coordenador._component.checkin_manual', ['coordenador' => $coordenador, 'igreja' => $igreja, 'criancasDisponiveis' => $criancasDisponiveis, 'culto' => $checkins_culto->first()->culto ]) @endcomponent
    @endif
    

    <div class="space-y-10">
        
        @if(isset($checkins_culto))
        <section class="bg-white rounded-3xl shadow-xl shadow-gray-200/50 border border-gray-100 overflow-hidden">
            <div class="px-8 py-6 border-b border-gray-50 bg-gray-50/30 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                <div class="flex items-center">
                    <div class="p-3 bg-green-100 text-green-600 rounded-2xl mr-4">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                    </div>
                    <div>
                        <h2 class="text-xl font-black text-gray-800 uppercase tracking-tight">Culto</h2>
                        <p class="text-xs font-bold text-green-600 uppercase">{{ $checkins_culto->count() }} crianças presentes</p>
                    </div>
                </div>

                @if($checkins_culto->isNotEmpty())
                <a href="{{ route('perfil.coordenador.igreja.culto.checkins.index', ['coordenador' => $coordenador, 'igreja' => $igreja, 'culto' => $checkins_culto->first()->culto ]) }}" 
                   class="text-xs font-black uppercase tracking-wider bg-green-600 text-white px-5 py-2.5 rounded-xl hover:bg-green-700 transition-colors shadow-lg shadow-green-200">
                    Ver Detalhes
                </a>
                @endif
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="text-[11px] font-bold text-gray-400 uppercase bg-gray-50/50">
                            <th class="px-8 py-4">Criança</th>
                            <th class="px-8 py-4 text-center">Idade / Sexo</th>
                            <th class="px-8 py-4 text-center">Classe</th>
                            <th class="px-8 py-4">Responsável</th>
                            <th class="px-8 py-4">Culto</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50 text-sm">
                        @forelse($checkins_culto as $checkin)
                        <tr class="hover:bg-green-50/30 transition-colors group">
                            <td class="px-8 py-4">
                                <div class="flex items-center">
                                    <div class="w-10 h-10 rounded-full overflow-hidden shadow-sm border-2 border-white ring-1 ring-gray-100 mr-3">
                                        @if($checkin->crianca->foto)
                                            <img src="{{ asset('storage/' . $checkin->crianca->foto) }}" class="w-full h-full object-cover">
                                        @else
                                            <div class="w-full h-full bg-gray-100 flex items-center justify-center text-gray-400 font-bold text-xs uppercase">
                                                {{ substr($checkin->crianca->nome, 0, 1) }}
                                            </div>
                                        @endif
                                    </div>
                                    <a href="{{ route('perfil.coordenador.igreja.checkin.crianca.show', ['coordenador' => $coordenador, 'igreja' => $igreja, 'check_in' => $checkin]) }}" 
                                       class="font-bold text-gray-700 group-hover:text-green-600 transition-colors">
                                        {{ $checkin->crianca->nome }}
                                    </a>
                                </div>
                            </td>
                            <td class="px-8 py-4 text-center">
                                <span class="inline-block px-2 py-1 bg-gray-100 rounded-md text-[10px] font-black text-gray-500 uppercase">
                                    {{ $checkin->crianca->idade }} anos • {{ $checkin->crianca->sexo_enum }}
                                </span>
                            </td>
                            <td class="px-8 py-4 text-center">
                                <span class="inline-block px-2 py-1 bg-gray-100 rounded-md text-[10px] font-black text-gray-500 uppercase">
                                    {{ $checkin->classe->nome }}
                                </span>
                            </td>
                            <td class="px-8 py-4 text-gray-600 font-medium">
                                {{ $checkin->mae->nome ?? $checkin->pai->nome }}
                            </td>
                            <td class="px-8 py-4">
                                <span class="text-xs font-bold text-gray-500">{{ $checkin->culto->nome }}</span>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="px-8 py-12 text-center text-gray-400 italic">Nenhum check-in realizado hoje.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
        @endif

        @if(!empty($checkins_evento))
        <section class="bg-white rounded-3xl shadow-xl shadow-gray-200/50 border border-gray-100 overflow-hidden">
            <div class="px-8 py-6 border-b border-gray-50 bg-gray-50/30 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                <div class="flex items-center">
                    <div class="p-3 bg-orange-100 text-orange-600 rounded-2xl mr-4">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    </div>
                    <div>
                        <h2 class="text-xl font-black text-gray-800 uppercase tracking-tight">Evento Especial</h2>
                        <p class="text-xs font-bold text-orange-600 uppercase">{{ $checkins_evento->count() }} crianças presentes</p>
                    </div>
                </div>

                @if($checkins_evento->isNotEmpty())
                <a href="{{ route('perfil.coordenador.igreja.evento.checkins.index', ['coordenador' => $coordenador, 'igreja' => $igreja, 'culto' => $checkins_evento->first()->evento]) }}" 
                   class="text-xs font-black uppercase tracking-wider bg-orange-600 text-white px-5 py-2.5 rounded-xl hover:bg-orange-700 transition-colors shadow-lg shadow-orange-200">
                    Ver Detalhes
                </a>
                @endif
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="text-[11px] font-bold text-gray-400 uppercase bg-gray-50/50">
                            <th class="px-8 py-4">Criança</th>
                            <th class="px-8 py-4 text-center">Idade / Sexo</th>
                            <th class="px-8 py-4">Responsável</th>
                            <th class="px-8 py-4">Evento</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50 text-sm">
                        @forelse($checkins_evento as $checkin_ev)
                        <tr class="hover:bg-orange-50/30 transition-colors group">
                            <td class="px-8 py-4 font-bold text-gray-700 group-hover:text-orange-700 transition-colors">
                                {{ $checkin_ev->crianca->nome }}
                            </td>
                            <td class="px-8 py-4 text-center">
                                <span class="inline-block px-2 py-1 bg-gray-100 rounded-md text-[10px] font-black text-gray-500 uppercase">
                                    {{ $checkin_ev->crianca->idade }} anos • {{ $checkin_ev->crianca->sexo_enum }}
                                </span>
                            </td>
                            <td class="px-8 py-4 text-gray-600 font-medium italic">
                                {{ $checkin_ev->mae->nome ?? $checkin_ev->pai->nome }}
                            </td>
                            <td class="px-8 py-4">
                                <span class="text-xs font-bold text-gray-500">{{ $checkin_ev->evento->nome }}</span>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="px-8 py-12 text-center text-gray-400 italic">Nenhum check-in em eventos hoje.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
        @endif
    </div>

    <div class="mt-12 flex justify-center">
        <a href="{{ route('perfil.coordenador.igreja.coordenacao.index', ['coordenador' => $coordenador, 'igreja' => $igreja]) }}" 
           class="group flex items-center px-8 py-4 bg-gray-900 text-white rounded-2xl font-black uppercase tracking-widest text-xs hover:bg-orange-600 transition-all duration-300 shadow-xl shadow-gray-200">
            <svg class="w-4 h-4 mr-2 transform group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            Voltar
        </a>
    </div>
</main>

@endsection