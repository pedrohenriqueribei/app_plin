@extends('layouts.simples')

@section('titulo', 'Detalhes da Mãe')

@section('conteudo')
<div class="min-h-screen bg-slate-50 flex">
    
    @component('admin._component._menu.barra_lateral') @endcomponent
    
    <main class="flex-1 p-4 md:p-8 mt-16 md:mt-0 transition-all duration-300">
        
        <div class="max-w-5xl mx-auto space-y-6">
            @component('msg_feedback_session') @endcomponent

            <div class="bg-white rounded-[2.5rem] shadow-sm border border-slate-200 overflow-hidden">
                <div class="relative h-32 bg-gradient-to-r from-rose-100 to-rose-50"></div>
                
                <div class="px-8 pb-8">
                    <div class="relative flex flex-col md:flex-row items-end gap-6 -mt-16 mb-6">
                        <div class="relative flex-shrink-0">
                            <div class="w-40 h-40 rounded-[2rem] border-8 border-white shadow-xl overflow-hidden bg-slate-100">
                                @if($mae->foto)
                                    <img src="{{ asset('storage/' . $mae->foto) }}" alt="Foto da Mãe" class="w-full h-full object-cover">
                                @else
                                    <div class="w-full h-full flex items-center justify-center text-slate-300">
                                        <ion-icon name="person" class="text-6xl"></ion-icon>
                                    </div>
                                @endif
                            </div>
                            <div class="absolute bottom-2 right-2 w-6 h-6 bg-emerald-500 border-4 border-white rounded-full" title="Cadastro Ativo"></div>
                        </div>

                        <div class="flex-1 pb-2">
                            <span class="px-3 py-1 bg-rose-50 text-rose-600 text-[10px] font-black uppercase tracking-widest rounded-full">Responsável</span>
                            <h1 class="text-3xl font-black text-slate-800 tracking-tight mt-1">{{ $mae->nome }}</h1>
                            <div class="flex flex-wrap gap-4 mt-2">
                                <span class="flex items-center gap-1 text-xs font-bold text-slate-400">
                                    <ion-icon name="mail-outline"></ion-icon> {{ $mae->email ?? 'Sem e-mail' }}
                                </span>
                                <span class="flex items-center gap-1 text-xs font-bold text-slate-400">
                                    <ion-icon name="call-outline"></ion-icon> {{ $mae->telefone ?? 'Sem telefone' }}
                                </span>
                            </div>
                        </div>

                        <div class="flex gap-2 pb-2">
                            <a href="{{ route('admin.mae.edit', $mae) }}" class="flex items-center gap-2 px-6 py-3 bg-slate-900 text-white rounded-2xl font-black text-[10px] uppercase tracking-widest hover:bg-rose-600 transition-all shadow-lg shadow-slate-200">
                                <ion-icon name="create-outline" class="text-sm"></ion-icon> Editar Perfil
                            </a>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-8 pt-8 border-t border-slate-50">
                        <div class="md:col-span-2">
                            <h3 class="text-[11px] font-black uppercase text-slate-400 tracking-[0.2em] mb-4 flex items-center gap-2">
                                <ion-icon name="list-outline" class="text-rose-500"></ion-icon> Informações Gerais
                            </h3>
                            @include('perfil.mae._components.dados_pessoais', ['mae' => $mae])
                        </div>

                        @if($mae->endereco)
                        <div class="bg-slate-50 rounded-3xl p-6 border border-slate-100">
                            <h3 class="text-[11px] font-black uppercase text-slate-400 tracking-[0.2em] mb-4">📍 Endereço</h3>
                            <div class="space-y-3">
                                <div>
                                    <p class="text-[10px] text-slate-400 font-bold uppercase">Logradouro</p>
                                    <p class="text-sm font-bold text-slate-700 leading-tight">{{ $mae->endereco->logradouro }}, {{ $mae->endereco->numero }}</p>
                                </div>
                                @if($mae->endereco->complemento)
                                <div>
                                    <p class="text-[10px] text-slate-400 font-bold uppercase">Complemento</p>
                                    <p class="text-sm font-bold text-slate-700">{{ $mae->endereco->complemento }}</p>
                                </div>
                                @endif
                                <div class="grid grid-cols-2 gap-2">
                                    <div>
                                        <p class="text-[10px] text-slate-400 font-bold uppercase">Bairro</p>
                                        <p class="text-sm font-bold text-slate-700">{{ $mae->endereco->bairro }}</p>
                                    </div>
                                    <div>
                                        <p class="text-[10px] text-slate-400 font-bold uppercase">Cidade</p>
                                        <p class="text-sm font-bold text-slate-700">{{ $mae->endereco->cidade }}/{{ $mae->endereco->estado }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-[2.5rem] shadow-sm border border-slate-200 overflow-hidden">
                <div class="p-8 border-b border-slate-50 flex justify-between items-center">
                    <div>
                        <h2 class="text-xl font-black text-slate-800 tracking-tight">Filhos(as) Vinculados</h2>
                        <p class="text-xs text-slate-400 font-medium">Lista de dependentes cadastrados sob esta responsabilidade.</p>
                    </div>
                    <span class="px-4 py-1 bg-slate-100 text-slate-600 rounded-full text-[10px] font-black uppercase tracking-widest">
                        Total: {{ $filhos->count() }}
                    </span>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left">
                        <thead>
                            <tr class="bg-slate-50/50 text-[10px] font-black text-slate-400 uppercase tracking-widest border-b border-slate-50">
                                <th class="px-8 py-4">Dependente</th>
                                <th class="px-8 py-4">Gênero</th>
                                <th class="px-8 py-4">Idade</th>
                                <th class="px-8 py-4 text-right">Ações</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-50">
                            @forelse ($filhos as $filho)
                                <tr class="hover:bg-rose-50/30 transition-colors group">
                                    <td class="px-8 py-4">
                                        <a href="{{ route('admin.crianca.show', $filho->id) }}">
                                            <div class="flex items-center gap-4">
                                                @if($filho->foto)
                                                    <img src="{{ asset('storage/' . $filho->foto) }}" class="w-12 h-12 rounded-2xl object-cover shadow-sm group-hover:scale-105 transition-transform">
                                                @else
                                                    <div class="w-12 h-12 rounded-2xl bg-slate-100 flex items-center justify-center text-slate-400">
                                                        <ion-icon name="happy-outline"></ion-icon>
                                                    </div>
                                                @endif
                                                <div>
                                                    <p class="font-black text-slate-700 text-sm">{{ $filho->nome }}</p>
                                                    <p class="text-[10px] text-rose-400 font-bold uppercase tracking-tight">Ver ficha completa</p>
                                                </div>
                                            </div>
                                        </a>
                                    </td>
                                    <td class="px-8 py-4 font-bold text-slate-500 text-xs">{{ $filho->sexo_enum }}</td>
                                    <td class="px-8 py-4">
                                        <span class="px-3 py-1 bg-slate-100 text-slate-600 rounded-lg text-xs font-black">
                                            {{ $filho->idade }} anos
                                        </span>
                                    </td>
                                    <td class="px-8 py-4 text-right">
                                        <div class="flex justify-end gap-2">
                                            
                                            <a href="{{ route('admin.crianca.edit', $filho->id) }}" class="p-2 text-slate-400 hover:text-amber-500 transition-colors" title="Editar">
                                                <ion-icon name="create-outline" size="small"></ion-icon>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-8 py-12 text-center text-slate-400 italic text-sm">Nenhuma criança vinculada a este perfil.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="flex justify-center pb-12">
                <a href="{{ route('admin.mae.index') }}" class="flex items-center gap-2 text-slate-400 hover:text-slate-600 font-black text-[10px] uppercase tracking-[0.2em] transition-all">
                    <ion-icon name="arrow-back-outline"></ion-icon> Voltar para a listagem
                </a>
            </div>
        </div>
    </main>
</div>
@endsection