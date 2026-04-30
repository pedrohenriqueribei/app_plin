@extends('perfil.layouts.base')

@section('titulo', 'Perfil de ' . $crianca->nome)

@section('conteudo')
<main class="max-w-5xl mx-auto px-4 py-10">

    {{-- BOTÃO VOLTAR --}}
    <div class="mb-6">
        <a href="{{ route('perfil.coordenador.igreja.coordenacao.criancas.index', [$coordenador, $igreja]) }}" 
           class="inline-flex items-center text-slate-400 hover:text-blue-600 font-black text-[10px] uppercase tracking-[0.2em] transition-colors">
            <ion-icon name="arrow-back" class="mr-2 text-lg"></ion-icon>
            Voltar para listagem
        </a>
    </div>

    {{-- HEADER DO PERFIL --}}
    <section class="bg-white rounded-[3rem] shadow-xl shadow-slate-200/50 border border-slate-100 overflow-hidden mb-8">
        <div class="bg-gradient-to-br from-indigo-600 to-violet-700 px-8 py-12 text-white relative">
            {{-- Elemento Decorativo --}}
            <div class="absolute top-0 right-0 p-12 opacity-10">
                <ion-icon name="happy" class="text-[12rem]"></ion-icon>
            </div>

            <div class="flex flex-col md:flex-row items-center gap-8 relative z-10">
                <div class="w-32 h-32 md:w-44 md:h-44 rounded-[2.5rem] overflow-hidden border-4 border-white/20 shadow-2xl ring-1 ring-white/10">
                    @if($crianca->foto)
                        <img src="{{ asset('storage/' . $crianca->foto) }}" class="w-full h-full object-cover">
                    @else
                        <div class="w-full h-full bg-white/10 backdrop-blur-md flex items-center justify-center text-5xl">
                            {{ substr($crianca->nome, 0, 1) }}
                        </div>
                    @endif
                </div>

                <div class="text-center md:text-left flex-1">
                    <div class="flex flex-wrap justify-center md:justify-start gap-2 mb-3">
                        <span class="px-4 py-1 rounded-full bg-amber-400 text-amber-900 text-[10px] font-black uppercase tracking-widest">
                            {{ $crianca->idade_label }}
                        </span>
                        <span class="px-4 py-1 rounded-full bg-{{ $crianca->sexo_enum == 'Feminino' ? 'rose' : 'blue' }}-100 text-{{ $crianca->sexo_enum == 'Feminino' ? 'rose' : 'blue' }}-400 text-[10px] font-black uppercase tracking-widest backdrop-blur-sm">
                            {{ $crianca->sexo_enum }}
                        </span>

                        <!-- Autoriza uso de imagem -->
                        @if($crianca->autoriza_imagem)
                            <span class="inline-flex items-center gap-1 px-4 py-1 rounded-full bg-lime-400 text-lime-900 text-[10px] font-black uppercase tracking-widest">
                                <x-heroicon-s-camera class="w-4"></x-heroicon-s-camera>
                                Uso de imagem
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1 px-4 py-1 rounded-full bg-red-600 text-red-200 text-[10px] font-black uppercase tracking-widest animate-pulse">
                                <x-heroicon-s-camera class="w-4"></x-heroicon-s-camera>
                                Uso de imagem não permitido
                            </span>
                        @endif
                        
                        <!-- Termo de responsabilidade-->
                        @if($crianca->termo_responsabilidade)
                            <span class="inline-flex items-center gap-1 px-4 py-1 rounded-full bg-sky-400 text-sky-900 text-[10px] font-black uppercase tracking-widest">
                                <x-heroicon-s-document-check class="w-4"></x-heroicon-s-document-check>
                                Termo de Responsabilidade
                            </span>
                        @endif
                    </div>
                    <h1 class="text-4xl md:text-6xl font-black tracking-tighter leading-none mb-2">
                        {{ $crianca->nome }}
                    </h1>
                    <p class="text-indigo-100 font-medium opacity-80">Cadastrado em {{ $crianca->created_at->format('d/m/Y') }}</p>
                </div>

                <div class="flex flex-col gap-2">
                    <!--
                    <button class="px-8 py-3 bg-white text-indigo-600 rounded-2xl font-black text-xs uppercase tracking-widest shadow-xl hover:bg-blue-50 transition-transform hover:scale-105 active:scale-95 flex items-center justify-center">
                        <ion-icon name="create" class="mr-2 text-lg"></ion-icon>
                        Editar
                    </button>
                    -->
                </div>
            </div>
        </div>

        {{-- BARRA DE STATUS RÁPIDA --}}
        <div class="grid grid-cols-1 md:grid-cols-3 bg-slate-50/50 border-t border-slate-100">
            <div class="p-6 border-b md:border-b-0 md:border-r border-slate-100 text-center">
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Frequência Total</p>
                <p class="text-2xl font-black text-slate-700">{{ $crianca->frequencia }}%</p>
            </div>
            <div class="p-6 border-b md:border-b-0 md:border-r border-slate-100 text-center">
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Última Presença</p>
                <p class="text-xl font-black text-emerald-600">{{ optional($crianca->ultimoCheckin)->created_at?->format('d/m/Y \à\s H:i') }}</p>
            </div>
            <div class="p-6 text-center">
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Turma Atual</p>
                <p class="text-xl font-black text-blue-600">{{ $crianca->classeNaIgreja($igreja)->nome ?? 'Não definida' }}</p>
            </div>
        </div>
    </section>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        
        {{-- COLUNA DA ESQUERDA: SAÚDE E ALERTAS --}}
        <div class="lg:col-span-1 space-y-8">
            <div class="bg-white rounded-[2.5rem] p-8 border border-slate-100 shadow-lg shadow-slate-200/40">
                <div class="flex items-center gap-3 mb-6">
                    <div class="w-10 h-10 rounded-xl bg-rose-100 text-rose-600 flex items-center justify-center text-xl">
                        <ion-icon name="heart"></ion-icon>
                    </div>
                    <h2 class="text-lg font-black text-slate-800 uppercase tracking-tighter">Saúde e Alertas</h2>
                </div>

                <div class="space-y-6">
                    <div>
                        <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">Alergias Alimentares</p>
                        @if($crianca->alergias)
                            <div class="p-4 rounded-2xl bg-rose-50 text-rose-700 border border-rose-100 font-bold text-sm">
                                {{ $crianca->alergias }}
                            </div>
                        @else
                            <p class="text-sm font-bold text-slate-400 italic">Nenhuma informada</p>
                        @endif
                    </div>

                    <div>
                        <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">Medicamentos Contínuos</p>
                        <p class="text-sm font-bold text-slate-700">{{ $crianca->medicamentos ?? 'Não utiliza' }}</p>
                    </div>

                    <div>
                        <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">Necessidades Especiais</p>
                        <div class="flex items-center gap-2 text-slate-700">
                            <ion-icon name="happy" class="text-lg"></ion-icon>
                            <p class="text-sm font-bold">{{ $crianca->pcd ? 'Sim' : 'Não' }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- COLUNA DA DIREITA: DADOS FAMILIARES E PESSOAIS --}}
        {{-- CARD FAMÍLIA --}}
        <div class="lg:col-span-2 space-y-8">
            <div class="bg-white rounded-[2.5rem] p-8 border border-slate-100 shadow-lg shadow-slate-200/40">
                {{-- Header da Seção --}}
                <div class="flex items-center justify-between mb-8">
                    <div class="flex items-center gap-3">
                        <div class="w-12 h-12 rounded-2xl bg-indigo-50 text-indigo-500 flex items-center justify-center text-2xl shadow-inner">
                            <ion-icon name="people"></ion-icon>
                        </div>
                        <div>
                            <h2 class="text-xl font-black text-slate-800 tracking-tighter leading-none">Núcleo Familiar</h2>
                            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mt-1">Contatos de Emergência</p>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                    {{-- MÃE --}}
                    <div class="relative p-6 rounded-[2rem] {{ $crianca->mae ? 'bg-rose-50/50 border-rose-100' : 'bg-slate-50 border-slate-100 opacity-60' }} border transition-all">
                        <p class="text-[9px] font-black text-rose-500 uppercase tracking-[0.2em] mb-3">Mãe</p>
                        @if($crianca->mae)
                            <h4 class="font-black text-slate-800 text-lg leading-tight mb-2">{{ $crianca->mae->nome }}</h4>
                            <a href="tel:{{ $crianca->mae->telefone }}" class="inline-flex items-center gap-2 px-4 py-2 bg-white rounded-xl shadow-sm border border-rose-100 text-rose-600 hover:bg-rose-600 hover:text-white transition-all active:scale-95">
                                <ion-icon name="call"></ion-icon>
                                <span class="text-xs font-black">{{ $crianca->mae->telefone ?? 'Sem tel.' }}</span>
                            </a>
                        @else
                            <p class="text-sm font-bold text-slate-400 italic">Não cadastrada</p>
                        @endif
                        <div class="absolute top-4 right-6 text-3xl text-rose-200/50">
                            <ion-icon name="woman"></ion-icon>
                        </div>
                    </div>

                    {{-- PAI --}}
                    <div class="relative p-6 rounded-[2rem] {{ $crianca->pai ? 'bg-blue-50/50 border-blue-100' : 'bg-slate-50 border-slate-100 opacity-60' }} border transition-all">
                        <p class="text-[9px] font-black text-blue-500 uppercase tracking-[0.2em] mb-3">Pai</p>
                        @if($crianca->pai)
                            <h4 class="font-black text-slate-800 text-lg leading-tight mb-2">{{ $crianca->pai->nome }}</h4>
                            <a href="tel:{{ $crianca->pai->telefone }}" class="inline-flex items-center gap-2 px-4 py-2 bg-white rounded-xl shadow-sm border border-blue-100 text-blue-600 hover:bg-blue-600 hover:text-white transition-all active:scale-95">
                                <ion-icon name="call"></ion-icon>
                                <span class="text-xs font-black">{{ $crianca->pai->telefone ?? 'Sem tel.' }}</span>
                            </a>
                        @else
                            <p class="text-sm font-bold text-slate-400 italic">Não cadastrado</p>
                        @endif
                        <div class="absolute top-4 right-6 text-3xl text-blue-200/50">
                            <ion-icon name="man"></ion-icon>
                        </div>
                    </div>
                </div>

                {{-- INFO ADICIONAL (LOGÍSTICA) --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8 pt-8 border-t border-slate-100">
                    <div class="group">
                        <div class="flex items-center gap-2 mb-2 text-slate-400 group-hover:text-amber-500 transition-colors">
                            <ion-icon name="checkmark" class="text-lg"></ion-icon>
                            <p class="text-[10px] font-black uppercase tracking-widest">Autorizados a retirar</p>
                        </div>
                        <p class="text-sm font-bold text-slate-700 leading-relaxed bg-slate-50 p-4 rounded-2xl border border-slate-100">
                            {{ $crianca->autorizados ?? 'Apenas os pais/responsáveis listados acima.' }}
                        </p>
                    </div>

                    <div class="group">
                        <div class="flex items-center gap-2 mb-2 text-slate-400 group-hover:text-indigo-500 transition-colors">
                            <ion-icon name="location" class="text-lg"></ion-icon>
                            <p class="text-[10px] font-black uppercase tracking-widest">Endereço de Residência</p>
                        </div>
                        <div class="text-sm font-medium text-slate-600 leading-relaxed bg-slate-50 p-4 rounded-2xl border border-slate-100">
                            <div class="text-sm text-gray-600 space-y-2">
                                @php
                                    $endereco = $crianca->mae->endereco ?? $crianca->pai->endereco;
                                @endphp

                                <p><strong class="text-gray-900">Logradouro:</strong> {{ optional($endereco)->logradouro }}, {{ optional($endereco)->numero }}</p>
                                <p><strong>Bairro:</strong> {{ optional($endereco)->bairro }}</p>
                                <p><strong>Cidade/UF:</strong> {{ optional($endereco)->cidade }} - {{ optional($endereco)->estado }}</p>
                                <p><strong>CEP:</strong> {{ optional($endereco)->cep }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        

            {{-- CARD HISTÓRICO RECENTE --}}
            <div class="bg-white rounded-[2.5rem] p-8 border border-slate-100 shadow-lg shadow-slate-200/40">
                <div class="flex items-center justify-between mb-6">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-emerald-100 text-emerald-600 flex items-center justify-center text-xl">
                            <ion-icon name="time"></ion-icon>
                        </div>
                        <h2 class="text-lg font-black text-slate-800 uppercase tracking-tighter">Histórico de Cultos</h2>
                    </div>
                    <button class="text-[10px] font-black text-blue-600 uppercase tracking-widest hover:underline">Ver completo</button>
                </div>

                <div class="space-y-4">
                    {{-- Exemplo de item de histórico --}}
                    @forelse($crianca->checkins->take(3) as $checkin)
                        <div class="flex items-center justify-between p-4 rounded-2xl bg-slate-50 border border-slate-100">
                            <div class="flex items-center gap-4">
                                <div class="w-2 h-10 bg-emerald-400 rounded-full"></div>
                                <div>
                                    <p class="text-sm font-black text-slate-700">{{ $checkin->culto->nome }}</p>
                                    <p class="text-[10px] font-bold text-slate-400 uppercase">{{ $checkin->created_at->format('d/m/Y') }}</p>
                                </div>
                            </div>
                            <span class="px-3 py-1 bg-white rounded-lg text-[10px] font-black text-emerald-600 shadow-sm border border-emerald-50">PRESENTE</span>
                        </div>
                    @empty
                        <p class="text-center py-4 text-slate-400 font-medium italic">Nenhum check-in registrado ainda.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</main>
@endsection