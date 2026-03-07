@extends('perfil.layouts.base')

@section('titulo', 'Restrições Alimentares')

@section('conteudo')

<main class="max-w-5xl mx-auto mt-12 mb-12 px-4">
    @component('msg_feedback_session')
    @endcomponent

    <div class="bg-white rounded-3xl shadow-xl shadow-orange-100 border border-orange-50 overflow-hidden mb-8">
        <div class="p-8 flex flex-col md:flex-row justify-between items-center gap-4 bg-gradient-to-r from-orange-50/50 to-transparent">
            <div>
                <span class="text-[10px] font-black uppercase tracking-widest text-orange-500 italic">Segurança Alimentar</span>
                <h1 class="text-3xl font-black text-gray-900 leading-none mt-1">Restrições <span class="text-orange-600">Alimentares</span></h1>
                <p class="text-xs font-bold text-gray-400 uppercase mt-2 tracking-tighter">{{ $culto->nome }}</p>
            </div>
            <div class="bg-white px-6 py-3 rounded-2xl shadow-sm border border-orange-100 text-center">
                <p class="text-[10px] font-black text-gray-400 uppercase">Total de Crianças</p>
                <p class="text-2xl font-black text-orange-600">{{ $criancas_restricao_alimentar->count() }}</p>
            </div>
        </div>
    </div>

    <div class="space-y-10">
        @forelse ($classes as $classe)
            @php
                $checkinsClasse = $criancas_restricao_alimentar->filter(function ($checkin) use ($classe) {
                    $idade = $checkin->crianca->idade;
                    return $idade >= $classe->idade_min && $idade <= $classe->idade_max;
                });
            @endphp

            <section>
                <div class="flex items-center mb-4 ml-2">
                    <div class="h-2 w-2 rounded-full bg-orange-500 mr-3"></div>
                    <h2 class="text-lg font-black text-gray-800 uppercase tracking-tight">
                        {{ $classe->nome }} 
                        <span class="text-gray-300 font-light ml-2">|</span> 
                        <span class="text-[10px] text-gray-400 ml-2 tracking-widest uppercase">{{ $classe->idade_min }} a {{ $classe->idade_max }} anos</span>
                    </h2>
                </div>

                @if ($checkinsClasse->isNotEmpty())
                    <div class="bg-white rounded-3xl shadow-lg border border-gray-100 overflow-hidden">
                        <div class="overflow-x-auto">
                            <table class="w-full text-left">
                                <thead>
                                    <tr class="text-[10px] font-black text-gray-400 uppercase tracking-widest border-b border-gray-50 bg-gray-50/50">
                                        <th class="py-4 px-6">Criança</th>
                                        <th class="py-4 px-4 text-orange-600">O que não pode comer?</th>
                                        <th class="py-4 px-4">Responsável</th>
                                        <th class="py-4 px-4 text-right">Idade</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-50">
                                    @foreach ($checkinsClasse as $checkin)
                                        <tr class="group hover:bg-orange-50/30 transition-colors">
                                            <td class="py-4 px-6">
                                                <div class="flex items-center">
                                                    @if($checkin->crianca->foto)
                                                        <img src="{{ asset('storage/' . $checkin->crianca->foto) }}" class="w-12 h-12 rounded-2xl object-cover mr-4 shadow-sm group-hover:scale-110 transition-transform duration-300">
                                                    @else
                                                        <div class="w-12 h-12 rounded-2xl bg-orange-100 flex items-center justify-center mr-4 text-orange-400 font-black text-xs">
                                                            {{ substr($checkin->crianca->nome, 0, 1) }}
                                                        </div>
                                                    @endif
                                                    <div>
                                                        <p class="text-sm font-black text-gray-800">{{ $checkin->crianca->nome }}</p>
                                                        <p class="text-[9px] font-bold text-gray-400 uppercase tracking-tighter">{{ $checkin->crianca->sexo_enum }}</p>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="py-4 px-4">
                                                <div class="inline-flex items-center px-3 py-1 bg-orange-50 rounded-lg border border-orange-100">
                                                    <svg class="w-3 h-3 text-orange-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                                                    </svg>
                                                    <span class="text-xs font-black text-orange-700 uppercase italic tracking-tighter">
                                                        {{ $checkin->crianca->restricao_alimentar }}
                                                    </span>
                                                </div>
                                            </td>
                                            <td class="py-4 px-4">
                                                <p class="text-xs font-bold text-gray-700">{{ $checkin->mae->nome ?? $checkin->pai->nome }}</p>
                                                <p class="text-[9px] font-black text-gray-400 uppercase tracking-widest italic">Responsável</p>
                                            </td>
                                            <td class="py-4 px-4 text-right">
                                                <span class="text-xs font-black text-gray-300 italic">{{ $checkin->crianca->idade }}a</span>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                @else
                    <div class="bg-gray-50/50 border border-dashed border-gray-200 rounded-3xl py-8 text-center">
                        <p class="text-[10px] font-black text-gray-300 uppercase tracking-[0.2em]">Sem restrições para esta classe</p>
                    </div>
                @endif
            </section>
        @empty
            <div class="bg-gray-50 p-10 rounded-3xl border border-gray-100 text-center">
                <p class="text-xs font-black text-gray-400 uppercase tracking-widest">Nenhuma classe configurada.</p>
            </div>
        @endforelse
    </div>

    <div class="mt-12 flex justify-center">
        <a href="{{ route('perfil.coordenador.igreja.culto.checkins.index', ['coordenador' => $coordenador, 'igreja' => $igreja, 'culto' => $culto]) }}" 
           class="group flex items-center px-12 py-4 bg-gray-900 text-white rounded-2xl font-black uppercase tracking-widest text-[10px] hover:bg-orange-600 transition-all duration-300 shadow-xl shadow-gray-200">
            <svg class="w-4 h-4 mr-2 transform group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 15l-3-3m0 0l3-3m-3 3h8M3 12a9 9 0 1118 0 9 9 0 01-18 0z"/></svg>
            Voltar
        </a>
    </div>
</main>

@endsection