@extends('perfil.layouts.base')

@section('titulo', 'Crianças Medicadas')

@section('conteudo')

<main class="max-w-5xl mx-auto mt-12 mb-12 px-4">
    @component('msg_feedback_session')
    @endcomponent

    <div class="bg-white rounded-3xl shadow-xl shadow-indigo-100 border border-indigo-50 overflow-hidden mb-8">
        <div class="p-8 flex flex-col md:flex-row justify-between items-center gap-4 bg-gradient-to-r from-indigo-50/50 to-transparent">
            <div>
                <span class="text-[10px] font-black uppercase tracking-widest text-indigo-500 italic">Controle de Medicação</span>
                <h1 class="text-3xl font-black text-gray-900 leading-none mt-1">Crianças <span class="text-indigo-600">Medicadas</span></h1>
                <p class="text-xs font-bold text-gray-400 uppercase mt-2 tracking-tighter">{{ $culto->nome }}</p>
            </div>
            <div class="bg-white px-6 py-3 rounded-2xl shadow-sm border border-indigo-100 text-center">
                <p class="text-[10px] font-black text-gray-400 uppercase">Sob Medicação</p>
                <p class="text-2xl font-black text-indigo-600">{{ $criancas_medicadas->count() }}</p>
            </div>
        </div>
    </div>

    <div class="space-y-10">
        @forelse ($classes as $classe)
            @php
                $checkinsClasse = $criancas_medicadas->filter(function ($checkin) use ($classe) {
                    $idade = $checkin->crianca->idade;
                    return $idade >= $classe->idade_min && $idade <= $classe->idade_max;
                });
            @endphp

            <section>
                <div class="flex items-center mb-4 ml-2">
                    <div class="h-2 w-2 rounded-full bg-indigo-600 mr-3 shadow-[0_0_8px_rgba(79,70,229,0.6)]"></div>
                    <h2 class="text-lg font-black text-gray-800 uppercase tracking-tight">
                        {{ $classe->nome }} 
                        <span class="text-gray-300 font-light ml-2">|</span> 
                        <span class="text-[10px] text-gray-400 ml-2 tracking-widest uppercase">{{ $classe->idade_min }}-{{ $classe->idade_max }} Anos</span>
                    </h2>
                </div>

                @if ($checkinsClasse->isNotEmpty())
                    <div class="bg-white rounded-3xl shadow-lg border border-gray-100 overflow-hidden">
                        <div class="overflow-x-auto">
                            <table class="w-full text-left">
                                <thead>
                                    <tr class="text-[10px] font-black text-gray-400 uppercase tracking-widest border-b border-gray-50 bg-gray-50/50">
                                        <th class="py-4 px-6">Criança</th>
                                        <th class="py-4 px-4 text-indigo-600">Medicamento / Horários</th>
                                        <th class="py-4 px-4">Responsável</th>
                                        <th class="py-4 px-4 text-right">Idade</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-50">
                                    @foreach ($checkinsClasse as $checkin)
                                        <tr class="group hover:bg-indigo-50/30 transition-colors">
                                            <td class="py-4 px-6">
                                                <div class="flex items-center">
                                                    @if($checkin->crianca->foto)
                                                        <img src="{{ asset('storage/' . $checkin->crianca->foto) }}" class="w-12 h-12 rounded-2xl object-cover mr-4 shadow-sm group-hover:scale-110 transition-transform duration-300">
                                                    @else
                                                        <div class="w-12 h-12 rounded-2xl bg-indigo-100 flex items-center justify-center mr-4 text-indigo-400 font-black">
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
                                                <div class="inline-flex items-center px-3 py-1 bg-indigo-50 rounded-lg border border-indigo-100">
                                                    <svg class="w-3 h-3 text-indigo-500 mr-2" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 2a4 4 0 00-4 4v1H5a1 1 0 00-.994.89l-1 9A1 1 0 004 18h12a1 1 0 00.994-1.11l-1-9A1 1 0 0015 7h-1V6a4 4 0 00-4-4zm2 5V6a2 2 0 10-4 0v1h4zm-6 3a1 1 0 112 0 1 1 0 01-2 0zm7-1a1 1 0 100 2 1 1 0 000-2z" clip-rule="evenodd"/></svg>
                                                    <span class="text-xs font-black text-indigo-700 uppercase italic">
                                                        {{ $checkin->crianca->medicamentos }}
                                                    </span>
                                                </div>
                                            </td>
                                            <td class="py-4 px-4">
                                                <p class="text-xs font-bold text-gray-700">{{ $checkin->mae->nome ?? $checkin->pai->nome }}</p>
                                                <p class="text-[9px] font-black text-blue-500 uppercase tracking-widest">Contato Imediato</p>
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
                    <div class="bg-gray-50/50 border border-dashed border-gray-200 rounded-3xl py-8 text-center group hover:border-indigo-200 transition-colors">
                        <p class="text-[10px] font-black text-gray-300 uppercase tracking-[0.2em]">Sem medicações para esta turma</p>
                    </div>
                @endif
            </section>
        @empty
            <div class="bg-gray-50 p-10 rounded-3xl border border-gray-100 text-center">
                <p class="text-xs font-black text-gray-400 uppercase tracking-widest">Nenhuma classe configurada no sistema.</p>
            </div>
        @endforelse
    </div>

    <div class="mt-12 flex justify-center">
        <a href="{{ route('perfil.coordenador.igreja.culto.checkins.index', ['coordenador' => $coordenador, 'igreja' => $igreja, 'culto' => $culto]) }}" 
           class="group flex items-center px-12 py-4 bg-gray-900 text-white rounded-2xl font-black uppercase tracking-widest text-[10px] hover:bg-indigo-600 transition-all duration-300 shadow-xl shadow-gray-200">
            <svg class="w-4 h-4 mr-2 transform group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 15l-3-3m0 0l3-3m-3 3h8M3 12a9 9 0 1118 0 9 9 0 01-18 0z"/></svg>
            Voltar
        </a>
    </div>
</main>

@endsection