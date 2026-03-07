@extends('perfil.layouts.base')

@section('titulo', 'Crianças com Alergias')

@section('conteudo')

<main class="max-w-5xl mx-auto mt-12 mb-12 px-4">
    @component('msg_feedback_session')
    @endcomponent

    <div class="bg-white rounded-3xl shadow-xl shadow-red-100 border border-red-50 overflow-hidden mb-8">
        <div class="p-8 flex flex-col md:flex-row justify-between items-center gap-4 bg-gradient-to-r from-red-50/50 to-transparent">
            <div>
                <span class="text-[10px] font-black uppercase tracking-widest text-red-500 italic">Atenção Especial</span>
                <h1 class="text-3xl font-black text-gray-900 leading-none mt-1">Crianças com <span class="text-red-600">Alergias</span></h1>
                <p class="text-xs font-bold text-gray-400 uppercase mt-2 tracking-tighter">{{ $culto->nome }}</p>
            </div>
            <div class="bg-white px-6 py-3 rounded-2xl shadow-sm border border-red-100 text-center">
                <p class="text-[10px] font-black text-gray-400 uppercase">Total Crítico</p>
                <p class="text-2xl font-black text-red-600">{{ $criancas_alergicas->count() }}</p>
            </div>
        </div>
    </div>

    <div class="space-y-10">
        @forelse ($classes as $classe)
            @php
                $checkinsClasse = $criancas_alergicas->filter(function ($checkin) use ($classe) {
                    $idade = $checkin->crianca->idade;
                    return $idade >= $classe->idade_min && $idade <= $classe->idade_max;
                });
            @endphp

            <section>
                <div class="flex items-center mb-4 ml-2">
                    <div class="h-2 w-2 rounded-full bg-red-600 mr-3 animate-pulse"></div>
                    <h2 class="text-lg font-black text-gray-800 uppercase tracking-tight">
                        {{ $classe->nome }} 
                        <span class="text-gray-300 font-light ml-2">|</span> 
                        <span class="text-xs text-gray-400 ml-2">{{ $classe->idade_min }} a {{ $classe->idade_max }} anos</span>
                    </h2>
                </div>

                @if ($checkinsClasse->isNotEmpty())
                    <div class="bg-white rounded-3xl shadow-lg border border-gray-100 overflow-hidden">
                        <div class="overflow-x-auto">
                            <table class="w-full text-left">
                                <thead>
                                    <tr class="text-[10px] font-black text-gray-400 uppercase tracking-widest border-b border-gray-50 bg-gray-50/50">
                                        <th class="py-4 px-6">Perfil</th>
                                        <th class="py-4 px-4 text-red-600">Alergia / Restrição</th>
                                        <th class="py-4 px-4 text-center">Sexo</th>
                                        <th class="py-4 px-4">Responsável</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-50">
                                    @foreach ($checkinsClasse as $checkin)
                                        <tr class="group hover:bg-red-50/30 transition-colors">
                                            <td class="py-4 px-6">
                                                <div class="flex items-center">
                                                    @if($checkin->crianca->foto)
                                                        <img src="{{ asset('storage/' . $checkin->crianca->foto) }}" class="w-12 h-12 rounded-2xl object-cover mr-4 shadow-sm group-hover:scale-110 transition-transform duration-300">
                                                    @else
                                                        <div class="w-12 h-12 rounded-2xl bg-gray-100 flex items-center justify-center mr-4 text-gray-400 font-black">
                                                            {{ substr($checkin->crianca->nome, 0, 1) }}
                                                        </div>
                                                    @endif
                                                    <div>
                                                        <p class="text-sm font-black text-gray-800">{{ $checkin->crianca->nome }}</p>
                                                        <p class="text-[10px] font-bold text-gray-400 uppercase">{{ $checkin->crianca->idade }} anos</p>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="py-4 px-4">
                                                <div class="inline-block px-3 py-1 bg-red-100 rounded-lg border border-red-200">
                                                    <span class="text-xs font-black text-red-700 uppercase italic tracking-tighter">
                                                        {{ $checkin->crianca->alergias }}
                                                    </span>
                                                </div>
                                            </td>
                                            <td class="py-4 px-4 text-center">
                                                <span class="text-xs font-bold text-gray-500">{{ $checkin->crianca->sexo_enum }}</span>
                                            </td>
                                            <td class="py-4 px-4">
                                                <p class="text-xs font-bold text-gray-700">{{ $checkin->mae->nome ?? $checkin->pai->nome }}</p>
                                                <p class="text-[9px] font-black text-blue-500 uppercase tracking-widest">Responsável</p>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                @else
                    <div class="bg-gray-50/50 border border-dashed border-gray-200 rounded-3xl py-6 text-center">
                        <p class="text-xs font-bold text-gray-400 uppercase tracking-widest">Nenhuma ocorrência nesta classe</p>
                    </div>
                @endif
            </section>
        @empty
            <div class="bg-blue-50 p-6 rounded-3xl border border-blue-100 text-center">
                <p class="text-sm font-bold text-blue-700 uppercase italic">Não há classes cadastradas.</p>
            </div>
        @endforelse
    </div>

    <div class="mt-12 flex justify-center">
        <a href="{{ route('perfil.coordenador.igreja.culto.checkins.index', ['coordenador' => $coordenador, 'igreja' => $igreja, 'culto' => $culto]) }}" 
           class="group flex items-center px-10 py-4 bg-gray-900 text-white rounded-2xl font-black uppercase tracking-widest text-[10px] hover:bg-red-600 transition-all duration-300 shadow-xl shadow-gray-200">
            <svg class="w-4 h-4 mr-2 transform group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            Voltar
        </a>
    </div>
</main>

@endsection