@extends('layouts.admin')

@section('titulo', 'Perfil da Igreja')

@section('conteudo')
<div class="min-h-screen bg-slate-50 flex">
    
    
    
    <main class="flex-1 p-4 md:p-8 mt-16 md:mt-0 transition-all duration-300">
        
        <div class="max-w-6xl mx-auto space-y-8">
            

            <div class="bg-white rounded-[3rem] shadow-sm border border-slate-200 overflow-hidden">
                
                <div class="h-44 bg-gradient-to-r from-slate-900 via-slate-800 to-sky-900 relative">
                    <div class="absolute -bottom-16 left-1/2 md:left-12 transform -translate-x-1/2 md:translate-x-0">
                        <div class="w-40 h-40 rounded-[2.5rem] bg-white shadow-2xl border-8 border-white overflow-hidden flex items-center justify-center">
                            @if($igreja->logo)
                                <img src="{{ asset('storage/' . $igreja->logo) }}" alt="Logo" class="w-full h-full object-contain p-2">
                            @else
                                <ion-icon name="business" class="text-slate-200 text-6xl"></ion-icon>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="pt-20 pb-10 px-8 md:px-12">
                    <div class="flex flex-col md:flex-row justify-between items-start gap-6">
                        <div>
                            <div class="flex items-center gap-3 mb-2">
                                <h1 class="text-4xl font-black text-slate-800 tracking-tighter">{{ $igreja->nome }}</h1>
                                <span class="px-3 py-1 {{ $igreja->ativo ? 'bg-emerald-100 text-emerald-600' : 'bg-rose-100 text-rose-600' }} text-[10px] font-black uppercase tracking-widest rounded-full">
                                    {{ $igreja->ativo ? 'Ativa' : 'Inativa' }}
                                </span>
                            </div>
                            <p class="text-slate-400 font-medium flex items-center gap-2">
                                <ion-icon name="finger-print-outline"></ion-icon>
                                <span class="text-xs uppercase tracking-widest">CNPJ: {{ $igreja->cnpj }}</span>
                            </p>
                        </div>

                        <div class="flex gap-3 w-full md:w-auto">
                            <a href="{{ route('admin.igreja.edit', $igreja->id) }}" class="flex-1 md:flex-none px-6 py-3 bg-sky-600 text-white rounded-2xl font-black text-xxs uppercase tracking-widest hover:bg-slate-900 transition-all shadow-lg shadow-sky-100 flex items-center justify-center gap-2">
                                <ion-icon name="create-outline" class="text-lg"></ion-icon> Editar Unidade
                            </a>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-12 pt-8 border-t border-slate-100">
                        <div class="space-y-1">
                            <p class="text-xxs font-black text-slate-400 uppercase tracking-[0.2em]">Razão Social</p>
                            <p class="text-sm font-bold text-slate-700">{{ $igreja->razao_social }}</p>
                        </div>
                        <div class="space-y-1">
                            <p class="text-xxs font-black text-slate-400 uppercase tracking-[0.2em]">Contato</p>
                            <p class="text-sm font-bold text-slate-700">{{ $igreja->telefone }}</p>
                        </div>
                        <div class="space-y-1">
                            <p class="text-xxs font-black text-slate-400 uppercase tracking-[0.2em]">Tipo de Unidade</p>
                            <p class="text-sm font-bold text-sky-600 uppercase">{{ $igreja->tipo_formatado }}</p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- SEÇÃO: DEPARTAMENTO INFANTIL --}}
