@extends('layouts.simples')

@section('titulo', 'Gestão de Pastores')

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
                        Corpo Pastoral
                        <span class="bg-violet-100 text-violet-700 text-sm font-bold px-3 py-1 rounded-full">
                            {{ $pastores->count() }}
                        </span>
                    </h1>
                    <p class="text-slate-500 text-sm">Registro de lideranças espirituais das igrejas e congregações.</p>
                </div>

                <a href="{{ route('admin.pastor.create') }}"
                   class="inline-flex items-center justify-center gap-2 px-5 py-2.5 bg-violet-600 text-white font-semibold rounded-lg shadow-md shadow-violet-100 hover:bg-violet-700 transition-all">
                    <ion-icon name="add-circle-outline" class="text-xl"></ion-icon>
                    Cadastrar Pastor
                </a>
            </div>

            {{-- Tabela de Pastores --}}
            <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-slate-50 border-b border-slate-200">
                                <th class="px-6 py-4 text-xs font-semibold text-slate-500 uppercase tracking-wider">Pastor</th>
                                <th class="px-6 py-4 text-xs font-semibold text-slate-500 uppercase tracking-wider">Jurisdição / Igreja</th>
                                <th class="px-6 py-4 text-xs font-semibold text-slate-500 uppercase tracking-wider text-right">Ações</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse ($pastores as $pastor)
                                <tr class="hover:bg-slate-50 transition-colors">
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-4">
                                            {{-- Avatar com borda Violeta --}}
                                            <div class="w-12 h-12 rounded-full overflow-hidden bg-slate-100 border-2 border-violet-100 flex-shrink-0">
                                                @if($pastor->foto)
                                                    <img src="{{ asset('storage/' . $pastor->foto) }}" class="w-full h-full object-cover">
                                                @else
                                                    <div class="w-full h-full flex items-center justify-center text-violet-300">
                                                        <ion-icon name="person" class="text-2xl"></ion-icon>
                                                    </div>
                                                @endif
                                            </div>
                                            <div>
                                                <div class="font-bold text-slate-800">{{ $pastor->nome }}</div>
                                                <div class="text-[10px] text-violet-500 uppercase font-semibold tracking-widest">Ministro do Evangelho</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-2 text-slate-600 text-sm">
                                            <ion-icon name="home-outline" class="text-slate-400 text-lg"></ion-icon>
                                            <span class="font-medium italic">{{ $pastor->igreja->nome }}</span>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 text-right">
                                        <div class="flex justify-end gap-2">
                                            <a href="{{ route('admin.pastor.show', $pastor->id) }}" class="p-2 text-slate-400 hover:text-violet-600 hover:bg-violet-50 rounded-lg transition-all">
                                                <ion-icon name="eye-outline" class="text-xl"></ion-icon>
                                            </a>
                                            <a href="{{ route('admin.pastor.edit', $pastor->id) }}" class="p-2 text-slate-400 hover:text-amber-600 hover:bg-amber-50 rounded-lg transition-all">
                                                <ion-icon name="create-outline" class="text-xl"></ion-icon>
                                            </a>
                                            <form action="{{ route('admin.pastor.destroy', $pastor->id) }}" method="POST" class="inline">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="p-2 text-slate-400 hover:text-red-600 hover:bg-red-50 rounded-lg transition-all" onclick="return confirm('Tem certeza que deseja remover este registro pastoral?')">
                                                    <ion-icon name="trash-outline" class="text-xl"></ion-icon>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="px-6 py-12 text-center text-slate-400 italic">
                                        Nenhum pastor cadastrado.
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