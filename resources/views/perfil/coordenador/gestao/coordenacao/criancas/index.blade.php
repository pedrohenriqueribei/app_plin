@extends('perfil.layouts.base')

@section('titulo', 'Gestão de Crianças')

@section('conteudo')
<main class="max-w-7xl mx-auto px-4 py-10">

    {{-- CABEÇALHO --}}
    <section class="bg-white rounded-[2.5rem] shadow-xl shadow-slate-200/60 border border-slate-100 overflow-hidden mb-8">
        <div class="bg-gradient-to-r from-emerald-600 to-teal-500 px-8 py-10 text-white">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-6">
                <div>
                    <div class="flex items-center gap-3 mb-4">
                        <span class="px-4 py-1 rounded-full bg-white/20 text-[10px] font-black uppercase tracking-[0.2em] backdrop-blur-sm">
                            Administrativo
                        </span>
                        <span class="px-4 py-1 rounded-full bg-emerald-400 text-emerald-950 text-[10px] font-black uppercase tracking-[0.2em]">
                            {{ $criancas->count() }} Crianças
                        </span>
                    </div>
                    <h1 class="text-4xl md:text-5xl font-black tracking-tight leading-none">
                        Gestão de Crianças
                    </h1>
                    <p class="text-emerald-100 mt-3 text-lg font-medium">
                        Visualize e gerencie as informações de todos os pequenos da sua igreja.
                    </p>
                </div>

                <div class="flex flex-col sm:flex-row gap-3">
                    {{-- Espaço para busca ou filtros futuros --}}
                    <div class="relative">
                        <input type="text" placeholder="Buscar criança..." 
                               class="w-full sm:w-64 pl-12 pr-4 py-4 rounded-2xl bg-white/10 border border-white/20 text-white placeholder-emerald-200 focus:bg-white focus:text-slate-800 transition-all outline-none">
                        <ion-icon name="search" class="absolute left-4 top-1/2 -translate-y-1/2 text-2xl text-emerald-200"></ion-icon>
                    </div>
                    
                    <a href="#" class="px-8 py-4 bg-white text-emerald-700 rounded-2xl font-black text-xs uppercase tracking-widest shadow-xl hover:bg-emerald-50 transition-transform hover:scale-105 active:scale-95 flex items-center justify-center">
                        <ion-icon name="person-add" class="mr-2 text-lg"></ion-icon>
                        Nova Criança
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- LISTAGEM DE CRIANÇAS --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
        @forelse($criancas as $crianca)
            {{ $crianca->nome }}
        @empty
            <div class="col-span-full bg-slate-50 border-2 border-dashed border-slate-200 rounded-[3rem] p-16 text-center">
                <div class="w-20 h-20 bg-slate-100 rounded-full flex items-center justify-center mx-auto mb-4 text-slate-300 text-4xl">
                    <ion-icon name="happy"></ion-icon>
                </div>
                <h3 class="text-lg font-black text-slate-800">Nenhuma criança encontrada</h3>
                <p class="text-slate-500 text-sm max-w-xs mx-auto mt-1">
                    Parece que você ainda não tem crianças cadastradas nesta igreja.
                </p>
            </div>
        @endforelse
    </div>

</main>
@endsection