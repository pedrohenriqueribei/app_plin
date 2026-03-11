@extends('layouts.admin')

@section('titulo', 'Perfil do Professor')

@section('conteudo')
<div class="min-h-screen bg-slate-50 flex">
    
    
    
    <main class="flex-1 p-4 md:p-8 mt-16 md:mt-0 transition-all duration-300">
        
        <div class="max-w-5xl mx-auto space-y-6">
            

            <div class="bg-white rounded-[2.5rem] shadow-sm border border-slate-200 overflow-hidden">
                <div class="h-32 bg-gradient-to-r from-emerald-600 to-teal-500"></div>
                
                <div class="px-8 pb-8">
                    <div class="relative flex flex-col md:flex-row items-center md:items-end -mt-16 gap-6">
                        <div class="w-40 h-40 rounded-[2.5rem] border-8 border-white bg-slate-100 shadow-xl overflow-hidden">
                            @if($professor->foto)
                                <img src="{{ asset('storage/' . $professor->foto) }}" alt="Foto" class="w-full h-full object-cover">
                            @else
                                <div class="w-full h-full flex items-center justify-center bg-emerald-50 text-emerald-300 text-6xl">
                                    <ion-icon name="person"></ion-icon>
                                </div>
                            @endif
                        </div>

                        <div class="flex-1 text-center md:text-left pb-2">
                            <h1 class="text-3xl font-black text-slate-800 tracking-tighter">{{ $professor->nome }}</h1>
                            <p class="text-emerald-600 font-bold text-xs uppercase tracking-[0.2em] flex items-center justify-center md:justify-start gap-2">
                                <ion-icon name="business-outline"></ion-icon>
                                {{ $professor->igreja->nome }}
                            </p>
                        </div>

                        <div class="flex gap-3 pb-2">
                            <a href="{{ route('admin.professor.edit', $professor->id) }}" class="px-6 py-3 bg-slate-900 text-white rounded-2xl font-black text-xxs uppercase tracking-widest hover:bg-emerald-600 transition-all shadow-lg">
                                Editar Perfil
                            </a>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mt-10">
                        @php
                            $status = [
                                ['label' => 'Membro', 'val' => $professor->membro, 'icon' => 'people'],
                                ['label' => 'Batizado', 'val' => $professor->batizado, 'icon' => 'water'],
                                ['label' => 'Obreiro', 'val' => $professor->obreira, 'icon' => 'hammer'],
                                ['label' => 'Líder', 'val' => $professor->lider, 'icon' => 'star'],
                            ];
                        @endphp

                        @foreach($status as $item)
                        <div class="p-4 rounded-3xl border {{ $item['val'] ? 'border-emerald-100 bg-emerald-50/30' : 'border-slate-100 bg-slate-50/50' }} flex items-center gap-3">
                            <div class="text-xl {{ $item['val'] ? 'text-emerald-500' : 'text-slate-300' }}">
                                <ion-icon name="{{ $item['icon'] }}{{ $item['val'] ? '' : '-outline' }}"></ion-icon>
                            </div>
                            <div>
                                <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest leading-none mb-1">{{ $item['label'] }}</p>
                                <p class="text-xs font-bold {{ $item['val'] ? 'text-emerald-700' : 'text-slate-400' }}">
                                    {{ $item['val'] ? 'Confirmado' : 'Não' }}
                                </p>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <div class="lg:col-span-2 space-y-6">
                    <section class="bg-white rounded-[2rem] p-8 shadow-sm border border-slate-200">
                        <h3 class="text-xxs font-black text-slate-400 uppercase tracking-[0.3em] mb-6 flex items-center gap-2">
                            <ion-icon name="card-outline" class="text-lg text-emerald-500"></ion-icon> Dados Pessoais & Contato
                        </h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-y-6 gap-x-12">
                            <div class="group">
                                <span class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">CPF</span>
                                <span class="text-sm font-bold text-slate-700 tracking-wider">{{ $professor->cpf }}</span>
                            </div>
                            <div class="group">
                                <span class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">E-mail</span>
                                <span class="text-sm font-bold text-slate-700">{{ $professor->email }}</span>
                            </div>
                            <div class="group">
                                <span class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Telefone</span>
                                <span class="text-sm font-bold text-slate-700">{{ $professor->telefone }}</span>
                            </div>

                            <div>
                                <p class="text-gray-400 font-medium uppercase text-[10px]">Função em Sala</p>

                                @if($professor->apoio)
                                    <span class="inline-flex items-center gap-1 px-2 py-1 text-xs font-bold bg-yellow-100 text-yellow-700 rounded-lg">
                                        <ion-icon name="people-outline"></ion-icon>
                                        Professor de Apoio
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 px-2 py-1 text-xs font-bold bg-purple-100 text-purple-700 rounded-lg">
                                        <ion-icon name="school-outline"></ion-icon>
                                        Professor Titular
                                    </span>
                                @endif
                            </div>
                            <div class="group">
                                <span class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Estado Civil</span>
                                <span class="text-sm font-bold text-slate-700">{{ $professor->estado_civil_enum }}</span>
                            </div>
                            <div class="group">
                                <span class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Nascimento</span>
                                <span class="text-sm font-bold text-slate-700">{{ $professor->dt_nascimento_formatado }}</span>
                            </div>

                            <div class="group">
                                <span class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Sexo</span>
                                <span class="text-sm font-bold text-slate-700">{{ $professor->sexo_enum ?? 'Não informado' }}</span>
                            </div>
                        </div>
                    </section>

                    @if($professor->endereco)
                    <section class="bg-white rounded-[2rem] p-8 shadow-sm border border-slate-200">
                        <h3 class="text-xxs font-black text-slate-400 uppercase tracking-[0.3em] mb-6 flex items-center gap-2">
                            <ion-icon name="map-outline" class="text-lg text-emerald-500"></ion-icon> Endereço Residencial
                        </h3>
                        <p class="text-sm font-bold text-slate-700 leading-relaxed">
                            {{ $professor->endereco->logradouro }}, {{ $professor->endereco->numero }} <br>
                            <span class="text-slate-400 font-medium">
                                {{ $professor->endereco->bairro }} — {{ $professor->endereco->cidade }}/{{ $professor->endereco->estado }} <br>
                                CEP: {{ $professor->endereco->cep }}
                            </span>
                        </p>
                    </section>
                    @endif
                </div>

                <div class="space-y-6">
                    <section class="bg-slate-900 rounded-[2rem] p-8 shadow-xl text-white h-full">
                        <h3 class="text-xxs font-black text-emerald-400 uppercase tracking-[0.3em] mb-6">Turmas Ativas</h3>
                        
                        <div class="space-y-4">
                            @forelse ($professor->classeAlunos as $classe)
                                <div class="p-4 bg-slate-800 rounded-2xl border border-slate-700 flex items-center gap-4">
                                    <div class="w-10 h-10 rounded-lg bg-emerald-500/20 flex items-center justify-center text-emerald-400">
                                        <ion-icon name="school-outline" class="text-xl"></ion-icon>
                                    </div>
                                    <div>
                                        <p class="text-xs font-black uppercase tracking-tight">{{ $classe->nome }}</p>
                                        <p class="text-[9px] text-slate-500 font-bold uppercase tracking-widest">Início: {{ $classe->pivot->created_at->format('d/m/Y') }}</p>
                                    </div>
                                </div>
                            @empty
                                <div class="text-center py-8">
                                    <p class="text-xxs font-black text-slate-600 uppercase italic">Nenhuma turma vinculada</p>
                                </div>
                            @endforelse
                        </div>
                    </section>
                </div>
            </div>

            <div class="flex justify-center pt-8">
                <a href="{{ route('admin.professor.index') }}" class="px-8 py-3 bg-slate-200 text-slate-600 rounded-xl font-black text-xxs uppercase tracking-[0.3em] hover:bg-slate-300 transition-all flex items-center gap-2">
                    <ion-icon name="arrow-back-outline"></ion-icon> Voltar à Listagem
                </a>
            </div>
        </div>
    </main>
</div>
@endsection