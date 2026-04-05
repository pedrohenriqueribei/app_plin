@extends('layouts.admin')

@section('titulo', 'Gestão de Pastores')

@section('conteudo')
<main class="max-w-7xl mx-auto mt-12 mb-20 px-4 sm:px-6 lg:px-8">
    
    {{-- Header de Gestão --}}
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-12">
        <div>
            <nav class="flex mb-2" aria-label="Breadcrumb">
                <ol class="inline-flex items-center space-x-1 text-[10px] font-black text-gray-400 uppercase tracking-[0.2em]">
                    <li>Administração</li>
                    <li><svg class="w-3 h-3 mx-1" fill="currentColor" viewBox="0 0 20 20"><path d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z"></path></svg></li>
                    <li class="text-indigo-500">Corpo Pastoral</li>
                </ol>
            </nav>
            <h1 class="text-4xl font-black text-gray-900 tracking-tight flex items-center gap-4">
                Corpo Pastoral
                <span class="bg-indigo-50 text-indigo-600 text-xs font-black px-4 py-1.5 rounded-full border border-indigo-100 shadow-sm">
                    {{ $pastores->count() }} Registrados
                </span>
            </h1>
            <p class="text-gray-500 font-medium mt-2">Gerencie as lideranças espirituais e suas respectivas designações.</p>
        </div>

        <a href="{{ route('admin.pastor.create') }}"
           class="flex items-center gap-3 px-8 py-4 bg-gray-900 hover:bg-indigo-600 text-white rounded-2xl font-black text-xs uppercase tracking-[0.2em] transition-all duration-300 shadow-xl shadow-indigo-100 active:scale-95">
            <ion-icon name="add-circle" class="text-xl text-emerald-400"></ion-icon>
            Novo Pastor
        </a>
    </div>

    {{-- Tabela Estilizada --}}
    <div class="bg-white rounded-[2.5rem] shadow-xl shadow-gray-200/50 border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-50/50 border-b border-gray-100">
                        <th class="px-8 py-5 text-[10px] font-black text-gray-400 uppercase tracking-[0.2em]">Perfil do Ministro</th>
                        <th class="px-8 py-5 text-[10px] font-black text-gray-400 uppercase tracking-[0.2em]">Jurisdição / Localidade</th>
                        <th class="px-8 py-5 text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] text-right">Gestão</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse ($pastores as $pastor)
                        <tr class="group hover:bg-indigo-50/30 transition-all duration-300">
                            {{-- Coluna: Pastor --}}
                            <td class="px-8 py-6">
                                <div class="flex items-center gap-5">
                                    <div class="relative">
                                        <div class="w-14 h-14 rounded-2xl overflow-hidden shadow-md group-hover:shadow-indigo-200 transition-all">
                                            @if($pastor->foto)
                                                <img src="{{ asset('storage/' . $pastor->foto) }}" class="w-full h-full object-cover">
                                            @else
                                                <div class="w-full h-full bg-gray-100 flex items-center justify-center text-gray-300">
                                                    <ion-icon name="person" class="text-2xl"></ion-icon>
                                                </div>
                                            @endif
                                        </div>
                                        <div class="absolute -bottom-1 -right-1 w-4 h-4 bg-emerald-500 border-2 border-white rounded-full"></div>
                                    </div>
                                    <div>
                                        <div class="font-black text-gray-900 group-hover:text-indigo-600 transition-colors leading-tight">
                                            {{ $pastor->nome }}
                                        </div>
                                        <div class="text-[9px] text-gray-400 uppercase font-black tracking-widest mt-1 flex items-center gap-1">
                                            <span class="text-indigo-400">●</span> Ministro do Evangelho
                                        </div>
                                    </div>
                                </div>
                            </td>

                            {{-- Coluna: Igreja --}}
                            <td class="px-8 py-6">
                                <div class="inline-flex items-center gap-3 px-4 py-2 bg-gray-50 group-hover:bg-white rounded-xl border border-gray-100 transition-all">
                                    <ion-icon name="business-outline" class="text-indigo-400"></ion-icon>
                                    <span class="text-xs font-bold text-gray-600">{{ $pastor->igreja->nome }}</span>
                                </div>
                            </td>

                            {{-- Coluna: Ações --}}
                            <td class="px-8 py-6 text-right">
                                <div class="flex justify-end gap-2 opacity-40 group-hover:opacity-100 transition-opacity duration-300">
                                    <a href="{{ route('admin.pastor.show', $pastor->id) }}" 
                                       class="w-10 h-10 flex items-center justify-center bg-white text-gray-400 hover:text-indigo-600 rounded-xl shadow-sm border border-gray-100 hover:border-indigo-100 transition-all"
                                       title="Visualizar Detalhes">
                                        <ion-icon name="eye-outline" class="text-lg"></ion-icon>
                                    </a>
                                    
                                    <a href="{{ route('admin.pastor.edit', $pastor->id) }}" 
                                       class="w-10 h-10 flex items-center justify-center bg-white text-gray-400 hover:text-amber-500 rounded-xl shadow-sm border border-gray-100 hover:border-amber-100 transition-all"
                                       title="Editar Cadastro">
                                        <ion-icon name="create-outline" class="text-lg"></ion-icon>
                                    </a>

                                    <form action="{{ route('admin.pastor.destroy', $pastor->id) }}" method="POST" class="inline">
                                        @csrf @method('DELETE')
                                        <button type="submit" 
                                                class="w-10 h-10 flex items-center justify-center bg-white text-gray-400 hover:text-rose-500 rounded-xl shadow-sm border border-gray-100 hover:border-rose-100 transition-all" 
                                                onclick="return confirm('Tem certeza que deseja remover este registro pastoral?')">
                                            <ion-icon name="trash-outline" class="text-lg"></ion-icon>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="px-8 py-20 text-center">
                                <div class="flex flex-col items-center gap-4">
                                    <div class="w-16 h-16 bg-gray-50 rounded-full flex items-center justify-center text-gray-200 text-3xl">
                                        <ion-icon name="Search-outline"></ion-icon>
                                    </div>
                                    <p class="text-gray-400 font-bold uppercase tracking-widest text-xs italic">
                                        Nenhum pastor encontrado no sistema.
                                    </p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</main>
@endsection