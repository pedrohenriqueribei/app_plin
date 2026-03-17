@extends('perfil.layouts.base')

@section('titulo', 'Agenda Ministerial')

@section('conteudo')

<main class="max-w-6xl mx-auto mt-12 mb-12 px-4">
    
    {{-- Cabeçalho e Navegação --}}
    <div class="flex flex-col md:flex-row justify-between items-center mb-8 gap-4 bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
        <div>
            <h1 class="text-3xl font-extrabold text-gray-900 tracking-tight flex items-center gap-3">
                <svg class="w-8 h-8 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                Agenda de Atividades
            </h1>
            <p class="text-gray-500 text-sm">Visualize os cultos, eventos e reuniões da {{ $igreja->nome }}.</p>
        </div>

        
        @include('perfil.professor._component.menu_entre_meses')
        
    </div>

    {{-- Grid do Calendário --}}
    <div class="bg-white rounded-3xl shadow-xl border border-gray-200 overflow-hidden">
        <div class="grid grid-cols-7 border-b border-gray-100 bg-gray-50/50">
            @foreach(['Dom', 'Seg', 'Ter', 'Qua', 'Qui', 'Sex', 'Sáb'] as $diaNome)
                <div class="py-4 text-center">
                    <span class="text-xs font-bold uppercase tracking-widest text-gray-400">{{ $diaNome }}</span>
                </div>
            @endforeach
        </div>

        <div class="grid grid-cols-7 gap-px bg-gray-200">
            @foreach ($diasDoMes as $dia)
                @php
                    $dataKey = $dia->format('Y-m-d');
                    $itens = $agendaPorDia[$dataKey] ?? collect();
                    $isToday = $dia->isToday();
                    $isCurrentMonth = $dia->format('m') == $dataAtual->format('m');
                @endphp

                <div class="min-h-[140px] p-3 transition-colors relative 
                    {{ $isCurrentMonth ? 'bg-white' : 'bg-gray-50 opacity-60' }} 
                    {{ $isToday ? 'ring-2 ring-inset ring-indigo-500 z-10' : '' }}">
                    
                    <div class="flex justify-between items-center mb-3 bg-teal-50">
                        <a href="{{ route('perfil.professor.igreja.agenda.dia', ['professor' => $professor, 'igreja' => $professor->igreja, 'data' => $dia->format('Y-m-d')]) }}" >
                            <span class="text-sm font-bold flex items-center justify-center w-7 h-7 rounded-full hover:text-2xl hover:text-yellow-500 transition-all
                                {{ $isToday ? 'bg-indigo-600 text-white shadow-md' : 'text-blue-700' }}">
                                
                                    {{ $dia->format('d') }}
                                
                            </span>
                        </a>
                        </div>

                    <div class="space-y-2">
                        @foreach ($itens as $item)
                            @php
                                $colorClass = match($item['tipo']) {
                                    'culto' => 'bg-blue-50 text-blue-700 border-blue-200',
                                    'evento' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                    default => 'bg-orange-50 text-orange-700 border-orange-200',
                                };

                                // Rotas ajustadas para Professor
                                $route = match($item['tipo']) {
                                    'culto' => route('perfil.professor.igreja.culto.show', ['professor' => $professor, 'igreja' => $igreja, 'data' => $dataKey, 'culto' => $item['model']]),
                                    'evento' => route('perfil.professor.igreja.evento.show', ['professor' => $professor, 'igreja' => $igreja, 'evento' => $item['model']]),
                                    default => route('perfil.professor.igreja.reuniao.show', ['professor' => $professor, 'igreja' => $igreja, 'reuniao' => $item['model']]),
                                };
                            @endphp

                            <a href="{{ $route }}" 
                               class="block p-1.5 rounded-lg border text-[10px] font-bold leading-tight hover:shadow-md hover:scale-[1.02] transition-all {{ $colorClass }}">
                                <div class="flex flex-col">
                                    <span class="opacity-75">{{ $item['hora'] }}</span>
                                    <span class="truncate">{{ $item['nome'] }}</span>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    @include('perfil.professor._component.menu_entre_meses')
    
    {{-- Legenda e Botão Voltar --}}
    <div class="mt-8 flex flex-col md:flex-row justify-between items-center gap-6">
        <div class="flex gap-4 p-4 bg-white rounded-2xl border border-gray-100 shadow-sm">
            <div class="flex items-center gap-2">
                <span class="w-3 h-3 bg-blue-500 rounded-full"></span>
                <span class="text-xs font-bold text-gray-600 uppercase">Cultos</span>
            </div>
            <div class="flex items-center gap-2 border-l pl-4 border-gray-100">
                <span class="w-3 h-3 bg-emerald-500 rounded-full"></span>
                <span class="text-xs font-bold text-gray-600 uppercase">Eventos</span>
            </div>
            <div class="flex items-center gap-2 border-l pl-4 border-gray-100">
                <span class="w-3 h-3 bg-orange-500 rounded-full"></span>
                <span class="text-xs font-bold text-gray-600 uppercase">Reuniões</span>
            </div>
        </div>

        {{-- Rota de volta corrigida --}}
        <a href="{{ route('perfil.professor.show', ['professor' => $professor]) }}" 
           class="flex items-center gap-2 px-6 py-3 bg-gray-900 text-white rounded-xl font-bold hover:bg-gray-800 transition shadow-lg shadow-gray-200">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            Voltar ao Início
        </a>
    </div>
</main>

@endsection