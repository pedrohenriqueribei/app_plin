@extends('perfil.layouts.base')

@section('titulo', 'Detalhes da Turma')

@section('conteudo')
<div class="max-w-6xl mx-auto mt-12 mb-12 px-4 sm:px-6">
    
    @component('msg_feedback_session')
    @endcomponent

    <div class="flex flex-col md:flex-row items-start md:items-center justify-between mb-10 gap-6">
        <div>
            <nav class="flex mb-2" aria-label="Breadcrumb">
                <ol class="flex items-center space-x-2 text-xs font-semibold uppercase tracking-wider text-gray-400">
                    <li>Turmas</li>
                    <li><svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z"/></svg></li>
                    <li class="text-green-600">Detalhes</li>
                </ol>
            </nav>
            <h1 class="text-4xl font-black text-gray-900 tracking-tight">
                {{ $classeAluno->nome }}
            </h1>
        </div>
        
        <a href="{{ route('perfil.coordenador.show', ['coordenador' => auth()->guard('coordenador')->user()->id]) }}" 
           class="inline-flex items-center px-5 py-2.5 bg-white border border-gray-200 rounded-xl shadow-sm text-sm font-bold text-gray-600 hover:text-green-600 hover:border-green-200 transition-all duration-300 group">
            <svg class="w-5 h-5 mr-2 transform group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            Voltar ao Painel
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        
        <div class="lg:col-span-4 space-y-6">
            <div class="bg-white rounded-3xl shadow-xl shadow-gray-200/50 border border-gray-100 overflow-hidden">
                <div class="relative aspect-[4/3] w-full bg-gray-100">
                    @if($classeAluno->foto)
                        <img src="{{ asset('storage/' . $classeAluno->foto) }}" alt="Foto da classe" class="w-full h-full object-cover">
                    @else
                        <div class="flex flex-col items-center justify-center h-full text-gray-300 bg-gradient-to-br from-gray-50 to-gray-100">
                            <svg class="w-20 h-20 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            <span class="text-xs font-medium uppercase tracking-widest">Sem Imagem</span>
                        </div>
                    @endif
                </div>
                <div class="p-8">
                    <div class="mb-6">
                        <label class="block text-[10px] font-black text-green-600 uppercase tracking-[0.2em] mb-1">Igreja Sede / Congregação</label>
                        <p class="text-xl font-bold text-gray-800">{{ $classeAluno->igreja->nome }}</p>
                    </div>
                    
                    <div>
                        <label class="block text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] mb-2">Sobre a Turma</label>
                        <p class="text-gray-600 leading-relaxed text-sm antialiased">
                            {{ $classeAluno->descricao ?? 'Nenhuma descrição detalhada fornecida para esta classe.' }}
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <div class="lg:col-span-8 space-y-8">
            
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                <div class="bg-green-300 p-5 rounded-2xl border border-green-100/50 flex flex-col items-center justify-center">
                    <span class="text-3xl font-black text-green-700 leading-none">{{ $classeAluno->idade_min }}</span>
                    <span class="mt-2 text-[10px] font-bold text-green-800 uppercase">Idade Mín.</span>
                </div>
                <div class="bg-green-300 p-5 rounded-2xl border border-green-100/50 flex flex-col items-center justify-center">
                    <span class="text-3xl font-black text-green-700 leading-none">{{ $classeAluno->idade_max }}</span>
                    <span class="mt-2 text-[10px] font-bold text-green-800 uppercase">Idade Máx.</span>
                </div>
                <div class="bg-blue-300 p-5 rounded-2xl border border-blue-100/50 flex flex-col items-center justify-center">
                    <span class="text-3xl font-black text-blue-700 leading-none">{{ $classeAluno->capacidade_min }}</span>
                    <span class="mt-2 text-[10px] font-bold text-blue-600/70 uppercase">Cap. Mín.</span>
                </div>
                <div class="bg-blue-300 p-5 rounded-2xl border border-blue-100/50 flex flex-col items-center justify-center">
                    <span class="text-3xl font-black text-blue-700 leading-none">{{ $classeAluno->capacidade_max }}</span>
                    <span class="mt-2 text-[10px] font-bold text-blue-600/70 uppercase">Cap. Máx.</span>
                </div>
            </div>

            <div class="bg-white rounded-3xl shadow-xl shadow-gray-200/50 border border-gray-100 overflow-hidden">
                <div class="px-8 py-6 border-b border-gray-50 bg-gray-50/30 flex justify-between items-center">
                    <div>
                        <h3 class="font-black text-gray-800 text-lg uppercase tracking-tight">Professores</h3>
                        <p class="text-xs text-gray-400 font-medium">Liderança e ensino desta classe</p>
                    </div>
                    <span class="bg-white shadow-sm border border-green-100 text-green-600 text-xs font-black px-4 py-2 rounded-xl uppercase tracking-wider">
                        {{ count($professores) }} Professor(es)
                    </span>
                </div>
                
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="text-[11px] font-bold text-gray-400 uppercase bg-gray-50/50">
                                <th class="px-8 py-4">Nome do Educador</th>
                                <th class="px-8 py-4 text-right">Ações Rápidas</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50">
                            @forelse($professores as $professor)
                                <tr class="hover:bg-green-50/30 transition-all duration-200 group">
                                    <td class="px-8 py-5">
                                        <div class="flex items-center">
                                            <div class="relative">
                                                @if($professor->foto)
                                                    <img src="{{ asset('storage/' . $professor->foto) }}" class="w-12 h-12 rounded-2xl object-cover shadow-sm ring-2 ring-white group-hover:ring-green-100 transition-all">
                                                @else
                                                    <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-green-100 to-green-200 flex items-center justify-center text-green-700 font-black text-lg shadow-sm ring-2 ring-white">
                                                        {{ substr($professor->nome, 0, 1) }}
                                                    </div>
                                                @endif
                                                <div class="absolute -bottom-1 -right-1 w-4 h-4 bg-green-500 border-2 border-white rounded-full"></div>
                                            </div>
                                            <div class="ml-4">
                                                <span class="block font-bold text-gray-800 group-hover:text-green-700 transition-colors">
                                                    {{ $professor->nome }}
                                                </span>
                                                <span class="text-[10px] text-gray-400 font-bold uppercase tracking-tighter italic">Professor Ativo</span>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-8 py-5 text-right">
                                        <a href="{{ route('perfil.coordenador.professor.show',['coordenador' => auth()->guard('coordenador')->user(), $professor]) }}" 
                                           class="inline-flex items-center text-xs font-black text-green-600 hover:text-white hover:bg-green-600 border border-green-200 px-4 py-2 rounded-xl transition-all duration-300">
                                            Ver Perfil Completo
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="2" class="px-8 py-16 text-center">
                                        <div class="flex flex-col items-center opacity-40">
                                            <svg class="w-12 h-12 mb-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                                            <p class="text-gray-500 italic font-medium">Nenhum professor vinculado no momento.</p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection