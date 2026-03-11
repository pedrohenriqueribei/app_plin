@extends('layouts.simples')

@section('titulo', 'Perfil do Responsável')

@section('conteudo')
<div class="min-h-screen bg-slate-50 flex">
    
    @component('admin._component._menu.barra_lateral') @endcomponent
    
    <main class="flex-1 p-4 md:p-8 mt-16 md:mt-0 transition-all duration-300">
        
        <div class="max-w-5xl mx-auto space-y-6">
            @component('msg_feedback_session') @endcomponent

            <div class="bg-white rounded-[2.5rem] shadow-sm border border-slate-200 overflow-hidden">
                <div class="h-32 bg-gradient-to-r from-indigo-600 to-violet-500"></div>
                
                <div class="px-8 pb-8">
                    <div class="relative flex flex-col md:flex-row items-center md:items-end -mt-16 gap-6">
                        <div class="w-40 h-40 rounded-[2.5rem] border-8 border-white bg-slate-100 shadow-xl overflow-hidden">
                            @if($pai->foto)
                                <img src="{{ asset('storage/' . $pai->foto) }}" alt="Foto" class="w-full h-full object-cover">
                            @else
                                <div class="w-full h-full flex items-center justify-center bg-indigo-50 text-indigo-300 text-6xl">
                                    <ion-icon name="person"></ion-icon>
                                </div>
                            @endif
                        </div>

                        <div class="flex-1 text-center md:text-left pb-2">
                            <span class="px-3 py-1 bg-indigo-100 text-indigo-600 text-[9px] font-black uppercase tracking-widest rounded-full mb-2 inline-block">
                                Responsável Familiar
                            </span>
                            <h1 class="text-3xl font-black text-slate-800 tracking-tighter">{{ $pai->nome }}</h1>
                        </div>

                        <div class="flex gap-3 pb-2">
                            <a href="{{ route('admin.pai.edit', $pai->id) }}" class="px-6 py-3 bg-slate-900 text-white rounded-2xl font-black text-xxs uppercase tracking-widest hover:bg-indigo-600 transition-all shadow-lg flex items-center gap-2">
                                <ion-icon name="create-outline" class="text-sm"></ion-icon> Editar Perfil
                            </a>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mt-10">
                        @php
                            $stats = [
                                ['label' => 'Membro', 'val' => $pai->membro, 'icon' => 'ribbon'],
                                ['label' => 'Batizado', 'val' => $pai->batizado, 'icon' => 'water'],
                                ['label' => 'Obreiro', 'val' => $pai->obreira, 'icon' => 'shield-check'],
                                ['label' => 'Líder', 'val' => $pai->lider, 'icon' => 'star'],
                            ];
                        @endphp
                        @foreach($stats as $s)
                            <div class="flex items-center gap-3 p-3 rounded-2xl border {{ $s['val'] ? 'border-indigo-100 bg-indigo-50/30' : 'border-slate-100 bg-slate-50/50' }}">
                                <ion-icon name="{{ $s['icon'] }}{{ $s['val'] ? '' : '-outline' }}" class="text-xl {{ $s['val'] ? 'text-indigo-500' : 'text-slate-300' }}"></ion-icon>
                                <span class="text-[10px] font-black uppercase tracking-tighter {{ $s['val'] ? 'text-indigo-700' : 'text-slate-400' }}">{{ $s['label'] }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <div class="lg:col-span-2 space-y-6">
                    <section class="bg-white rounded-[2rem] p-8 shadow-sm border border-slate-200">
                        <h3 class="text-xxs font-black text-slate-400 uppercase tracking-[0.3em] mb-8 flex items-center gap-2">
                            <ion-icon name="document-text-outline" class="text-lg text-indigo-500"></ion-icon> Informações de Contato
                        </h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                            <div>
                                <label class="text-[9px] font-black text-slate-400 uppercase tracking-widest block mb-1">CPF</label>
                                <p class="text-sm font-bold text-slate-700">{{ $pai->cpf }}</p>
                            </div>
                            <div>
                                <label class="text-[9px] font-black text-slate-400 uppercase tracking-widest block mb-1">E-mail</label>
                                <p class="text-sm font-bold text-slate-700">{{ $pai->email }}</p>
                            </div>
                            <div>
                                <label class="text-[9px] font-black text-slate-400 uppercase tracking-widest block mb-1">Telefone / WhatsApp</label>
                                <p class="text-sm font-bold text-slate-700">{{ $pai->telefone }}</p>
                            </div>
                            <div>
                                <label class="text-[9px] font-black text-slate-400 uppercase tracking-widest block mb-1">Estado Civil</label>
                                <p class="text-sm font-bold text-slate-700">{{ $pai->estado_civil_enum }}</p>
                            </div>
                        </div>
                    </section>

                    @if($pai->endereco)
                    <section class="bg-white rounded-[2rem] p-8 shadow-sm border border-slate-200">
                        <h3 class="text-xxs font-black text-slate-400 uppercase tracking-[0.3em] mb-4 flex items-center gap-2">
                            <ion-icon name="location-outline" class="text-lg text-indigo-500"></ion-icon> Localização
                        </h3>
                        <p class="text-sm font-bold text-slate-700 leading-relaxed">
                            {{ $pai->endereco->logradouro }}, {{ $pai->endereco->numero }} - {{ $pai->endereco->bairro }}<br>
                            <span class="text-slate-400 font-medium">{{ $pai->endereco->cidade }} / {{ $pai->endereco->estado }} — CEP: {{ $pai->endereco->cep }}</span>
                        </p>
                    </section>
                    @endif
                </div>

                <div class="space-y-6">
                    <section class="bg-slate-900 rounded-[2.5rem] p-8 shadow-xl text-white">
                        <div class="flex justify-between items-center mb-8">
                            <h3 class="text-xxs font-black text-indigo-400 uppercase tracking-[0.3em]">Filhos Vinculados</h3>
                            <ion-icon name="heart" class="text-rose-500 text-xl"></ion-icon>
                        </div>

                        <div class="space-y-4">
                            @forelse ($filhos as $filho)
                                <div class="group bg-slate-800 p-4 rounded-3xl border border-slate-700 hover:border-indigo-500 transition-all">
                                    <div class="flex items-center gap-4">
                                        <div class="w-12 h-12 rounded-2xl overflow-hidden bg-slate-700">
                                            @if($filho->foto)
                                                <img src="{{ asset('storage/' . $filho->foto) }}" class="w-full h-full object-cover">
                                            @else
                                                <div class="w-full h-full flex items-center justify-center text-slate-500">
                                                    <ion-icon name="happy-outline" class="text-2xl"></ion-icon>
                                                </div>
                                            @endif
                                        </div>
                                        <div class="flex-1">
                                            <p class="text-xs font-black uppercase tracking-tight leading-none mb-1 group-hover:text-indigo-400 transition-colors">{{ $filho->nome }}</p>
                                            <p class="text-[9px] font-bold text-slate-500 uppercase">{{ $filho->idade }} anos • {{ $filho->sexo_enum }}</p>
                                        </div>
                                        <a href="{{ route('admin.crianca.show', $filho->id) }}" class="w-8 h-8 rounded-full bg-slate-700 flex items-center justify-center hover:bg-indigo-600 transition-all">
                                            <ion-icon name="chevron-forward"></ion-icon>
                                        </a>
                                    </div>
                                </div>
                            @empty
                                <div class="text-center py-6">
                                    <p class="text-[10px] font-bold text-slate-600 uppercase italic tracking-widest">Nenhum filho cadastrado</p>
                                </div>
                            @endforelse
                        </div>
                    </section>
                </div>
            </div>

            <div class="flex justify-center pt-10">
                <a href="{{ route('admin.pai.index') }}" class="flex items-center gap-2 text-slate-400 hover:text-slate-600 font-black text-xxs uppercase tracking-[0.4em] transition-all group">
                    <ion-icon name="arrow-back" class="text-lg group-hover:-translate-x-1 transition-transform"></ion-icon> Voltar para listagem
                </a>
            </div>
        </div>
    </main>
</div>
@endsection