<section class="bg-white rounded-[2.5rem] p-8 shadow-sm border border-slate-200 overflow-hidden relative group">
    {{-- Detalhe Decorativo sutil no fundo --}}
    <div class="absolute -right-10 -top-10 w-40 h-40 bg-indigo-50 rounded-full blur-3xl opacity-50 group-hover:opacity-100 transition-opacity"></div>

    <div class="relative z-10">
        <h2 class="text-xxs font-black text-slate-400 uppercase tracking-[0.3em] mb-8 flex items-center gap-2">
            <ion-icon name="color-palette-outline" class="text-lg text-indigo-500"></ion-icon> 
            Departamento Infantil
        </h2>

        @if($igreja->departamentoInfantil)
            <div class="flex flex-col md:flex-row items-center gap-8">
                {{-- Logo do Departamento --}}
                <div class="w-32 h-32 rounded-[2rem] bg-slate-50 border-4 border-white shadow-xl overflow-hidden flex items-center justify-center p-2">
                    @if($igreja->departamentoInfantil->logo)
                        <img src="{{ asset('storage/' . $igreja->departamentoInfantil->logo) }}" alt="Logo Departamento" class="w-full h-full object-contain">
                    @else
                        <ion-icon name="happy-outline" class="text-slate-200 text-5xl"></ion-icon>
                    @endif
                </div>

                {{-- Informações --}}
                <div class="flex-1 text-center md:text-left space-y-2">
                    <p class="text-[10px] font-black text-indigo-500 uppercase tracking-[0.2em]">Departamento Infanitil</p>
                    <h3 class="text-3xl font-black text-slate-800 tracking-tighter">{{ $igreja->departamentoInfantil->nome }}</h3>
                    <p class="text-sm font-bold text-slate-500">{{ $igreja->departamentoInfantil->nome_completo }}</p>
                    
                    <div class="pt-4">
                        
                    </div>
                </div>
            </div>
        @else
            {{-- Estado Vazio: Caso não tenha departamento criado ainda --}}
            <div class="py-6 text-center border-2 border-dashed border-slate-100 rounded-[2rem]">
                <div class="w-16 h-16 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-4">
                    <ion-icon name="add-outline" class="text-2xl text-slate-300"></ion-icon>
                </div>
                <p class="text-xxs font-black text-slate-400 uppercase tracking-widest mb-4">Nenhum departamento infantil configurado</p>
                <a href="{{ route('admin.departamento.create', ['igreja' => $igreja->id]) }}" class="px-6 py-2 bg-indigo-50 text-indigo-600 rounded-xl text-[10px] font-black uppercase tracking-widest hover:bg-indigo-600 hover:text-white transition-all">
                    Configurar Agora
                </a>
            </div>
        @endif
    </div>
