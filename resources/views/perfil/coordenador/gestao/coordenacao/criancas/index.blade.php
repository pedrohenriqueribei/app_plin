@extends('perfil.layouts.base')

@section('titulo', 'Gestão de Crianças')

@section('conteudo')
<main class="max-w-7xl mx-auto px-4 py-10">

    {{-- CABEÇALHO --}}
    <section class="bg-white rounded-[2.5rem] shadow-xl shadow-slate-200/60 border border-slate-100 overflow-hidden mb-8">
        
        @if(Route::is('perfil.coordenador.igreja.coordenacao.criancas.imagem.negada'))
        <div class="bg-gradient-to-r from-rose-600 to-red-500 px-8 py-10 text-white">
        @else
        <div class="bg-gradient-to-r from-emerald-600 to-teal-500 px-8 py-10 text-white">
        @endif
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
                        @if(Route::is('perfil.coordenador.igreja.coordenacao.criancas.imagem.negada'))
                            - Uso de imagem negada pelo Responsável
                        @endif
                    </h1>
                    <p class="text-emerald-100 mt-3 text-lg font-medium">
                        Visualize e gerencie as informações de todos os pequenos da sua igreja.
                    </p>

                    @if(Route::is('perfil.coordenador.igreja.coordenacao.criancas.index'))
                        <a href="{{ route('perfil.coordenador.igreja.coordenacao.criancas.imagem.negada',[$coordenador, $igreja]) }}" 
                            class="mt-4 inline-flex items-center justify-center px-8 py-2 bg-rose-100 text-rose-500 text-[11px] font-black uppercase tracking-[0.2em] rounded-2xl hover:bg-slate-200 transition-all">
                            Crianças com Uso de Imagem Negada
                        </a>
                    @elseif(Route::is('perfil.coordenador.igreja.coordenacao.criancas.imagem.negada'))
                        <a href="{{ route('perfil.coordenador.igreja.coordenacao.criancas.index',[$coordenador, $igreja]) }}" 
                            class="mt-4 inline-flex items-center justify-center px-8 py-2 bg-green-100 text-green-500 text-[11px] font-black uppercase tracking-[0.2em] rounded-2xl hover:bg-slate-200 transition-all">
                            Nossas Crianças
                        </a>
                    @endif
                </div>

                <div class="flex flex-col sm:flex-row gap-3">
                    {{-- Espaço para busca ou filtros futuros --}}
                    <div class="relative">
                        <input
                            type="text"
                            id="buscarCrianca"
                            placeholder="Buscar criança..."
                            class="w-full sm:w-64 pl-12 pr-4 py-4 rounded-2xl bg-white/10 border border-white/20 text-white placeholder-emerald-200 focus:bg-white focus:text-slate-800 transition-all outline-none">
                        <ion-icon name="search" class="absolute left-4 top-1/2 -translate-y-1/2 text-2xl text-emerald-200"></ion-icon>
                    </div>
                    
                    <!--
                    <a href="#" class="px-8 py-4 bg-white text-emerald-700 rounded-2xl font-black text-xs uppercase tracking-widest shadow-xl hover:bg-emerald-50 transition-transform hover:scale-105 active:scale-95 flex items-center justify-center">
                        <ion-icon name="person-add" class="mr-2 text-lg"></ion-icon>
                        Nova Criança
                    </a>
                    -->
                </div>
            </div>
        </div>
    </section>

    {{-- LISTAGEM DE CRIANÇAS --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
        @forelse($criancas as $crianca)
            <div
                class="card-crianca group bg-white rounded-[2rem] border border-slate-100 shadow-lg"
                data-nome="{{ strtolower($crianca->nome) }}"
            >
                
                {{-- TOP CARD (Banner/Fundo) --}}
                <div class="h-24 bg-slate-50 relative">
                    <div class="absolute -bottom-10 left-6">
                        <div class="w-20 h-20 rounded-2xl overflow-hidden border-4 border-white shadow-md ring-1 ring-slate-100">
                            @if($crianca->foto)
                                <img src="{{ asset('storage/' . $crianca->foto) }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                            @else
                                <div class="w-full h-full bg-gradient-to-br from-slate-100 to-slate-200 flex items-center justify-center text-slate-400 text-3xl">
                                    <ion-icon name="person"></ion-icon>
                                </div>
                            @endif
                        </div>
                    </div>
                    
                    <div class="absolute top-4 right-4">
                        <span class="px-3 py-1 rounded-full bg-white/80 backdrop-blur-sm border border-slate-200 text-[10px] font-black uppercase text-slate-500">
                            ID #{{ $crianca->id }}
                        </span>
                    </div>
                </div>

                {{-- INFO CRIANÇA --}}
                <div class="pt-12 p-6">
                    <h3 class="text-xl font-black text-slate-800 truncate">{{ $crianca->nome }}</h3>
                    <p class="text-xs font-bold {{ $crianca->sexo?->value === 'M' ? ' text-blue-500' : 'text-pink-400' }} uppercase tracking-widest mb-4">
                        {{ $crianca->idade_label ?? '?' }} • {{ $crianca->sexo_enum ?? 'Não inf.' }}
                    </p>

                    <div class="space-y-3 mb-6">
                        <div class="flex items-center gap-3 text-slate-500">
                            <ion-icon name="people" class="text-lg text-slate-400"></ion-icon>
                            <span class="text-xs font-medium">Responsável: <strong class="text-slate-700">{{ $crianca->mae?->nome ?? $crianca->pai?->nome ?? 'Não informado' }}</strong></span>
                        </div>
                        
                        {{-- Alerta de Saúde/Alergia --}}
                        @if($crianca->alergias)
                            <div class="flex items-center gap-3 text-rose-600 bg-rose-50 p-2 rounded-xl border border-rose-100">
                                <ion-icon name="warning" class="text-lg"></ion-icon>
                                <span class="text-[10px] font-black uppercase tracking-tighter">Possui Alergias</span>
                            </div>
                        @else
                            <div class="flex items-center gap-3 text-emerald-600 bg-emerald-50 p-2 rounded-xl border border-emerald-100">
                                <ion-icon name="checkmark" class="text-lg"></ion-icon>
                                <span class="text-[10px] font-black uppercase tracking-tighter">Saúde OK</span>
                            </div>
                        @endif

                        <!-- local do último check-in -->
                        
                        <div class="flex items-center gap-3 text-indigo-600 bg-indigo-50 p-2 rounded-xl border border-indigo-100">
                            <ion-icon name="location" class="text-lg"></ion-icon>

                            <div class="flex flex-col">
                                <span class="text-[10px] font-black uppercase tracking-tighter">
                                    Último Check-in
                                </span>

                                <span class="text-xs font-medium text-slate-700">
                                    {{ $crianca->ultimoCheckin?->created_at?->format('d/m/Y H:i') ?? 'Nunca realizou check-in' }}
                                </span>
                            </div>
                        </div>
        
                    </div>

                    {{-- BOTÕES DE AÇÃO --}}
                    <div class="flex gap-2 border-t border-slate-50 pt-4 mt-4">
                        <a href="{{ route('perfil.coordenador.igreja.coordenacao.criancas.show', ['coordenador' => $coordenador, 'igreja' => $igreja,'crianca' => $crianca]) }}" class="flex-1 py-3 rounded-xl bg-slate-100 text-slate-600 text-[10px] font-black uppercase tracking-widest hover:bg-blue-600 hover:text-white transition-all text-center">
                            Perfil
                        </a>
                        <button class="w-12 h-10 rounded-xl bg-slate-50 text-slate-400 hover:bg-rose-50 hover:text-rose-600 border border-slate-100 transition-all flex items-center justify-center">
                            <ion-icon name="create" class="text-lg"></ion-icon>
                        </button>
                    </div>
                </div>
            </div>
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
    
    <a href="{{ route('perfil.coordenador.igreja.coordenacao.index',[$coordenador, $igreja])  }}" class="mt-4 inline-flex items-center justify-center px-8 py-5 bg-slate-100 text-slate-500 text-[11px] font-black uppercase tracking-[0.2em] rounded-2xl hover:bg-slate-200 transition-all">
        Voltar
    </a>

</main>
@endsection


@section('scripts')

<script>
document.addEventListener('DOMContentLoaded', function() {

    const busca = document.getElementById('buscarCrianca');

    busca.addEventListener('input', function() {

        const termo = this.value.toLowerCase();

        document.querySelectorAll('.card-crianca').forEach(card => {

            const nome = card.dataset.nome;

            if (nome.includes(termo)) {
                card.style.display = '';
            } else {
                card.style.display = 'none';
            }

        });

    });

});
</script>
@endsection