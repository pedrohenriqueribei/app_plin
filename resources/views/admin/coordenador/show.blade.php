@extends('layouts.admin')

@section('titulo', 'Perfil do Coordenador')

@section('conteudo')
<div class="min-h-screen bg-slate-50 flex">
    
    
    
    <main class="flex-1 p-4 md:p-8 mt-16 md:mt-0 transition-all duration-300">
        
        <div class="max-w-5xl mx-auto space-y-6">
            

            <div class="bg-white rounded-[2.5rem] shadow-sm border border-slate-200 overflow-hidden">
                <div class="relative h-40 bg-gradient-to-r from-green-700 to-green-400">
                    <div class="absolute inset-0 opacity-10" style="background-image: url('https://www.transparenttextures.com/patterns/cubes.png');"></div>
                </div>
                
                <div class="px-8 pb-8">
                    <div class="relative flex flex-col md:flex-row items-end gap-6 -mt-20 mb-8">
                        <div class="relative">
                            <div class="w-44 h-44 rounded-[2.5rem] border-8 border-white shadow-2xl overflow-hidden bg-slate-100">
                                @if($coordenador->foto)
                                    <img src="{{ asset('storage/' . $coordenador->foto) }}" alt="Foto" class="w-full h-full object-cover">
                                @else
                                    <div class="w-full h-full flex items-center justify-center text-slate-300 bg-slate-50">
                                        <ion-icon name="person" class="text-7xl"></ion-icon>
                                    </div>
                                @endif
                            </div>
                            <div class="absolute -bottom-2 -right-2 w-10 h-10 bg-white rounded-2xl shadow-lg flex items-center justify-center text-green-600 border border-slate-100">
                                <ion-icon name="shield-checkmark" size="small"></ion-icon>
                            </div>
                        </div>

                        <div class="flex-1 pb-2 text-center md:text-left">
                            <div class="flex flex-col md:flex-row md:items-center gap-2 mb-1">
                                <h1 class="text-3xl font-black text-slate-800 tracking-tight">{{ $coordenador->nome }}</h1>
                                <span class="w-fit mx-auto md:mx-0 px-3 py-1 bg-green-50 text-green-600 text-xxs font-black uppercase tracking-widest rounded-full border border-green-100">
                                    {{ $coordenador->funcao }}
                                </span>
                            </div>
                            <p class="text-slate-500 font-bold text-sm flex items-center justify-center md:justify-start gap-2">
                                <ion-icon name="business-outline" class="text-green-400"></ion-icon>
                                {{ $coordenador->igreja->nome ?? 'Igreja não vinculada' }}
                            </p>
                        </div>

                        <div class="flex gap-3 pb-2 w-full md:w-auto">
                            <a href="{{ route('admin.coordenador.edit', $coordenador) }}" 
                               class="flex-1 md:flex-none flex items-center justify-center gap-2 px-6 py-4 bg-slate-900 text-white rounded-2xl font-black text-xxs uppercase tracking-widest hover:bg-green-600 transition-all shadow-xl shadow-slate-200">
                                <ion-icon name="create-outline" class="text-lg"></ion-icon> Editar
                            </a>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-8 pt-8 border-t border-slate-50">
                        
                        <div class="md:col-span-2 space-y-6">
                            <h3 class="text-xxs font-black uppercase text-slate-400 tracking-[0.2em] flex items-center gap-2">
                                <ion-icon name="finger-print-outline" class="text-green-500 text-base"></ion-icon>
                                Identificação e Contato
                            </h3>
                            
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-y-6 gap-x-4">
                                <div>
                                    <p class="text-xxs text-slate-400 font-black uppercase tracking-tighter">CPF</p>
                                    <p class="text-sm font-bold text-slate-700">{{ $coordenador->cpf }}</p>
                                </div>
                                <div>
                                    <p class="text-xxs text-slate-400 font-black uppercase tracking-tighter">E-mail Profissional</p>
                                    <p class="text-sm font-bold text-slate-700 underline decoration-green-200">{{ $coordenador->email }}</p>
                                </div>
                                <div>
                                    <p class="text-xxs text-slate-400 font-black uppercase tracking-tighter">Telefone / WhatsApp</p>
                                    <p class="text-sm font-bold text-slate-700">{{ $coordenador->telefone }}</p>
                                </div>
                                <div>
                                    <p class="text-xxs text-slate-400 font-black uppercase tracking-tighter">Data de Nascimento</p>
                                    <p class="text-sm font-bold text-slate-700">{{ $coordenador->dt_nascimento_formatado }}</p>
                                </div>
                                <div>
                                    <p class="text-xxs text-slate-400 font-black uppercase tracking-tighter">Estado Civil</p>
                                    <p class="text-sm font-bold text-slate-700">{{ $coordenador->estado_civil_enum }}</p>
                                </div>
                                <div>
                                    <p class="text-xxs text-slate-400 font-black uppercase tracking-tighter">Sexo</p>
                                    <p class="text-sm font-bold text-slate-700">{{ $coordenador->sexo_enum }}</p>
                                </div>
                            </div>
                        </div>

                        @if($coordenador->endereco)
                        <div class="bg-green-50/30 rounded-[2rem] p-6 border border-green-100/50 relative overflow-hidden">
                            <ion-icon name="location-outline" class="absolute -right-4 -bottom-4 text-8xl text-green-500/10"></ion-icon>
                            
                            <h3 class="text-xxs font-black uppercase text-green-400 tracking-widest mb-6">📍 Localização</h3>
                            <div class="space-y-4 relative z-10">
                                <div>
                                    <p class="text-xxs text-green-300 font-black uppercase">Residência</p>
                                    <p class="text-sm font-bold text-slate-700 leading-tight">
                                        {{ $coordenador->endereco->logradouro }}, {{ $coordenador->endereco->numero }}
                                    </p>
                                    <p class="text-xs font-medium text-slate-500">{{ $coordenador->endereco->complemento }}</p>
                                </div>
                                <div class="grid grid-cols-2 gap-2">
                                    <div>
                                        <p class="text-xxs text-green-300 font-black uppercase">Bairro</p>
                                        <p class="text-sm font-bold text-slate-700">{{ $coordenador->endereco->bairro }}</p>
                                    </div>
                                    <div>
                                        <p class="text-xxs text-green-300 font-black uppercase">Cidade</p>
                                        <p class="text-sm font-bold text-slate-700">{{ $coordenador->endereco->cidade }}/{{ $coordenador->endereco->estado }}</p>
                                    </div>
                                </div>
                                <div>
                                    <p class="text-xxs text-green-300 font-black uppercase">CEP</p>
                                    <p class="text-sm font-bold text-slate-700">{{ $coordenador->endereco->cep }}</p>
                                </div>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>

            <div class="flex justify-center pb-10">
                <a href="{{ route('admin.coordenador.index') }}" 
                   class="flex items-center gap-2 text-slate-400 hover:text-green-600 font-black text-xxs uppercase tracking-[0.2em] transition-all group">
                    <ion-icon name="arrow-back-outline" class="group-hover:-translate-x-1 transition-transform"></ion-icon> 
                    Listagem de Coordenadores
                </a>
            </div>
        </div>
    </main>
</div>
@endsection