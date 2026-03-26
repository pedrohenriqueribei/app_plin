@extends('perfil.layouts.base')

@section('titulo', 'Gestão Financeira - ' . $evento->nome)

@section('conteudo')

<main class="max-w-5xl mx-auto mt-12 mb-20 px-4">

    <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-8">
        <div>
            <nav class="flex mb-2" aria-label="Breadcrumb">
                <ol class="inline-flex items-center space-x-1 text-[10px] font-black text-gray-400 uppercase tracking-[0.2em]">
                    <li>Eventos</li>
                    <li><svg class="w-3 h-3 mx-1" fill="currentColor" viewBox="0 0 20 20"><path d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z"></path></svg></li>
                    <li class="text-sky-500">Financeiro</li>
                </ol>
            </nav>
            <h1 class="text-3xl font-black text-gray-900 tracking-tight">Gestão de Receita</h1>
            <p class="text-gray-500 font-medium italic">{{ $evento->nome }}</p>
        </div>

        <a href="{{ route('perfil.coordenador.igreja.evento.show', ['coordenador' => $coordenador, 'igreja' => $igreja, 'evento' => $evento]) }}" 
           class="flex items-center gap-2 px-6 py-3 bg-gray-100 hover:bg-gray-200 text-gray-600 rounded-2xl font-bold text-xs uppercase tracking-widest transition-all">
            <ion-icon name="arrow-back-outline"></ion-icon> Voltar ao Evento
        </a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-10">
        
        <div class="bg-white p-6 rounded-[2rem] shadow-xl shadow-gray-200/50 border border-gray-100 relative overflow-hidden group">
            <div class="absolute -right-4 -top-4 w-20 h-20 bg-emerald-50 rounded-full transition-transform group-hover:scale-110"></div>
            <div class="relative">
                <div class="flex items-center gap-2 text-emerald-600 mb-4">
                    <ion-icon name="cash-outline" class="text-xl"></ion-icon>
                    <span class="text-[10px] font-black uppercase tracking-widest">Recebido</span>
                </div>
                <h3 class="text-2xl font-black text-gray-900">R$ {{ number_format($dadosGrafico['pago'] * $evento->taxa_inscricao, 2, ',', '.') }}</h3>
                <p class="text-[10px] text-gray-400 font-bold mt-1 uppercase tracking-tighter">{{ $dadosGrafico['pago'] }} Inscrições Pagas</p>
            </div>
        </div>

        <div class="bg-white p-6 rounded-[2rem] shadow-xl shadow-gray-200/50 border border-gray-100 relative overflow-hidden group">
            <div class="absolute -right-4 -top-4 w-20 h-20 bg-amber-50 rounded-full transition-transform group-hover:scale-110"></div>
            <div class="relative">
                <div class="flex items-center gap-2 text-amber-600 mb-4">
                    <ion-icon name="time-outline" class="text-xl"></ion-icon>
                    <span class="text-[10px] font-black uppercase tracking-widest">Pendente</span>
                </div>
                <h3 class="text-2xl font-black text-gray-900">R$ {{ number_format($dadosGrafico['pendente'] * $evento->taxa_inscricao, 2, ',', '.') }}</h3>
                <p class="text-[10px] text-gray-400 font-bold mt-1 uppercase tracking-tighter">{{ $dadosGrafico['pendente'] }} Inscrições em Aberto</p>
            </div>
        </div>

        <div class="bg-gray-900 p-6 rounded-[2rem] shadow-xl shadow-gray-900/20 border border-gray-800 relative overflow-hidden group md:col-span-2 lg:col-span-2">
            <div class="absolute right-0 bottom-0 opacity-10">
                <ion-icon name="trending-up" class="text-[120px] -mb-8 -mr-8 text-white"></ion-icon>
            </div>
            <div class="relative">
                <div class="flex items-center gap-2 text-sky-400 mb-4">
                    <ion-icon name="stats-chart-outline" class="text-xl"></ion-icon>
                    <span class="text-[10px] font-black uppercase tracking-widest">Receita Total Projetada</span>
                </div>
                <h3 class="text-3xl font-black text-white">R$ {{ number_format(($dadosGrafico['pago'] + $dadosGrafico['pendente']) * $evento->taxa_inscricao, 2, ',', '.') }}</h3>
                <p class="text-xs text-gray-400 mt-2 font-medium">Soma de valores confirmados e intenções de pagamento.</p>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-[2.5rem] shadow-2xl shadow-gray-200/50 border border-gray-100 overflow-hidden">
        <div class="p-8 border-b border-gray-50 bg-gray-50/30 flex items-center justify-between">
            <h3 class="text-lg font-black text-gray-800 tracking-tight flex items-center gap-2">
                <ion-icon name="list-outline" class="text-sky-500"></ion-icon>
                Status das Inscrições
            </h3>
            <span class="px-4 py-1.5 bg-white border border-gray-200 rounded-xl text-[10px] font-black text-gray-400 uppercase tracking-widest">
                Taxa: R$ {{ number_format($evento->taxa_inscricao, 2, ',', '.') }} /pessoa
            </span>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 divide-y md:divide-y-0 md:divide-x divide-gray-100">
            
            <div class="p-8 flex items-center gap-4 group hover:bg-emerald-50/30 transition-colors">
                <div class="w-12 h-12 rounded-2xl bg-emerald-100 text-emerald-600 flex items-center justify-center text-xl shadow-sm">
                    <ion-icon name="checkmark-circle"></ion-icon>
                </div>
                <div>
                    <p class="text-2xl font-black text-gray-800">{{ $dadosGrafico['pago'] }}</p>
                    <p class="text-[10px] font-black text-emerald-600 uppercase tracking-widest">Confirmadas</p>
                </div>
            </div>

            <div class="p-8 flex items-center gap-4 group hover:bg-amber-50/30 transition-colors">
                <div class="w-12 h-12 rounded-2xl bg-amber-100 text-amber-600 flex items-center justify-center text-xl shadow-sm">
                    <ion-icon name="alert"></ion-icon>
                </div>
                <div>
                    <p class="text-2xl font-black text-gray-800">{{ $dadosGrafico['pendente'] }}</p>
                    <p class="text-[10px] font-black text-amber-600 uppercase tracking-widest">Pendentes</p>
                </div>
            </div>

            <div class="p-8 flex items-center gap-4 group hover:bg-sky-50/30 transition-colors">
                <div class="w-12 h-12 rounded-2xl bg-sky-100 text-sky-600 flex items-center justify-center text-xl shadow-sm">
                    <ion-icon name="gift"></ion-icon>
                </div>
                <div>
                    <p class="text-2xl font-black text-gray-800">{{ $dadosGrafico['isento'] }}</p>
                    <p class="text-[10px] font-black text-sky-600 uppercase tracking-widest">Isenções</p>
                </div>
            </div>

            <div class="p-8 flex items-center gap-4 group hover:bg-rose-50/30 transition-colors">
                <div class="w-12 h-12 rounded-2xl bg-rose-100 text-rose-600 flex items-center justify-center text-xl shadow-sm">
                    <ion-icon name="close-circle-outline"></ion-icon>
                </div>
                <div>
                    <p class="text-2xl font-black text-gray-800">{{ $dadosGrafico['cancelado'] }}</p>
                    <p class="text-[10px] font-black text-rose-600 uppercase tracking-widest">Canceladas</p>
                </div>
            </div>

        </div>

        <div class="bg-gray-50 p-6 text-center">
            <p class="text-[11px] text-gray-400 font-medium italic">
                * Inscrições isentas e canceladas não são contabilizadas nos valores de recebimento.
            </p>
        </div>
    </div>

</main>

@endsection