</section>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                
                <section class="bg-white rounded-[2.5rem] p-8 shadow-sm border border-slate-200">
                    <h2 class="text-xxs font-black text-slate-400 uppercase tracking-[0.3em] mb-6 flex items-center gap-2">
                        <ion-icon name="ribbon-outline" class="text-lg text-sky-500"></ion-icon> Corpo Pastoral
                    </h2>
                    <div class="space-y-4">
                        @forelse($igreja->pastores as $pastor)
                        <div class="flex items-center gap-4 p-3 rounded-2xl hover:bg-slate-50 transition-colors border border-transparent hover:border-slate-100">
                            <div class="w-14 h-14 rounded-xl overflow-hidden shadow-sm">
                                <img src="{{ $pastor->foto ? asset('storage/' . $pastor->foto) : 'https://ui-avatars.com/api/?name='.urlencode($pastor->nome).'&bg=sky&color=fff' }}" class="w-full h-full object-cover">
                            </div>
                            <div>
                                <p class="text-sm font-black text-slate-700 uppercase tracking-tight">{{ $pastor->nome }}</p>
                                <p class="text-[10px] font-bold text-sky-500 uppercase tracking-widest">Pastor Titular</p>
                            </div>
                        </div>
                        @empty
                            <p class="text-xxs font-bold text-slate-300 uppercase italic">Nenhum pastor vinculado</p>
                        @endforelse
                    </div>
                </section>

                <section class="bg-white rounded-[2.5rem] p-8 shadow-sm border border-slate-200">
                    <h2 class="text-xxs font-black text-slate-400 uppercase tracking-[0.3em] mb-6 flex items-center gap-2">
                        <ion-icon name="people-outline" class="text-lg text-indigo-500"></ion-icon> Coordenadores de Ensino
                    </h2>
                    <div class="flex flex-wrap gap-4">
                        @forelse($igreja->coordenadores as $coordenador)
                            <div class="flex flex-col items-center gap-2 group">
                                <div class="w-16 h-16 rounded-full overflow-hidden ring-4 ring-slate-50 group-hover:ring-indigo-100 transition-all">
                                    <img src="{{ $coordenador->foto ? asset('storage/' . $coordenador->foto) : 'https://ui-avatars.com/api/?name='.urlencode($coordenador->nome) }}" class="w-full h-full object-cover">
                                </div>
                                <p class="text-[10px] font-black text-slate-500 uppercase text-center w-20 leading-tight tracking-tighter">{{ $coordenador->nome }}</p>
                            </div>
                        @empty
                            <p class="text-xxs font-bold text-slate-300 uppercase italic">Nenhum coordenador</p>
                        @endforelse
                    </div>
                </section>
            </div>

            <div class="bg-slate-900 rounded-[3rem] p-10 text-white shadow-2xl">
                <div class="flex flex-col md:flex-row justify-between items-end mb-10 gap-4">
                    <div>
                        <h2 class="text-3xl font-black tracking-tighter">Classes & Professores</h2>
                        <p class="text-slate-400 text-xs font-bold uppercase tracking-[0.2em] mt-2">Visão geral do corpo docente e turmas</p>
                    </div>
                    <div class="px-4 py-2 bg-slate-800 rounded-xl border border-slate-700 text-xxs font-bold uppercase tracking-widest">
                        Total: {{ count($igreja->classeAlunos) }} Turmas
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @forelse($igreja->classeAlunos as $turma)
                        <div class="bg-slate-800/50 p-6 rounded-[2rem] border border-slate-700 hover:bg-slate-800 transition-all group">
                            <div class="flex items-start justify-between mb-4">
                                <div class="w-12 h-12 bg-sky-500 rounded-xl flex items-center justify-center text-2xl shadow-lg shadow-sky-500/20">
                                    <ion-icon name="school-outline"></ion-icon>
                                </div>
                            </div>
                            <h4 class="text-lg font-black text-white mb-1 group-hover:text-sky-400 transition-colors">{{ $turma->nome }}</h4>
                            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-[0.2em]">Ministério de Ensino</p>
                        </div>
                    @empty
                        <div class="col-span-full py-10 text-center opacity-30 italic font-bold">Nenhuma turma registrada para esta unidade.</div>
                    @endforelse
                </div>
            </div>

            @if($igreja->endereco)
            <div class="bg-white rounded-[2.5rem] p-10 shadow-sm border border-slate-200">
                <div class="flex items-start gap-8">
                    <div class="hidden md:flex w-24 h-24 bg-slate-50 rounded-3xl items-center justify-center text-4xl text-slate-300">
                        <ion-icon name="location-outline"></ion-icon>
                    </div>
                    <div class="flex-1">
                        <h3 class="text-xxs font-black text-sky-500 uppercase tracking-[0.4em] mb-4">Localização da Unidade</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                            <div>
                                <span class="block text-[10px] font-black text-slate-400 uppercase tracking-widest">Rua / Logradouro</span>
                                <span class="text-sm font-bold text-slate-700">{{ $igreja->endereco->logradouro }}, {{ $igreja->endereco->numero }}</span>
                            </div>
                            <div>
                                <span class="block text-[10px] font-black text-slate-400 uppercase tracking-widest">Bairro</span>
                                <span class="text-sm font-bold text-slate-700">{{ $igreja->endereco->bairro }}</span>
                            </div>
                            <div>
                                <span class="block text-[10px] font-black text-slate-400 uppercase tracking-widest">Cidade/UF</span>
                                <span class="text-sm font-bold text-slate-700">{{ $igreja->endereco->cidade }} - {{ $igreja->endereco->estado }}</span>
                            </div>
                            <div>
                                <span class="block text-[10px] font-black text-slate-400 uppercase tracking-widest">CEP</span>
                                <span class="text-sm font-bold text-slate-700">{{ $igreja->endereco->cep }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @endif

            <div class="flex justify-center pb-12">
                <a href="{{ route('admin.igreja.index') }}" class="text-xxs font-black text-slate-400 uppercase tracking-[0.5em] hover:text-slate-600 transition-all flex items-center gap-2 group">
                    <ion-icon name="chevron-back-outline" class="text-lg group-hover:-translate-x-2 transition-transform"></ion-icon>
                    Sair do perfil da unidade
                </a>
            </div>
        </div>

    </main>
</div>
@endsection