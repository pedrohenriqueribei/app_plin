@extends('perfil.layouts.base')

@section('titulo', 'Check-ins do Culto')

@section('conteudo')

<main class="max-w-5xl mx-auto mt-12 mb-12 px-4">
    @component('msg_feedback_session')
    @endcomponent

    <div class="bg-white rounded-3xl shadow-xl shadow-gray-200/50 border border-gray-100 overflow-hidden mb-8">
        <div class="md:flex">
            @if($culto->banner)
                <div class="md:w-1/3">
                    <img src="{{ asset('storage/' . $culto->banner) }}" alt="Banner" class="w-full h-full object-cover min-h-[200px]">
                </div>
            @endif
            <div class="p-8 md:w-2/3">
                <div class="flex justify-between items-start">
                    <div>
                        <span class="text-xs font-black uppercase text-green-600 tracking-tighter">Relatório de Presença</span>
                        <h1 class="text-3xl font-black text-gray-900 leading-none mt-1">{{ $culto->nome }}</h1>
                    </div>
                    <div class="text-right">
                        <p class="text-[10px] font-black text-gray-400 uppercase">Data do Culto</p>
                        <p class="text-2xl font-black text-blue-600">{{ $culto->checkins->first()?->created_at?->format('d/m/Y') ?? '' }}</p>
                    </div>
                </div>

                <div class="grid grid-cols-2 md:grid-cols-3 gap-6 mt-6">
                    <div>
                        <p class="text-[10px] font-black text-gray-400 uppercase italic">Dia</p>
                        <p class="text-sm font-bold text-gray-700">{{ $culto->dia_semana_enum }}</p>
                    </div>
                    <div>
                        <p class="text-[10px] font-black text-gray-400 uppercase italic">Início Check-in</p>
                        <p class="text-sm font-bold text-gray-700">{{ $culto->hr_inicio }}</p>
                    </div>
                    <div>
                        <p class="text-[10px] font-black text-gray-400 uppercase italic">Total Geral</p>
                        <p class="text-sm font-bold text-gray-700">{{ $culto->checkins->count() }} crianças</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-10">
        <a href="{{ route('perfil.coordenador.igreja.culto.cuidados.alergicas', compact('coordenador', 'igreja', 'culto')) }}" title="Crianças com alergias"
           class="flex flex-col items-center p-4 bg-white border border-blue-100 rounded-2xl shadow-sm hover:shadow-md transition-all group">
            <span class="p-3 bg-blue-50 text-blue-600 rounded-xl mb-2 group-hover:bg-blue-600 group-hover:text-white transition-colors">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.628.285a2 2 0 01-1.963 0l-.628-.285a6 6 0 00-3.86-.517l-2.387.477a2 2 0 00-1.022.547V19a2 2 0 002 2h11a2 2 0 002-2v-3.572z"/></svg>
            </span>
            <span class="text-[10px] font-black uppercase text-blue-800">Alergias</span>
        </a>

        <a href="{{ route('perfil.coordenador.igreja.culto.cuidados.restricao.alimentar', compact('coordenador', 'igreja', 'culto')) }}" title="Crianças com restrição alimentar"
           class="flex flex-col items-center p-4 bg-white border border-yellow-100 rounded-2xl shadow-sm hover:shadow-md transition-all group">
            <span class="p-3 bg-yellow-50 text-yellow-600 rounded-xl mb-2 group-hover:bg-yellow-600 group-hover:text-white transition-colors">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
            </span>
            <span class="text-[10px] font-black uppercase text-yellow-800">Alimentação</span>
        </a>

        <a href="{{ route('perfil.coordenador.igreja.culto.cuidados.medicadas', compact('coordenador', 'igreja', 'culto')) }}" title="Crianças aos cuidados "
           class="flex flex-col items-center p-4 bg-white border border-red-100 rounded-2xl shadow-sm hover:shadow-md transition-all group">
            <span class="p-3 bg-red-50 text-red-600 rounded-xl mb-2 group-hover:bg-red-600 group-hover:text-white transition-colors">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
            </span>
            <span class="text-[10px] font-black uppercase text-red-800">Medicadas</span>
        </a>

        <a href="{{ route('perfil.coordenador.igreja.culto.cuidados.pne', compact('coordenador', 'igreja', 'culto')) }}"  title="Crianças especiais"
           class="flex flex-col items-center p-4 bg-white border border-green-100 rounded-2xl shadow-sm hover:shadow-md transition-all group">
            <span class="p-3 bg-green-50 text-green-600 rounded-xl mb-2 group-hover:bg-green-600 group-hover:text-white transition-colors">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
            </span>
            <span class="text-[10px] font-black uppercase text-green-800">Crianças PNE</span>
        </a>
    </div>

    @component('perfil.coordenador._component.checkin_manual', ['coordenador' => $coordenador, 'igreja' => $igreja, 'criancasDisponiveis' => $criancasDisponiveis, 'culto' => $culto ]) @endcomponent
    
    <div class="space-y-8">
        <h2 class="text-xl font-black text-gray-800 uppercase tracking-tight ml-2 border-l-4 border-green-500 pl-4">Turmas</h2>

        @forelse ($culto->igreja->classeAlunos as $classe)
            @php
                $checkinsClasse = $culto->checkins->where('classe_id', $classe->id);
                $escalaClasse = $escalas[$classe->id] ?? null;
            @endphp

            <section class="bg-white rounded-3xl shadow-lg border border-gray-100 overflow-hidden">
                <div class="px-8 py-5 bg-gray-50/50 flex flex-col md:flex-row justify-between items-center gap-4">
                    <div class="flex items-center">
                        <div class="w-12 h-12 bg-white rounded-2xl shadow-sm flex items-center justify-center mr-4 border border-gray-100">
                            <span class="text-lg font-black text-green-600">{{ $loop->iteration }}</span>
                        </div>
                        <div>
                            <h3 class="font-black text-gray-800 uppercase tracking-tight">{{ $classe->nome }}</h3>
                            <p class="text-[10px] font-bold text-gray-400 uppercase">Faixa Etária: {{ $classe->idade_min }} a {{ $classe->idade_max }} anos</p>
                        </div>
                    </div>
                    
                    <div class="flex flex-wrap items-center gap-2 bg-blue-50 px-4 py-2 rounded-2xl">
                        <span class="text-xs font-black text-blue-800 uppercase">
                            👨 {{ $escalaClasse?->professor?->primeiro_ultimo_nome ?? 'Sem professor' }}
                        </span>

                        @if($escalaClasse?->apoio)
                            <span class="text-xs font-black text-yellow-600 uppercase">
                                Apoio: {{ $escalaClasse->apoio->primeiro_ultimo_nome ?? 'Sem apoio' }}
                            </span>
                        @endif
                    </div>
                </div>

                <div class="p-6">
                    @if ($checkinsClasse->isNotEmpty())
                        <div class="overflow-x-auto">
                            <table class="w-full text-left">
                                <thead>
                                    <tr class="text-[10px] font-black text-gray-400 uppercase tracking-widest border-b border-gray-50">
                                        <th class="pb-3 px-2">Criança</th>
                                        <th class="pb-3 text-center">Idade</th>
                                        <th class="pb-3 text-center">Sexo</th>
                                        <th class="pb-3 text-center">Presença</th>
                                        <th class="pb-3">Responsável</th>
                                        <th class="pb-3 text-right">Check-in</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-50">
                                    @foreach ($checkinsClasse as $checkin)
                                        <tr class="group hover:bg-gray-50 transition-colors">
                                            <td class="py-4 px-2">
                                                <div class="flex items-center">
                                                    @if($checkin->crianca->foto)
                                                        <img src="{{ asset('storage/' . $checkin->crianca->foto) }}" class="w-10 h-10 rounded-full object-cover mr-3 ring-2 ring-white shadow-sm group-hover:scale-110 transition-transform">
                                                    @else
                                                        <div class="w-10 h-10 rounded-full bg-gray-100 flex items-center justify-center mr-3 font-black text-gray-400 text-xs">
                                                            {{ substr($checkin->crianca->nome, 0, 1) }}
                                                        </div>
                                                    @endif
                                                    <a href="{{ route('perfil.coordenador.igreja.checkin.crianca.show', ['coordenador' => $coordenador, 'igreja' => $igreja, 'check_in' => $checkin]) }}" 
                                                       class="text-sm font-bold text-gray-700 hover:text-green-600">
                                                        {{ $checkin->crianca->nome }}
                                                    </a>
                                                </div>
                                            </td>
                                            <td class="py-4 text-center">
                                                <span class="px-2 py-1 bg-gray-100 rounded-lg text-[10px] font-black text-gray-500 uppercase">{{ $checkin->crianca->idade }} anos</span>
                                            </td>
                                            <td class="py-4 text-center">
                                                <span 
                                                    @class([
                                                        'px-2 py-1 rounded-lg text-[10px] font-black uppercase',
                                                        'bg-blue-100 text-blue-500' => $checkin->crianca->sexo == 'M',
                                                        'bg-pink-200 text-pink-500' => $checkin->crianca->sexo != 'M',
                                                    ])
                                                >
                                                    {{ $checkin->crianca->sexo_enum }}
                                                </span>
                                            </td>
                                            <td class="py-4">
                                                <div class="flex flex-wrap gap-2">
                                                    @if($checkin->presenca_formatada == 'Presente')
                                                        <span class="text-center px-2 py-0.5 bg-emerald-100 text-emerald-700 text-[10px] font-bold rounded-md">Presente</span>
                                                    @elseif($checkin->presenca_formatada == 'Falta')
                                                        <span class="text-center px-2 py-0.5 bg-red-100 text-red-700 text-[10px] font-bold rounded-md">Faltou</span>
                                                    @else
                                                        <span class="text-center px-2 py-0.5 bg-slate-100 text-slate-500 text-[10px] font-bold rounded-md tracking-wider uppercase">Aguardando</span>
                                                    @endif
                                                </div>
                                            </td>
                                            <td class="py-4 text-xs font-medium text-gray-500">
                                                {{ $checkin->mae->nome ?? $checkin->pai->nome }}
                                            </td>
                                            <td class="py-4 text-right">
                                                <span class="text-[10px] font-black text-blue-500">{{ $checkin->created_at->format('H:i') }}</span>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <div class="mt-4 text-right">
                            <span class="text-[10px] font-black uppercase text-gray-400 bg-gray-50 px-3 py-1 rounded-full">Total na classe: {{ $checkinsClasse->count() }}</span>
                        </div>
                    @else
                        <div class="py-8 text-center">
                            <p class="text-sm font-medium text-gray-400 italic font-[Poppins]">Aguardando check-ins para esta turma...</p>
                        </div>
                    @endif
                </div>
            </section>
        @empty
            <div class="bg-yellow-50 p-6 rounded-2xl border border-yellow-100 text-center">
                <p class="text-sm font-bold text-yellow-700 uppercase">Nenhuma classe configurada para esta igreja.</p>
            </div>
        @endforelse
    </div>

    <div class="mt-12 flex justify-center">
        <a href="{{ route('perfil.coordenador.igreja.show', ['coordenador' => $coordenador, 'igreja' => $igreja]) }}" 
           class="group flex items-center px-10 py-4 bg-gray-900 text-white rounded-2xl font-black uppercase tracking-widest text-xs hover:bg-green-600 transition-all duration-300 shadow-xl">
            <svg class="w-4 h-4 mr-2 transform group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            Voltar
        </a>
    </div>
</main>

@endsection