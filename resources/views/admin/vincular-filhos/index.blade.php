@extends('layouts.simples')

@section('titulo', 'Vincular Responsáveis')

@section('conteudo')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-12">
    <div class="flex flex-col lg:flex-row gap-6">
        
        {{-- Barra Lateral Fixa --}}
        <aside class="w-full lg:w-64 flex-shrink-0">
            <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-4 sticky top-24">
                @component('admin._component._menu.barra_lateral') @endcomponent
            </div>
        </aside>

        {{-- Conteúdo Principal --}}
        <main class="flex-1 min-w-0">
            @component('msg_feedback_session') @endcomponent

            {{-- Header da Seção --}}
            <div class="mb-6 flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div>
                    <h1 class="text-2xl font-bold text-slate-800 flex items-center gap-3">
                        Vincular Responsáveis
                        <span class="bg-emerald-100 text-emerald-700 text-sm font-bold px-3 py-1 rounded-full">
                            {{ $criancas->count() }} pendentes
                        </span>
                    </h1>
                    <p class="text-slate-500 text-sm">Crianças cadastradas que ainda não possuem pai ou mãe vinculados no sistema.</p>
                </div>
            </div>

            {{-- Tabela de Vinculação --}}
            <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-slate-50 border-b border-slate-200">
                                <th class="px-6 py-4 text-xs font-semibold text-slate-500 uppercase tracking-wider">Criança</th>
                                <th class="px-6 py-4 text-xs font-semibold text-slate-500 uppercase tracking-wider text-center">Idade</th>
                                <th class="px-6 py-4 text-xs font-semibold text-slate-500 uppercase tracking-wider">Mãe</th>
                                <th class="px-6 py-4 text-xs font-semibold text-slate-500 uppercase tracking-wider">Pai</th>
                                <th class="px-6 py-4 text-xs font-semibold text-slate-500 uppercase tracking-wider text-right">Ações</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse ($criancas as $crianca)
                                <tr class="hover:bg-slate-50 transition-colors">
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-4">
                                            <div class="w-12 h-12 rounded-full overflow-hidden bg-slate-100 border-2 border-emerald-100 flex-shrink-0">
                                                @if($crianca->foto)
                                                    <img src="{{ asset('storage/' . $crianca->foto) }}" class="w-full h-full object-cover">
                                                @else
                                                    <div class="w-full h-full flex items-center justify-center text-emerald-300">
                                                        <ion-icon name="person" class="text-xl"></ion-icon>
                                                    </div>
                                                @endif
                                            </div>
                                            <div>
                                                <div class="font-bold text-slate-800">{{ $crianca->nome }}</div>
                                                <div class="text-[10px] text-slate-400 uppercase tracking-widest">{{ $crianca->sexo_enum }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 text-center">
                                        <span class="text-sm font-medium text-slate-600">{{ $crianca->idade }} anos</span>
                                    </td>
                                    <td class="px-6 py-4">
                                        @if($crianca->mae)
                                            <span class="text-sm text-slate-700 font-medium">{{ $crianca->mae->nome }}</span>
                                        @else
                                            <span class="inline-flex items-center gap-1 px-2 py-1 rounded-md text-[10px] font-bold bg-amber-50 text-amber-600 border border-amber-100 uppercase">
                                                <ion-icon name="alert-circle"></ion-icon> Ausente
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4">
                                        @if($crianca->pai)
                                            <span class="text-sm text-slate-700 font-medium">{{ $crianca->pai->nome }}</span>
                                        @else
                                            <span class="inline-flex items-center gap-1 px-2 py-1 rounded-md text-[10px] font-bold bg-amber-50 text-amber-600 border border-amber-100 uppercase">
                                                <ion-icon name="alert-circle"></ion-icon> Ausente
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 text-right">
                                        <div class="flex justify-end gap-2">
                                            <a title="Vincular Responsáveis" href="{{ route('admin.vincular-filhos.showVincularForm', $crianca) }}" 
                                               class="inline-flex items-center gap-1 px-3 py-1.5 bg-emerald-600 text-white text-xs font-bold rounded-lg hover:bg-emerald-700 transition-all shadow-sm shadow-emerald-100">
                                                <ion-icon name="link-outline"></ion-icon> Vincular
                                            </a>
                                            <a title="Visualizar" href="{{ route('admin.crianca.show', $crianca) }}" class="p-2 text-slate-400 hover:text-blue-600 hover:bg-blue-50 rounded-lg transition-all">
                                                <ion-icon name="eye-outline" class="text-xl"></ion-icon>
                                            </a>
                                            <a title="Editar Criança" href="{{ route('admin.crianca.edit', $crianca) }}" class="p-2 text-slate-400 hover:text-amber-600 hover:bg-amber-50 rounded-lg transition-all">
                                                <ion-icon name="create-outline" class="text-xl"></ion-icon>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-12 text-center">
                                        <div class="flex flex-col items-center gap-2">
                                            <ion-icon name="checkmark-done-circle" class="text-5xl text-emerald-200"></ion-icon>
                                            <p class="text-slate-400 italic">Parabéns! Todas as crianças possuem pais vinculados.</p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>
</div>
@endsection