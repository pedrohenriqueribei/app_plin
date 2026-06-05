@extends('perfil.layouts.base')

@section('titulo', 'Aniversariantes')

@section('conteudo')

<main class="max-w-6xl mx-auto mt-12 mb-20 px-4">
    
    <div class="text-center mb-16">
        <div class="inline-flex items-center justify-center w-20 h-20 bg-rose-100 text-rose-500 rounded-full mb-4 shadow-inner">
            <x-heroicon-s-cake class="text-6xl"></x-heroicon-s-cake>
        </div>
        <h1 class="text-4xl font-black text-gray-900 tracking-tight">
            Aniversariantes de <span class="text-rose-500 capitalize">{{ \Carbon\Carbon::create()->month($mesAtual)->translatedFormat('F') }}</span>
        </h1>
        <p class="text-gray-500 font-medium mt-2">Celebrando a vida da nossa equipe e pequenos neste mês especial!</p>
    </div>

    {{-- Seção: Crianças --}}
    <section class="mb-16">
        <div class="flex items-center gap-4 mb-8">
            <h2 class="text-3xl font-black text-gray-800 tracking-tight">Crianças</h2>
            <div class="h-1 flex-1 bg-gray-100 rounded-full"></div>
        </div>

        @if($criancas->isEmpty())
            <div class="text-center py-12 bg-gray-50 rounded-[2.5rem] border-2 border-dashed border-gray-200">
                <p class="text-gray-400 font-bold uppercase tracking-widest text-xs">Nenhum pequeno faz aniversário este mês.</p>
            </div>
        @else
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($criancas as $crianca)
                    @php
                        // Lógica de cor baseada no gênero
                        // Ajuste 'Masculino' ou 'M' conforme o valor salvo no seu banco
                        $corDinamica = $crianca->sexo_enum == 'Masculino' ? 'blue' : 'rose';
                        
                    @endphp
                    
                    @include('perfil.coordenador.igreja._components.card_aniversariante', [
                        'item' => $crianca, 
                        'cor' => $corDinamica,
                        'tipo' => 'crianca'
                    ])
                @endforeach
            </div>
        @endif
    </section>

    {{-- Seção: Professores --}}
    <section class="mb-16">
        <div class="flex items-center gap-4 mb-8">
            <h2 class="text-3xl font-black text-gray-800 tracking-tight">Professores</h2>
            <div class="h-1 flex-1 bg-gray-100 rounded-full"></div>
        </div>

        @if($professores->isEmpty())
            <div class="text-center py-12 bg-gray-50 rounded-[2.5rem] border-2 border-dashed border-gray-200">
                <p class="text-gray-400 font-bold uppercase tracking-widest text-xs">Nenhum professor faz aniversário este mês.</p>
            </div>
        @else
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($professores as $professor)
                    @include('perfil.coordenador.igreja._components.card_aniversariante', [
                        'item' => $professor, 
                        'cor' => 'emerald',
                        'tipo' => 'professor'
                    ])
                @endforeach
            </div>
        @endif
    </section>

    {{-- Seção: Coordenadores --}}
    <section class="mb-16">
        <div class="flex items-center gap-4 mb-8">
            <h2 class="text-3xl font-black text-gray-800 tracking-tight">Coordenadores</h2>
            <div class="h-1 flex-1 bg-gray-100 rounded-full"></div>
        </div>

        @if($coordenadores->isEmpty())
            <div class="text-center py-12 bg-gray-50 rounded-[2.5rem] border-2 border-dashed border-gray-200">
                <p class="text-gray-400 font-bold uppercase tracking-widest text-xs">Nenhum coordenador faz aniversário este mês.</p>
            </div>
        @else
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($coordenadores as $coordenador)
                    @include('perfil.coordenador.igreja._components.card_aniversariante', [
                        'item' => $coordenador, 
                        'cor' => 'blue',
                        'tipo' => 'coordenador'
                    ])
                @endforeach
            </div>
        @endif
    </section>

    <a href="{{ route('perfil.coordenador.igreja.coordenacao.index',[$coordenador, $igreja])  }}" class="mt-4 inline-flex items-center justify-center px-8 py-5 bg-slate-100 text-slate-500 text-[11px] font-black uppercase tracking-[0.2em] rounded-2xl hover:bg-slate-200 transition-all">
        Voltar
    </a>

</main>

{{-- SUGESTÃO: Crie um componente ou include para o Card para não repetir código --}}
{{-- Arquivo: resources/views/perfil/aniversariantes/_card_aniversariante.blade.php --}}
{{-- 
<div class="group bg-white rounded-[2.5rem] shadow-xl shadow-gray-200/50 border border-gray-100 overflow-hidden hover:shadow-2xl transition-all duration-500">
    <div class="relative h-56 overflow-hidden">
        @if($item->foto)
            <img src="{{ asset('storage/'.$item->foto) }}" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
        @else
            <div class="w-full h-full bg-gradient-to-br from-gray-50 to-gray-100 flex flex-col items-center justify-center text-gray-300">
                <ion-icon name="person" class="text-5xl mb-2"></ion-icon>
            </div>
        @endif
        
        <div class="absolute top-4 right-4 bg-white/90 backdrop-blur-sm px-4 py-2 rounded-2xl shadow-lg text-center min-w-[60px]">
            <p class="text-[10px] font-black text-{{ $cor }}-500 uppercase leading-none mb-1">Dia</p>
            <p class="text-xl font-black text-gray-900 leading-none">
                {{ \Carbon\Carbon::parse($item->data_nasc ?? $item->dt_nascimento)->format('d') }}
            </p>
        </div>
    </div>

    <div class="p-6">
        <h3 class="text-xl font-black text-gray-900 tracking-tight leading-tight group-hover:text-{{ $cor }}-500 transition-colors">
            {{ $item->nome }}
        </h3>
        
        <div class="flex flex-wrap items-center gap-2 mt-3">
            <span class="px-3 py-1 bg-gray-50 text-gray-500 rounded-lg text-[9px] font-black uppercase tracking-widest border border-gray-100">
                {{ $item->sexo_enum }}
            </span>
            @if(isset($item->funcao))
                <span class="px-3 py-1 bg-indigo-50 text-indigo-600 rounded-lg text-[9px] font-black uppercase tracking-widest border border-indigo-100">
                    {{ $item->funcao }}
                </span>
            @endif
        </div>

        <div class="mt-6 pt-6 border-t border-gray-50 flex items-center justify-between">
            <div class="flex items-center gap-2">
                <ion-icon name="calendar" class="text-{{ $cor }}-400"></ion-icon>
                <span class="text-xs font-bold text-gray-600">{{ $item->dt_nascimento_formatado }}</span>
            </div>
            @if(isset($item->idade))
                <span class="text-xs font-black text-gray-400 uppercase tracking-widest">{{ $item->idade }} anos</span>
            @endif
        </div>
    </div>
</div>
--}}

@endsection