@extends('layouts.simples')

@section('titulo', 'Gestão de Professores')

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
                        Professores
                        <span class="bg-green-100 text-green-700 text-sm font-bold px-3 py-1 rounded-full">
                            {{ $professores->count() }}
                        </span>
                    </h1>
                    <p class="text-slate-500 text-sm">Corpo docente e colaboradores pedagógicos.</p>
                </div>

                <a href="{{ route('admin.professor.create') }}"
                   class="inline-flex items-center justify-center gap-2 px-5 py-2.5 bg-green-600 text-white font-semibold rounded-lg shadow-md shadow-green-100 hover:bg-green-700 transition-all">
                    <ion-icon name="add-circle-outline" class="text-xl"></ion-icon>
                    Cadastrar Professor
                </a>
            </div>

            {{-- Tabela de Professores --}}
            <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-slate-50 border-b border-slate-200">
                                <th class="px-6 py-4 text-xs font-semibold text-slate-500 uppercase tracking-wider">Perfil</th>
                                <th class="px-6 py-4 text-xs font-semibold text-slate-500 uppercase tracking-wider">Dados</th>
                                <th class="px-6 py-4 text-xs font-semibold text-slate-500 uppercase tracking-wider">Contato</th>
                                <th class="px-6 py-4 text-xs font-semibold text-slate-500 uppercase tracking-wider text-right">Ações</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse ($professores as $professor)
                                <tr class="hover:bg-slate-50 transition-colors">
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-4">
                                            <div class="w-12 h-12 rounded-full overflow-hidden bg-slate-100 border-2 border-green-100 flex-shrink-0">
                                                @if($professor->foto)
                                                    <img src="{{ asset('storage/' . $professor->foto) }}" class="w-full h-full object-cover">
                                                @else
                                                    <div class="w-full h-full flex items-center justify-center text-green-300">
                                                        <ion-icon name="school" class="text-2xl"></ion-icon>
                                                    </div>
                                                @endif
                                            </div>
                                            <div class="font-bold text-slate-800">{{ $professor->nome }}</div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 text-sm">
                                        <div class="text-slate-600">Nasc: {{ $professor->dt_nascimento_formatado }}</div>
                                        <div class="text-xs text-slate-400 uppercase tracking-wider">{{ $professor->estado_civil_enum }}</div>
                                    </td>
                                    <td class="px-6 py-4 text-sm text-slate-600">
                                        <div class="flex items-center gap-1">
                                            <ion-icon name="call-outline" class="text-green-500"></ion-icon>
                                            {{ $professor->telefone }}
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 text-right">
                                        <div class="flex justify-end gap-2">
                                            <a href="{{ route('admin.professor.show', $professor) }}" class="p-2 text-slate-400 hover:text-green-600 hover:bg-green-50 rounded-lg transition-all">
                                                <ion-icon name="eye-outline" class="text-xl"></ion-icon>
                                            </a>
                                            <a href="{{ route('admin.professor.edit', $professor) }}" class="p-2 text-slate-400 hover:text-amber-600 hover:bg-amber-50 rounded-lg transition-all">
                                                <ion-icon name="create-outline" class="text-xl"></ion-icon>
                                            </a>
                                            <form action="{{ route('admin.professor.destroy', $professor) }}" method="POST" class="inline">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="p-2 text-slate-400 hover:text-red-600 hover:bg-red-50 rounded-lg transition-all" onclick="return confirm('Excluir este professor?')">
                                                    <ion-icon name="trash-outline" class="text-xl"></ion-icon>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-6 py-12 text-center text-slate-400 italic">
                                        Nenhum professor cadastrado no momento.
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