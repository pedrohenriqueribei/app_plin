@extends('layouts.simples')

@section('titulo', 'Gestão de Crianças')

@section('conteudo')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-12">
    <div class="flex flex-col lg:flex-row gap-6">
        
        {{-- Barra Lateral --}}
        <aside class="w-full lg:w-64 flex-shrink-0">
            <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-4 sticky top-24">
                @component('admin._component._menu.barra_lateral') @endcomponent
            </div>
        </aside>

        {{-- Conteúdo Principal --}}
        <main class="flex-1 min-w-0">
            @component('msg_feedback_session') @endcomponent

            {{-- Header da Listagem --}}
            <div class="mb-6 flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div>
                    <h1 class="text-2xl font-bold text-slate-800 flex items-center gap-3">
                        Crianças Cadastradas
                        <span class="bg-sky-100 text-sky-700 text-sm font-bold px-3 py-1 rounded-full">
                            {{ $criancas->count() }}
                        </span>
                    </h1>
                    <p class="text-slate-500 text-sm">Gerencie as fichas e informações dos alunos.</p>
                </div>

                <a href="{{ route('admin.crianca.create') }}"
                   class="inline-flex items-center justify-center gap-2 px-5 py-2.5 bg-sky-600 text-white font-semibold rounded-lg shadow-md shadow-sky-100 hover:bg-sky-700 transition-all">
                    <ion-icon name="add-circle-outline" class="text-xl"></ion-icon>
                    Nova Criança
                </a>
            </div>

            {{-- Tabela Moderna --}}
            <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-slate-50 border-b border-slate-200">
                                <th class="px-6 py-4 text-xs font-semibold text-slate-500 uppercase tracking-wider">Foto</th>
                                <th class="px-6 py-4 text-xs font-semibold text-slate-500 uppercase tracking-wider">Nome</th>
                                <th class="px-6 py-4 text-xs font-semibold text-slate-500 uppercase tracking-wider">Info. Básica</th>
                                <th class="px-6 py-4 text-xs font-semibold text-slate-500 uppercase tracking-wider">Status</th>
                                <th class="px-6 py-4 text-xs font-semibold text-slate-500 uppercase tracking-wider">Saúde/PNE</th>
                                <th class="px-6 py-4 text-xs font-semibold text-slate-500 uppercase tracking-wider text-right">Ações</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse ($criancas as $crianca)
                                <tr class="hover:bg-slate-50 transition-colors">
                                    <td class="px-6 py-4">
                                        <div class="w-12 h-12 rounded-lg overflow-hidden bg-slate-100 border border-slate-200">
                                            @if($crianca->foto)
                                                <img src="{{ asset('storage/' . $crianca->foto) }}" class="w-full h-full object-cover">
                                            @else
                                                <div class="w-full h-full flex items-center justify-center text-slate-300">
                                                    <ion-icon name="person" size="small"></ion-icon>
                                                </div>
                                            @endif
                                        </div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <a href="{{ route('admin.crianca.show', $crianca) }}">
                                            <div class="text-sm font-bold text-slate-800">{{ $crianca->nome }}</div>
                                            <div class="text-xs text-slate-500">{{ $crianca->sexo_enum }}</div>
                                        </a>
                                    </td>
                                    <td class="px-6 py-4 text-sm text-slate-600">
                                        <div>{{ $crianca->dt_nascimento_formatado }}</div>
                                        <div class="font-medium">{{ $crianca->idade }} anos</div>
                                    </td>
                                    <td class="px-6 py-4">
                                        @if($crianca->membro)
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                                Membro
                                            </span>
                                        @else
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-slate-100 text-slate-600">
                                                Visitante
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="flex flex-col gap-1">
                                            @if($crianca->pne)
                                                <span class="text-[10px] font-bold uppercase text-orange-600 flex items-center gap-1">
                                                    <ion-icon name="medical"></ion-icon> PNE
                                                </span>
                                            @endif
                                            <span class="text-xs text-slate-500 truncate max-w-[150px]" title="{{ $crianca->alergias }}">
                                                {{ $crianca->alergias ?? 'Sem alergias' }}
                                            </span>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 text-right space-x-2">
                                        <div class="flex justify-end gap-2">
                                        
                                            <a href="{{ route('admin.crianca.edit', $crianca) }}" 
                                               class="p-2 text-slate-400 hover:text-amber-600 hover:bg-amber-50 rounded-lg transition-all" title="Editar">
                                                <ion-icon name="create-outline" class="text-xl"></ion-icon>
                                            </a>
                                            <form action="{{ route('admin.crianca.destroy', $crianca) }}" method="POST" class="inline">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="p-2 text-slate-400 hover:text-red-600 hover:bg-red-50 rounded-lg transition-all" 
                                                        onclick="return confirm('Excluir esta ficha?')" title="Excluir">
                                                    <ion-icon name="trash-outline" class="text-xl"></ion-icon>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-12 text-center">
                                        <div class="text-slate-400 mb-2 text-4xl">
                                            <ion-icon name="search-outline"></ion-icon>
                                        </div>
                                        <p class="text-slate-500">Nenhuma criança encontrada no sistema.</p>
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