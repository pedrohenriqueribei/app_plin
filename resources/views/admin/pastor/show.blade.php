@extends('layouts.admin')

@section('titulo', 'Perfil do Pastor')

@section('conteudo')

<main class="max-w-5xl mx-auto mt-12 mb-20 px-4">
    
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-10">
        <div>
            <nav class="flex mb-2" aria-label="Breadcrumb">
                <ol class="inline-flex items-center space-x-1 text-[10px] font-black text-gray-400 uppercase tracking-[0.2em]">
                    <li>Administração</li>
                    <li><svg class="w-3 h-3 mx-1" fill="currentColor" viewBox="0 0 20 20"><path d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z"></path></svg></li>
                    <li>Pastores</li>
                    <li><svg class="w-3 h-3 mx-1" fill="currentColor" viewBox="0 0 20 20"><path d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z"></path></svg></li>
                    <li class="text-indigo-500">Visualizar Perfil</li>
                </ol>
            </nav>
            <h1 class="text-4xl font-black text-gray-900 tracking-tight">Detalhes do Ministro</h1>
        </div>

        <div class="flex items-center gap-3">
            <a href="{{ route('admin.pastor.index') }}" 
               class="px-6 py-3 bg-white hover:bg-gray-50 text-gray-400 rounded-2xl font-bold text-[10px] uppercase tracking-widest transition-all border border-gray-100 shadow-sm flex items-center gap-2">
                <ion-icon name="arrow-back-outline" class="text-lg"></ion-icon> Voltar
            </a>
            <a href="{{ route('admin.pastor.edit', ['pastor' => $pastor->id]) }}" 
               class="px-6 py-3 bg-indigo-600 hover:bg-indigo-700 text-white rounded-2xl font-bold text-[10px] uppercase tracking-widest transition-all shadow-lg shadow-indigo-100 flex items-center gap-2">
                <ion-icon name="create-outline" class="text-lg"></ion-icon> Editar Perfil
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        
        <div class="lg:col-span-1 space-y-6">
            <div class="bg-white p-8 rounded-[2.5rem] shadow-xl shadow-gray-200/50 border border-gray-100 text-center">
                <div class="relative inline-block mb-6">
                    <div class="w-40 h-40 rounded-[3rem] overflow-hidden border-4 border-white shadow-2xl mx-auto">
                        @if($pastor->foto)
                            <img src="{{ asset('storage/' . $pastor->foto) }}" class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full bg-gray-50 flex items-center justify-center text-gray-200 text-6xl">
                                <ion-icon name="person"></ion-icon>
                            </div>
                        @endif
                    </div>
                    <div class="absolute -bottom-2 right-4 bg-emerald-500 text-white px-4 py-1 rounded-full text-[9px] font-black uppercase tracking-widest shadow-lg border-2 border-white">
                        Ativo
                    </div>
                </div>

                <h2 class="text-2xl font-black text-gray-900 leading-tight">{{ $pastor->nome }}</h2>
                <p class="text-[10px] font-black text-indigo-500 uppercase tracking-[0.2em] mt-2 italic">Ministro do Evangelho</p>
                
                <div class="mt-8 pt-8 border-t border-gray-50 flex flex-col gap-4">
                    <div class="flex items-center gap-3 text-left">
                        <div class="w-10 h-10 bg-gray-50 rounded-xl flex items-center justify-center text-gray-400 text-lg">
                            <ion-icon name="call-outline"></ion-icon>
                        </div>
                        <div>
                            <p class="text-[9px] font-black text-gray-400 uppercase tracking-tighter leading-none">Contato Direto</p>
                            <p class="text-sm font-bold text-gray-700 leading-tight">{{ $pastor->telefone }}</p>
                        </div>
                    </div>
                    
                    <div class="flex items-center gap-3 text-left">
                        <div class="w-10 h-10 bg-gray-50 rounded-xl flex items-center justify-center text-gray-400 text-lg">
                            <ion-icon name="mail-outline"></ion-icon>
                        </div>
                        <div class="overflow-hidden">
                            <p class="text-[9px] font-black text-gray-400 uppercase tracking-tighter leading-none">E-mail</p>
                            <p class="text-xs font-bold text-gray-700 truncate">{{ $pastor->email }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="lg:col-span-2 space-y-8">
            
            <div class="bg-white p-10 rounded-[2.5rem] shadow-xl shadow-gray-200/50 border border-gray-100 relative overflow-hidden">
                <div class="absolute top-0 right-0 p-10 opacity-[0.03] pointer-events-none">
                    <ion-icon name="document-text" class="text-[12rem]"></ion-icon>
                </div>

                <h3 class="text-xxs font-black uppercase text-gray-400 tracking-[0.3em] mb-10 flex items-center gap-2">
                    <span class="w-8 h-[2px] bg-indigo-500"></span> Ficha Cadastral
                </h3>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-y-10 gap-x-8">
                    <div>
                        <p class="text-[10px] font-black text-gray-300 uppercase tracking-widest mb-1">Documento CPF</p>
                        <p class="text-md font-bold text-gray-700">{{ $pastor->cpf }}</p>
                    </div>
                    <div>
                        <p class="text-[10px] font-black text-gray-300 uppercase tracking-widest mb-1">Nascimento</p>
                        <p class="text-md font-bold text-gray-700">{{ $pastor->dt_nascimento_formatado }}</p>
                    </div>
                    <div>
                        <p class="text-[10px] font-black text-gray-300 uppercase tracking-widest mb-1">Estado Civil</p>
                        <p class="text-md font-bold text-gray-700">{{ $pastor->estado_civil_enum }}</p>
                    </div>
                    <div>
                        <p class="text-[10px] font-black text-gray-300 uppercase tracking-widest mb-1">Gênero</p>
                        <p class="text-md font-bold text-gray-700">{{ $pastor->sexo_enum }}</p>
                    </div>
                </div>
            </div>

            <div class="bg-slate-900 p-10 rounded-[2.5rem] shadow-2xl shadow-indigo-100 text-white relative overflow-hidden">
                <div class="absolute top-0 right-0 p-10 opacity-10 pointer-events-none text-white text-9xl">
                    <ion-icon name="business"></ion-icon>
                </div>

                <h3 class="text-xxs font-black uppercase text-emerald-400 tracking-[0.3em] mb-10 flex items-center gap-2">
                    <span class="w-8 h-[2px] bg-emerald-400"></span> Designação Ministerial
                </h3>

                <div class="space-y-8">
                    <div class="flex items-start gap-4">
                        <div class="w-12 h-12 bg-white/10 rounded-2xl flex items-center justify-center text-2xl text-white">
                            <ion-icon name="home"></ion-icon>
                        </div>
                        <div>
                            <p class="text-[10px] font-black text-slate-500 uppercase tracking-widest">Igreja sob Jurisdição</p>
                            <p class="text-xl font-black text-white">{{ $pastor->igreja->nome ?? 'Não vinculada' }}</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8 pt-4">
                        <div class="p-6 bg-white/5 rounded-3xl border border-white/5">
                            <p class="text-[9px] font-black text-slate-500 uppercase tracking-widest mb-1">Data de Posse</p>
                            <p class="text-md font-bold text-emerald-400">
                                {{ $pastor->dt_entrada ? $pastor->dt_entrada_formatado : 'Não informado' }}
                            </p>
                        </div>
                        <div class="p-6 bg-white/5 rounded-3xl border border-white/5">
                            <p class="text-[9px] font-black text-slate-500 uppercase tracking-widest mb-1">Status no Sistema</p>
                            <p class="text-md font-bold text-white uppercase tracking-tighter">Credencial Ativa</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

@endsection