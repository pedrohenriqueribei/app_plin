@extends('perfil.layouts.base')

@section('titulo', 'Perfil da Criança')

@section('conteudo')
<div class="max-w-4xl mx-auto p-6 bg-white rounded-xl shadow-md mt-24 mb-6">
    @component('msg_feedback_session') @endcomponent
    
   
    @component('msg_feedback_session') @endcomponent
    
    <div class="flex flex-col md:flex-row items-center md:items-start gap-6 mb-8 border-b border-slate-100 pb-8">
        
        {{-- Foto da Criança --}}
        <div class="relative">
            <div class="w-32 h-32 rounded-2xl overflow-hidden shadow-lg border-4 border-white ring-1 ring-slate-200 bg-slate-50">
                @if($crianca->foto)
                    <img src="{{ asset('storage/' . $crianca->foto) }}" alt="{{ $crianca->nome }}" class="w-full h-full object-cover">
                @else
                    <div class="w-full h-full flex flex-col items-center justify-center text-slate-300 bg-slate-50">
                        <ion-icon name="person" class="text-5xl"></ion-icon>
                        <span class="text-[10px] font-bold uppercase tracking-tighter">Sem Foto</span>
                    </div>
                @endif
            </div>
            
            {{-- Indicador Flutuante de Idade (Opcional) --}}
            <div class="absolute -bottom-2 -right-2 bg-emerald-500 text-white text-xs font-bold px-2 py-1 rounded-lg shadow-md">
                {{ $crianca->idade }} anos
            </div>
        </div>

        {{-- Informações e Badges --}}
        <div class="flex-1 text-center md:text-left">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div>
                    <h1 class="text-3xl font-bold text-slate-800 tracking-tight">{{ $crianca->nome }}</h1>
                    <p class="text-slate-500 flex items-center justify-center md:justify-start gap-1">
                        <ion-icon name="finger-print-outline"></ion-icon>
                        ID: #{{ str_pad($crianca->id, 5, '0', STR_PAD_LEFT) }}
                    </p>
                </div>

                {{-- Seção de Badges de Autorização --}}
                <div class="flex flex-wrap justify-center md:justify-end gap-2">
                    @if($crianca->autoriza_imagem)
                        <span class="inline-flex items-center gap-1 px-3 py-1.5 rounded-full text-xs font-bold bg-emerald-100 text-emerald-700 border border-emerald-200 shadow-sm">
                            <x-heroicon-o-photo  class="w-6 h-6"/> Uso de Imagem Permitido
                        </span>
                    @else
                        <span class="inline-flex items-center gap-1 px-3 py-1.5 rounded-full text-xs font-bold bg-amber-100 text-amber-400 border border-amber-200 animate-pulse">
                            <x-heroicon-o-photo  class="w-6 h-6"/> Uso de Imagem Restrito
                        </span>
                    @endif

                    @if($crianca->termo_responsabilidade)
                        <span class="inline-flex items-center gap-1 px-3 py-1.5 rounded-full text-xs font-bold bg-blue-100 text-blue-700 border border-blue-200 shadow-sm">
                            <x-heroicon-o-document-text class="w-6 h-6"/> Termo de Responsabilidade Aceito
                        </span>
                    @else
                        <span class="inline-flex items-center gap-1 px-3 py-1.5 rounded-full text-xs font-bold bg-amber-100 text-amber-700 border border-amber-200 animate-pulse">
                            <x-heroicon-o-exclamation-triangle class="w-6 h-6"/> Pendente
                        </span>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- Grid de Informações Básicas --}}
    <div class="mb-8">
        @component('admin.crianca._component.grid_show', ['crianca' => $crianca])
        @endcomponent
    </div>

    {{-- Seção de Check-ins --}}
    <div class="border border-slate-200 rounded-xl overflow-hidden">
        <div class="bg-slate-50 px-4 py-3 border-b border-slate-200">
            <h3 class="text-lg font-bold text-slate-700 flex items-center gap-2">
                <ion-icon name="calendar-outline" class="text-orange-500"></ion-icon>
                Últimos Check-ins
            </h3>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-white text-slate-500 uppercase text-[10px] font-bold tracking-widest border-b">
                        <th class="py-4 px-4">Banner</th>
                        <th class="py-4 px-4">Evento/Culto</th>
                        <th class="py-4 px-4 text-center">Data Evento</th>
                        <th class="py-4 px-4 text-center">Data Check-in</th>
                        <th class="py-4 px-4">Responsável</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @forelse ($crianca->checkIns as $checkin)
                        <tr class="hover:bg-slate-50 transition-colors">
                            <td class="py-3 px-4">
                                @php
                                    $banner = $checkin->culto->banner ?? $checkin->evento->banner ?? null;
                                @endphp
                                <div class="w-16 h-12 overflow-hidden rounded-lg bg-slate-100 border border-slate-200">
                                    @if($banner)
                                        <img src="{{ asset('storage/' . $banner) }}" class="w-full h-full object-cover">
                                    @else
                                        <div class="w-full h-full flex items-center justify-center text-slate-300">
                                            <ion-icon name="image-outline"></ion-icon>
                                        </div>
                                    @endif
                                </div>
                            </td>
                            <td class="py-3 px-4 font-medium text-slate-700">
                                {{ $checkin->culto->nome ?? $checkin->evento->nome ?? 'N/A' }}
                                <div class="text-[10px] text-slate-400">{{ $checkin->culto ? $checkin->culto->igreja->nome : $checkin->evento->igreja->nome }}</div>
                            </td>
                            <td class="py-3 px-4 text-center text-slate-600">
                                {{ \Carbon\Carbon::parse($checkin->culto ? $checkin->culto->dt_inicio : $checkin->evento->dt_inicio)->format('d/m/Y') }}
                            </td>
                            <td class="py-3 px-4 text-center text-slate-600 font-bold">
                                {{ $checkin->created_at->format('d/m/Y') }}
                                <span class="block text-[10px] font-normal text-slate-400">{{ $checkin->created_at->format('H:i') }}h</span>
                            </td>
                            <td class="py-3 px-4">
                                <span class="inline-flex items-center gap-1 px-2 py-1 rounded-md bg-slate-100 text-slate-600 text-[11px] font-bold uppercase">
                                    <ion-icon name="person-outline"></ion-icon>
                                    {{ $checkin->mae ? $checkin->mae->nome : $checkin->pai->nome }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-8 text-center text-slate-400 italic">Nenhum histórico encontrado.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    
    <div class="mt-8">
        <a href="{{ route('perfil.mae.show', ['mae' => $crianca->mae]) }}" 
           class="inline-flex items-center gap-2 px-6 py-2.5 bg-slate-100 text-slate-600 font-bold rounded-lg hover:bg-slate-200 transition-all text-sm uppercase">
            <ion-icon name="arrow-back-outline"></ion-icon> Voltar
        </a>

        <a href="{{ route('perfil.mae.prole.edit', ['mae'=> $mae,'crianca' => $crianca->id]) }}" 
            class="inline-flex items-center gap-2 px-6 py-2.5 bg-yellow-100 text-yellow-600 font-bold rounded-lg hover:bg-yellow-200 transition-all text-sm uppercase">
            {{ $crianca->sexo?->value === 'M' ? 'Atualizar cadastro do meu filho' : 'Atualizar cadastro da minha filha' }} 
        </a>
    </div>
</div>
@endsection