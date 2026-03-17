@extends('perfil.layouts.base')

@section('titulo', 'Agenda do Dia')

@section('conteudo')

<main class="max-w-3xl mx-auto mt-12 mb-20 px-4">
    
    {{-- Top Bar com Atalho e Título --}}
    <div class="flex items-center justify-between mb-8">
        <div>
            <h1 class="text-2xl font-black text-slate-800 font-[Poppins]">Agenda do Dia</h1>
            <p class="text-xs text-slate-400 font-medium">Fique por dentro das atividades da sua igreja</p>
        </div>
        
        <a href="{{ route('perfil.professor.igreja.agenda.index', [$professor, $igreja]) }}" 
           class="group flex items-center gap-2 px-4 py-2 bg-white border border-slate-100 rounded-2xl shadow-sm hover:shadow-md transition-all">
            <div class="w-8 h-8 bg-emerald-50 text-emerald-600 rounded-xl flex items-center justify-center group-hover:bg-emerald-500 group-hover:text-white transition-colors">
                <x-heroicon-o-calendar-days class="w-5 h-5" />
            </div>
            <span class="text-xs font-bold text-slate-600">Ver Mês</span>
        </a>
    </div>

    {{-- Navegação de Datas --}}
    <div class="sticky top-4 z-20 bg-white/80 backdrop-blur-md p-3 rounded-[2.5rem] shadow-xl shadow-slate-200/50 border border-white mb-10">
        <div class="flex items-center justify-between">
            {{-- Anterior --}}
            <a href="{{ route('perfil.professor.igreja.agenda.dia', [$professor, $igreja, 'data' => $diaAnterior]) }}" 
               class="w-12 h-12 flex items-center justify-center bg-slate-50 text-slate-500 rounded-full hover:bg-violet-500 hover:text-white transition-all shadow-inner">
                <x-heroicon-o-arrow-left class="w-5 h-5" />
            </a>

            {{-- Info Central --}}
            <div class="text-center">
                <span class="block text-[10px] font-black text-violet-500 uppercase tracking-[0.2em] mb-0.5">
                    {{ $dataSelecionada->translatedFormat('l') }}
                </span>
                <h2 class="text-xl font-bold text-slate-800">
                    {{ $dataSelecionada->translatedFormat('d \d\e F') }}
                </h2>
                
                @if(!$dataSelecionada->isToday())
                    <a href="{{ route('perfil.professor.igreja.agenda.dia', [$professor, $igreja, 'data' => now()->format('Y-m-d')]) }}" 
                       class="text-[9px] font-bold text-emerald-500 hover:underline uppercase">
                        Voltar para Hoje
                    </a>
                @endif
            </div>

            {{-- Próximo --}}
            <a href="{{ route('perfil.professor.igreja.agenda.dia', [$professor, $igreja, 'data' => $proximoDia]) }}" 
               class="w-12 h-12 flex items-center justify-center bg-slate-50 text-slate-500 rounded-full hover:bg-violet-500 hover:text-white transition-all shadow-inner">
                <x-heroicon-o-arrow-right class="w-5 h-5" />
            </a>
        </div>
    </div>

    {{-- Listagem Estilo Timeline --}}
    <div class="relative space-y-8 before:absolute before:inset-0 before:ml-[88px] before:-translate-x-px before:h-full before:w-0.5 before:bg-gradient-to-b before:from-transparent before:via-slate-200 before:to-transparent">
        
        @forelse($agendaDoDia as $item)
            <div class="relative flex items-start gap-8 group">
                
                {{-- 1. Horário (Ajustado min-width e alinhamento) --}}
                <div class="min-w-[70px] text-right pt-2">
                    <p class="text-sm font-black text-slate-800 leading-none">{{ $item['hora'] }}</p>
                    <p class="text-[9px] font-bold text-slate-400 uppercase mt-1 tracking-tighter">Início</p>
                </div>

                {{-- 2. Marcador da Timeline (Agora centralizado com a primeira linha do horário) --}}
                <div class="relative flex flex-col items-center pt-3">
                    <div class="w-3 h-3 rounded-full border-2 border-white bg-{{ $item['cor'] }}-500 shadow-sm z-10 transition-transform group-hover:scale-125 ring-4 ring-white"></div>
                </div>

                {{-- 3. Card do Item --}}
                <div class="flex-1 bg-white rounded-[2rem] border border-slate-100 shadow-sm hover:shadow-md hover:border-{{ $item['cor'] }}-200 transition-all overflow-hidden">
                    
                    @php
                        $bannerPath = $item['model']->banner ?? $item['model']->foto ?? null;
                    @endphp

                    @if($bannerPath)
                        <div class="relative h-32 w-full overflow-hidden">
                            <img src="{{ asset('storage/' . $bannerPath) }}" 
                                alt="Banner {{ $item['nome'] }}" 
                                class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/20 to-transparent"></div>
                        </div>
                    @endif

                    <div class="p-5 flex items-center justify-between">
                        <div>
                            <div class="flex items-center gap-2 mb-1">
                                <span class="inline-block px-2 py-0.5 rounded-md bg-{{ $item['cor'] }}-50 text-{{ $item['cor'] }}-600 text-[9px] font-black uppercase tracking-wider">
                                    {{ $item['tipo'] }}
                                </span>
                            </div>
                            
                            <a href="{{ route('perfil.professor.igreja.culto.show', ['professor'=>$professor, 'igreja'=>$igreja, 'culto' => $item['model'], 'data' => $dataSelecionada->format('Y-m-d') ]) }}">
                                <h4 class="font-bold text-slate-700 group-hover:text-slate-900 transition-colors">{{ $item['nome'] }}</h4>
                            </a>
                        </div>

                        @php
                            $rotaVer = $item['tipo'] === 'culto' 
                                ? route('perfil.professor.igreja.culto.show', ['professor' => $professor, 'igreja' => $igreja, 'culto' => $item['model'], 'data' => $dataSelecionada->format('Y-m-d')])
                                : '#';
                        @endphp

                        <a href="{{ $rotaVer }}" class="w-10 h-10 rounded-full bg-slate-50 flex items-center justify-center text-slate-300 hover:bg-{{ $item['cor'] }}-500 hover:text-white transition-all shadow-sm">
                            <x-heroicon-o-chevron-right class="w-5 h-5" />
                        </a>
                    </div>
                </div>
            </div>
        @empty
            {{-- ... Empty State ... --}}
            <div class="relative bg-slate-50/50 rounded-[3rem] border-2 border-dashed border-slate-200 p-12 text-center">
                <div class="w-24 h-24 bg-white rounded-full shadow-sm flex items-center justify-center mx-auto mb-6">
                    <x-heroicon-o-calendar class="w-10 h-10 text-slate-200" />
                </div>
                <h3 class="text-slate-800 font-bold">Nenhum compromisso</h3>
            </div>
        @endforelse
    </div>
        

</main>

@endsection