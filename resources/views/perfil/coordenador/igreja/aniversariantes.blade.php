@extends('perfil.layouts.base')

@section('titulo', 'Aniversariantes')

@section('conteudo')

<div class="max-w-5xl mx-auto pb-12 space-y-8 mt-10">
    
    <div class="bg-indigo-600 rounded-[2.5rem] p-8 text-white shadow-lg flex flex-col md:flex-row justify-between items-center overflow-hidden relative">
        <div class="relative z-10">
            <span class="text-indigo-200 text-[10px] font-black uppercase tracking-[0.2em] bg-white/10 px-3 py-1 rounded-full">Calendário de Celebrações</span>
            <h1 class="text-3xl font-bold font-[Poppins] mt-3">Aniversariantes de {{ ucfirst($mesNome) }}</h1>
            <p class="text-indigo-100 text-sm mt-2 font-medium italic">"Celebrando a vida de quem faz parte da nossa história."</p>
        </div>

        <div class="relative z-10 flex gap-3 mt-6 md:mt-0">
            <a href="{{ route('perfil.coordenador.igreja.aniversariantes', ['coordenador' => $coordenador, 'igreja'=>$igreja,'mes'=>$mesAnterior]) }}" 
               class="p-3 bg-white/10 hover:bg-white/20 rounded-2xl transition-all border border-white/10 flex items-center gap-2 group">
                <ion-icon name="chevron-back-outline" class="group-hover:-translate-x-1 transition-transform"></ion-icon>
                <span class="text-xs font-black uppercase tracking-widest">Anterior</span>
            </a>
            <a href="{{ route('perfil.coordenador.igreja.aniversariantes', ['coordenador' => $coordenador, 'igreja'=>$igreja,'mes'=>$proximoMes]) }}" 
               class="p-3 bg-white/10 hover:bg-white/20 rounded-2xl transition-all border border-white/10 flex items-center gap-2 group">
                <span class="text-xs font-black uppercase tracking-widest">Próximo</span>
                <ion-icon name="chevron-forward-outline" class="group-hover:translate-x-1 transition-transform"></ion-icon>
            </a>
        </div>
        
        <ion-icon name="balloon-outline" class="absolute -right-8 -bottom-8 text-[12rem] text-white/10 rotate-12"></ion-icon>
    </div>

    @if($aniversariantes->isEmpty())
        <div class="bg-white rounded-[2.5rem] p-12 text-center border-2 border-dashed border-slate-200">
            <ion-icon name="calendar-outline" class="text-6xl text-slate-200 mb-4"></ion-icon>
            <p class="text-slate-400 font-medium">Nenhum aniversariante encontrado neste mês.</p>
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($aniversariantes as $pessoa)
                <div class="bg-white rounded-[2rem] p-6 shadow-sm border border-slate-100 hover:shadow-md transition-shadow relative overflow-hidden group">
                    <div class="absolute top-0 right-0 w-16 h-16 bg-indigo-50 rounded-bl-[2rem] flex flex-col items-center justify-center">
                        <span class="text-[10px] font-black text-indigo-400 uppercase leading-none">Dia</span>
                        <span class="text-xl font-black text-indigo-600">
                            {{ $pessoa['data_nascimento'] 
                                ? \Carbon\Carbon::parse($pessoa['data_nascimento'])->format('d') 
                                : '--' 
                            }}
                        </span>
                    </div>

                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 rounded-2xl bg-amber-100 flex items-center justify-center text-amber-600 shadow-sm shadow-amber-50">
                            @if($pessoa['foto'])
                                <img src="{{ $pessoa['foto'] }}" class="w-20 h-20 rounded-full object-cover">
                            @else
                                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 22a8 8 0 008-8V9a2 2 0 00-2-2H6a2 2 0 00-2 2v5a8 8 0 008 8z M12 7V2" />
                                </svg>
                            @endif
                        </div>
                        
                        <div class="pr-12"> <h3 class="font-black text-slate-800 text-sm uppercase tracking-tight leading-tight mb-1 group-hover:text-indigo-600 transition-colors">
                                {{ $pessoa['nome'] }}
                            </h3>
                            <span class="px-2 py-0.5 bg-slate-100 text-slate-500 rounded-md text-[9px] font-black uppercase tracking-widest">
                                {{ $pessoa['tipo'] }}
                            </span>
                            @if($pessoa['tipo'] == 'Criança')
                                <p class="text-xxs text-gray-400">
                                    Último check-in: {{ $pessoa['ultimo_checkin'] ?? 'Nunca' }}
                                </p>
                            @endif
                        </div>
                    </div>

                    <div class="mt-6 flex items-center justify-between">
                        <div class="flex items-center gap-1 text-slate-400">
                            <ion-icon name="gift-outline" class="text-lg"></ion-icon>
                            <span class="text-[10px] font-bold uppercase tracking-tighter">Preparar Parabéns</span>
                        </div>
                        
                        <button class="w-8 h-8 rounded-full bg-slate-50 flex items-center justify-center text-slate-400 hover:bg-emerald-500 hover:text-white transition-all">
                            <ion-icon name="logo-whatsapp"></ion-icon>
                        </button>
                    </div>
                </div>
            @endforeach
        </div>
    @endif

    <div class="botao_centralizado">
        <a href="{{ route('perfil.coordenador.igreja.coordenacao.index', ['coordenador' => $coordenador, 'igreja' => $coordenador->igreja ]) }}" class="botao_escuro">
            <ion-icon name="arrow-back-outline"></ion-icon> Voltar ao Painel
        </a>
    </div>
</div>

@endsection