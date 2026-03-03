@extends('layouts.simples')

@section('titulo', 'Classes de Alunos')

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
                        Classes de Alunos
                        <span class="bg-orange-100 text-orange-700 text-sm font-bold px-3 py-1 rounded-full">
                            {{ $classeAlunos->count() }}
                        </span>
                    </h1>
                    <p class="text-slate-500 text-sm">Gerenciamento de turmas e divisões por faixa etária.</p>
                </div>

                <a href="{{ route('admin.classe-aluno.create') }}"
                   class="inline-flex items-center justify-center gap-2 px-5 py-2.5 bg-orange-500 text-white font-semibold rounded-lg shadow-md shadow-orange-100 hover:bg-orange-600 transition-all">
                    <ion-icon name="add-circle-outline" class="text-xl"></ion-icon>
                    Nova Classe
                </a>
            </div>

            {{-- Tabela de Classes --}}
            <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-slate-50 border-b border-slate-200">
                                <th class="px-6 py-4 text-xs font-semibold text-slate-500 uppercase tracking-wider">Identificação</th>
                                <th class="px-6 py-4 text-xs font-semibold text-slate-500 uppercase tracking-wider">Igreja / Unidade</th>
                                <th class="px-6 py-4 text-xs font-semibold text-slate-500 uppercase tracking-wider text-center">Faixa Etária</th>
                                <th class="px-6 py-4 text-xs font-semibold text-slate-500 uppercase tracking-wider text-right">Ações</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse ($classeAlunos as $classe)
                                <tr class="hover:bg-slate-50 transition-colors">
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-4">
                                            {{-- Miniatura da Classe --}}
                                            <div class="w-12 h-12 rounded-lg overflow-hidden bg-orange-50 border border-orange-100 flex-shrink-0">
                                                @if($classe->foto)
                                                    <img src="{{ asset('storage/' . $classe->foto) }}" class="w-full h-full object-cover">
                                                @else
                                                    <div class="w-full h-full flex items-center justify-center text-orange-300">
                                                        <ion-icon name="school-outline" class="text-2xl"></ion-icon>
                                                    </div>
                                                @endif
                                            </div>
                                            <div class="font-bold text-slate-800">{{ $classe->nome }}</div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-2 text-sm text-slate-600">
                                            <ion-icon name="business-outline" class="text-slate-400"></ion-icon>
                                            {{ $classe->igreja->nome ?? 'Sede' }}
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 text-center">
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-slate-100 text-slate-700 border border-slate-200">
                                            {{ $classe->idade_min }} a {{ $classe->idade_max }} anos
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-right">
                                        <div class="flex justify-end gap-2">
                                            <a title="Editar" href="{{ route('admin.classe-aluno.edit', $classe) }}" class="p-2 text-slate-400 hover:text-amber-600 hover:bg-amber-50 rounded-lg transition-all">
                                                <ion-icon name="create-outline" class="text-xl"></ion-icon>
                                            </a>
                                            <form action="{{ route('admin.classe-aluno.destroy', $classe) }}" method="POST" class="inline">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="p-2 text-slate-400 hover:text-red-600 hover:bg-red-50 rounded-lg transition-all" onclick="return confirm('Excluir esta classe? Isso pode afetar os alunos vinculados.')">
                                                    <ion-icon name="trash-outline" class="text-xl"></ion-icon>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-6 py-12 text-center text-slate-400 italic">
                                        Nenhuma classe cadastrada.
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