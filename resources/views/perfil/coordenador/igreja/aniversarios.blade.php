@extends('perfil.layouts.base')

@section('titulo', 'Aniversariantes')

@section('conteudo')

<main class="max-w-6xl mx-auto mt-12 mb-20 px-4">
    
    <div class="text-center mb-12">
        <div class="inline-flex items-center justify-center w-20 h-20 bg-rose-100 text-rose-500 rounded-full mb-4 shadow-inner">
            <ion-icon name="gift-outline" class="text-4xl"></ion-icon>
        </div>
        <h1 class="text-4xl font-black text-gray-900 tracking-tight">
            Aniversariantes de <span class="text-rose-500 capitalize">{{ \Carbon\Carbon::create()->month($mesAtual)->translatedFormat('F') }}</span>
        </h1>
        <p class="text-gray-500 font-medium mt-2">Celebrando a vida das nossas crianças neste mês especial!</p>
    </div>

    @if($aniversariantes->isEmpty())
        <div class="max-w-md mx-auto text-center py-16 px-6 bg-white rounded-[2.5rem] border-2 border-dashed border-gray-100">
            <div class="text-gray-300 text-6xl mb-4">
                <ion-icon name="balloon-outline"></ion-icon>
            </div>
            <p class="text-gray-400 font-bold uppercase tracking-widest text-xs">Nenhum aniversário registrado para este mês.</p>
        </div>
    @else
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($aniversariantes as $crianca)
                <div class="group bg-white rounded-[2.5rem] shadow-xl shadow-gray-200/50 border border-gray-100 overflow-hidden hover:shadow-2xl hover:shadow-rose-100 transition-all duration-500">
                    
                    <div class="relative h-64 overflow-hidden">
                        @if($crianca->foto)
                            <img src="{{ asset('storage/'.$crianca->foto) }}" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110" alt="{{ $crianca->nome }}">
                        @else
                            <div class="w-full h-full bg-gradient-to-br from-gray-50 to-gray-100 flex flex-col items-center justify-center text-gray-300">
                                <ion-icon name="happy-outline" class="text-6xl mb-2"></ion-icon>
                                <span class="text-[10px] font-black uppercase tracking-widest">Sem Foto</span>
                            </div>
                        @endif
                        
                        <div class="absolute top-4 right-4 bg-white/90 backdrop-blur-sm px-4 py-2 rounded-2xl shadow-lg text-center min-w-[60px]">
                            <p class="text-[10px] font-black text-rose-500 uppercase leading-none mb-1">Dia</p>
                            <p class="text-xl font-black text-gray-900 leading-none">
                                {{ \Carbon\Carbon::parse($crianca->data_nasc)->format('d') }}
                            </p>
                        </div>
                    </div>

                    <div class="p-8">
                        <div class="mb-4">
                            <h2 class="text-2xl font-black text-gray-900 tracking-tight leading-tight group-hover:text-rose-500 transition-colors">
                                {{ $crianca->nome }}
                            </h2>
                            <div class="flex items-center gap-2 mt-2">
                                <span class="px-3 py-1 bg-sky-50 text-sky-600 rounded-lg text-[9px] font-black uppercase tracking-widest">
                                    {{ $crianca->sexo_enum }}
                                </span>
                                <span class="px-3 py-1 bg-amber-50 text-amber-600 rounded-lg text-[9px] font-black uppercase tracking-widest">
                                    {{ $crianca->idade }} anos
                                </span>
                            </div>
                        </div>

                        <div class="pt-6 border-t border-gray-50 space-y-3">
                            <div class="flex items-center gap-3 text-gray-500">
                                <ion-icon name="calendar-clear-outline" class="text-lg text-rose-400"></ion-icon>
                                <div class="text-xs">
                                    <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest leading-none">Nascimento</p>
                                    <p class="font-bold text-gray-700 leading-tight">{{ $crianca->dt_nascimento_formatado }}</p>
                                </div>
                            </div>
                        </div>

                        <div class="mt-8">
                            
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</main>

@endsection