@extends('perfil.layouts.base')

@section('titulo', 'PNE - Crianças aos cuidados')

@section('conteudo')

<main class="max-w-5xl mx-auto mt-12 mb-12 px-4">
    @component('msg_feedback_session')
    @endcomponent

    <div class="bg-white rounded-3xl shadow-xl shadow-emerald-100 border border-emerald-50 overflow-hidden mb-8">
        <div class="p-8 flex flex-col md:flex-row justify-between items-center gap-4 bg-gradient-to-r from-emerald-50/50 to-transparent">
            <div>
                <span class="text-[10px] font-black uppercase tracking-widest text-emerald-600 italic">Apoio e Inclusão</span>
                <h1 class="text-3xl font-black text-gray-900 leading-none mt-1">Crianças <span class="text-emerald-600">PNE</span></h1>
                <p class="text-xs font-bold text-gray-400 uppercase mt-2 tracking-tighter">{{ $culto->nome }}</p>
            </div>
            <div class="bg-white px-6 py-3 rounded-2xl shadow-sm border border-emerald-100 text-center">
                <p class="text-[10px] font-black text-gray-400 uppercase">Check-ins Ativos</p>
                <p class="text-2xl font-black text-emerald-600">{{ $criancas_pne->count() }}</p>
            </div>
        </div>
    </div>

    <div class="space-y-10">
        @forelse ($classes as $classe)
            @php
                $checkinsClasse = $criancas_pne->filter(function ($checkin) use ($classe) {
                    $idade = $checkin->crianca->idade;
                    return $idade >= $classe->idade_min && $idade <= $classe->idade_max;
                });
            @endphp

            <section>
                <div class="flex items-center mb-4 ml-2">
                    <div class="h-2 w-2 rounded-full bg-emerald-500 mr-3 shadow-[0_0_8px_rgba(16,185,129,0.5)]"></div>
                    <h2 class="text-lg font-black text-gray-800 uppercase tracking-tight">
                        {{ $classe->nome }} 
                        <span class="text-gray-300 font-light ml-2">|</span> 
                        <span class="text-[10px] text-gray-400 ml-2 tracking-widest uppercase">{{ $classe->idade_min }}-{{ $classe->idade_max }} ANOS</span>
                    </h2>
                </div>

                @if ($checkinsClasse->isNotEmpty())
                    <div class="bg-white rounded-3xl shadow-lg border border-gray-100 overflow-hidden">
                        <div class="overflow-x-auto">
                            <table class="w-full text-left">
                                <thead>
                                    <tr class="text-[10px] font-black text-gray-400 uppercase tracking-widest border-b border-gray-50 bg-gray-50/50">
                                        <th class="py-4 px-6">Criança</th>
                                        <th class="py-4 px-4 text-emerald-600">Status</th>
                                        <th class="py-4 px-4">Responsável</th>
                                        <th class="py-4 px-4 text-right">Idade</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-50">
                                    @foreach ($checkinsClasse as $checkin)
                                        <tr class="group hover:bg-emerald-50/30 transition-colors">
                                            <td class="py-4 px-6">
                                                <div class="flex items-center">
                                                    @if($checkin->crianca->foto)
                                                        <img src="{{ asset('storage/' . $checkin->crianca->foto) }}" class="w-12 h-12 rounded-2xl object-cover mr-4 shadow-sm group-hover:scale-110 transition-transform duration-300">
                                                    @else
                                                        <div class="w-12 h-12 rounded-2xl bg-emerald-100 flex items-center justify-center mr-4 text-emerald-500 font-black">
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
                                                <span class="inline-flex items-center px-3 py-1 bg-emerald-100 text-emerald-700 rounded-lg text-[10px] font-black uppercase tracking-widest border border-emerald-200">
                                                    <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                                                    PNE Confirmado
                                                </span>
                                            </td>
                                            <td class="py-4 px-4">
                                                <p class="text-xs font-bold text-gray-700">{{ $checkin->mae->nome ?? $checkin->pai->nome }}</p>
                                                <p class="text-[9px] font-black text-gray-400 uppercase tracking-widest">Responsável</p>
                                            </td>
                                            <td class="py-4 px-4 text-right text-xs font-black text-gray-300 italic">
                                                {{ $checkin->crianca->idade }}a
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                @else
                    <div class="bg-gray-50/50 border border-dashed border-gray-200 rounded-3xl py-8 text-center">
                        <p class="text-[10px] font-black text-gray-300 uppercase tracking-widest">Sem crianças PNE nesta classe</p>
                    </div>
                @endif
            </section>
        @empty
            <div class="bg-gray-50 p-10 rounded-3xl border border-gray-100 text-center text-xs font-black text-gray-400 uppercase tracking-widest italic">
                Nenhuma classe encontrada.
            </div>
        @endforelse
    </div>

    <div class="mt-12 flex justify-center">
        <a href="{{ route('perfil.coordenador.igreja.culto.checkins.index', ['coordenador' => $coordenador, 'igreja' => $igreja, 'culto' => $culto]) }}" 
           class="group flex items-center px-12 py-4 bg-gray-900 text-white rounded-2xl font-black uppercase tracking-widest text-[10px] hover:bg-emerald-600 transition-all duration-300 shadow-xl shadow-gray-200">
            <svg class="w-4 h-4 mr-2 transform group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16l-4-4m0 0l4-4m-4 4h18"/></svg>
            Voltar
        </a>
    </div>
</main>

@endsection