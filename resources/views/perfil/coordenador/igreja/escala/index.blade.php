@extends('perfil.layouts.base')

@section('titulo', 'Escala Semanal')

@php
    use App\Enums\StatusEscala;
@endphp

@section('conteudo')

<main class="max-w-6xl mx-auto mt-12 mb-20 px-4">
    
    <div class="bg-white rounded-3xl p-6 shadow-sm border border-gray-100 mb-8">
        <div class="flex flex-col md:flex-row justify-between items-center gap-4">
            <div>
                <h1 class="text-3xl font-extrabold text-gray-900 tracking-tight">Escala de Professores</h1>
                <p class="text-gray-500 font-medium">Gestão semanal de classes e eventos</p>
            </div>
            <div class="flex flex-wrap justify-center gap-2">
                <a href="{{ route('perfil.coordenador.igreja.escala.pendente.confirmacao', ['coordenador' => $coordenador, 'igreja' => $igreja]) }}" class="px-4 py-2 bg-amber-50 text-amber-700 border border-amber-200 rounded-xl text-xs font-bold hover:bg-amber-100 transition">Pendentes</a>
                <a href="{{ route('perfil.coordenador.igreja.escala.nao.confirmadas', ['coordenador' => $coordenador, 'igreja' => $igreja]) }}" class="px-4 py-2 bg-rose-50 text-rose-700 border border-rose-200 rounded-xl text-xs font-bold hover:bg-rose-100 transition">Não Confirmadas</a>
                <a href="{{ route('perfil.coordenador.igreja.escala.create', ['coordenador' => $coordenador, 'igreja' => $igreja]) }}" class="px-4 py-2 bg-indigo-600 text-white rounded-xl text-xs font-bold hover:bg-indigo-700 shadow-lg shadow-indigo-100 transition"><ion-icon name="add-circle"></ion-icon> Escalar Culto</a>
            </div>
        </div>
    </div>

    @component('msg_feedback_session') @endcomponent

    <div class="flex items-center justify-between mb-8 bg-white p-4 rounded-2xl border border-gray-100 shadow-sm">
        <a href="{{ route('perfil.coordenador.igreja.escala.index', ['coordenador' => $coordenador, 'igreja' => $igreja, 'data' => $inicioSemana->copy()->subWeek()->toDateString()]) }}" 
           class="p-2 hover:bg-gray-50 rounded-full text-indigo-600 transition">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
        </a>
        
        <div class="text-center">
            <span class="text-lg font-extrabold text-gray-800">
                {{ $inicioSemana->format('d/m') }} — {{ $fimSemana->format('d/m') }}
            </span>
            <p class="text-[10px] uppercase tracking-widest font-bold text-indigo-500">{{ $inicioSemana->format('Y') }}</p>
        </div>

        <a href="{{ route('perfil.coordenador.igreja.escala.index', ['coordenador' => $coordenador, 'igreja' => $igreja, 'data' => $inicioSemana->copy()->addWeek()->toDateString()]) }}" 
           class="p-2 hover:bg-gray-50 rounded-full text-indigo-600 transition">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
        </a>
    </div>

    <section class="mb-12">
        <div class="flex items-center gap-2 mb-4">
            <span class="w-2 h-6 bg-indigo-600 rounded-full"></span>
            <h2 class="text-xl font-bold text-gray-800">Grade de Cultos</h2>
        </div>

        <div class="bg-white rounded-3xl shadow-xl border border-gray-200 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-gray-50 border-b border-gray-100">
                            <th class="p-4 text-xs font-black uppercase text-gray-400 tracking-wider">Classe</th>
                            @for ($i = 0; $i < 7; $i++)
                                @php $dia = $inicioSemana->copy()->addDays($i); @endphp
                                <th class="p-4 text-center min-w-[120px] {{ $dia->isToday() ? 'bg-indigo-50/50' : '' }}">
                                    <span class="block text-xs font-black text-gray-400 uppercase leading-none">{{ ucfirst($dia->locale('pt_BR')->shortDayName) }}</span>
                                    <span class="text-sm font-extrabold {{ $dia->isToday() ? 'text-indigo-600' : 'text-gray-700' }}">{{ $dia->format('d/m') }}</span>
                                </th>
                            @endfor
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($classes as $classe)
                        <tr class="group hover:bg-gray-50/50 transition-colors">
                            <td class="p-4 bg-gray-50/30 group-hover:bg-gray-50 transition-colors">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 rounded-lg bg-indigo-100 text-indigo-600 flex items-center justify-center font-bold text-xs uppercase">
                                        {{ substr($classe->nome, 0, 2) }}
                                    </div>
                                    <span class="text-sm font-bold text-gray-700">{{ $classe->nome }}</span>
                                </div>
                            </td>
                            @for ($i = 0; $i < 7; $i++)
                                @php
                                    $diaObj = $inicioSemana->copy()->addDays($i);
                                    $diaStr = $diaObj->format('Y-m-d');
                                    $escalasDoDia = $escalasCulto->get($diaStr)?->where('classe_id', $classe->id) ?? collect();
                                    $escalasOrdenadas = $escalasDoDia->sortBy(fn($escala) => $escala->culto->hr_inicio);
                                @endphp
                                <td class="p-2 vertical-top {{ $diaObj->isToday() ? 'bg-indigo-50/20' : '' }}">
                                    <div class="flex flex-col gap-2">
                                        @forelse ($escalasOrdenadas as $escala)
                                            <a href="{{ route('perfil.coordenador.igreja.escala.show', ['coordenador'=> $coordenador, 'igreja' => $igreja, 'escala' => $escala, 'data' => $diaStr, 'culto_id' => $escala->culto->id]) }}"
                                               class="relative p-2 rounded-xl border border-gray-100 bg-white hover:border-indigo-300 hover:shadow-sm transition-all text-center">
                                                {{-- Lógica da Bola Piscante --}}
                                                @if($escala->status === StatusEscala::ESCALADO)
                                                    {{-- Amarelo para Pendente (Escalado mas não confirmado) --}}
                                                    <span class="absolute top-1 right-1 flex h-2 w-2">
                                                        <span class="absolute -top-2 -right-2 bg-amber-500 w-5 h-5 rounded-full border-2 border-white animate-pulse"></span>
                                                        
                                                    </span>
                                                @elseif($escala->status === StatusEscala::NAO_CONFIRMADO)
                                                    {{-- Vermelho para Não Confirmado --}}
                                                    <span class="absolute top-1 right-1 flex h-2 w-2">
                                                        <span class="absolute -top-2 -right-2 bg-red-500 w-5 h-5 rounded-full border-2 border-white animate-pulse"></span>
                                                    </span>
                                                @endif
                                                <span class="block text-[10px] font-black text-indigo-500 leading-none mb-1 uppercase">{{ $escala->professor->nome ?? 'S/ Prof' }}</span>
                                                <span class="block text-[8px] font-black text-indigo-400 leading-none mb-1 uppercase">Apoio: {{ $escala->apoio->primeiro_nome ?? 'S/ Apoio' }}</span>
                                                <div class="flex items-center justify-center gap-1">
                                                    <span class="text-[9px] font-bold text-gray-400 uppercase">{{ $escala->culto->nome }}</span>
                                                    <span class="text-[9px] font-black text-gray-900">{{ \Carbon\Carbon::parse($escala->culto->hr_inicio)->format('H:i') }}</span>
                                                </div>
                                            </a>
                                        @empty
                                            <a href="{{ route('perfil.coordenador.igreja.escala.create', ['coordenador' => $coordenador, 'igreja' => $igreja, 'classe_id' => $classe->id, 'dt_escala' => $diaStr]) }}"
                                               class="py-2 flex items-center justify-center text-gray-200 hover:text-indigo-400 hover:bg-indigo-50 rounded-xl border border-dashed border-transparent hover:border-indigo-100 transition-all">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                                            </a>
                                        @endforelse
                                    </div>
                                </td>
                            @endfor
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </section>

    <section>
        <div class="flex items-center gap-2 mb-6">
            <span class="w-2 h-6 bg-emerald-500 rounded-full"></span>
            <h2 class="text-xl font-bold text-gray-800">Eventos Especiais</h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            @forelse($eventosSemana as $evento)
                <div class="bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden">
                    <div class="p-4 bg-emerald-50/50 border-b border-emerald-100 flex justify-between items-center">
                        <div>
                            <h3 class="font-extrabold text-gray-800">{{ $evento->nome }}</h3>
                            <p class="text-xs font-bold text-emerald-600 uppercase tracking-tighter">{{ $evento->dt_inicio_formatado }} às {{ $evento->hora_inicio_formatado }}</p>
                        </div>
                        <a href="{{ route('perfil.coordenador.igreja.escala.evento.create', ['coordenador' => $coordenador, 'igreja' => $igreja, 'evento' => $evento]) }}" class="p-2 bg-emerald-600 text-white rounded-xl hover:bg-emerald-700 transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
                        </a>
                    </div>
                    <div class="p-4">
                        @if($evento->escalaEventos->isNotEmpty())
                            <div class="space-y-3">
                                @foreach($evento->escalaEventos as $escala_evento)
                                    <div class="flex items-center justify-between group">
                                        <div class="flex flex-col">
                                            <span class="text-sm font-extrabold text-gray-700">{{ $escala_evento->professor->nome ?? '-' }}</span>
                                            <span class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">{{ $escala_evento->classe->nome ?? 'Geral' }}</span>
                                        </div>
                                        <div class="flex items-center gap-2">
                                            <span class="text-[10px] font-black uppercase px-2 py-0.5 rounded-lg bg-gray-100 text-gray-500 italic">{{ $escala_evento->status_label }}</span>
                                            <div class="flex opacity-0 group-hover:opacity-100 transition-opacity">
                                                <form action="{{ route('perfil.coordenador.igreja.escala.evento.lancar.presenca', ['coordenador' => $coordenador, 'igreja' => $igreja, 'evento' => $evento, 'escala_evento' => $escala_evento, 'professor' => $escala_evento->professor->id ?? 0]) }}" method="post">
                                                    @csrf @method('PATCH')
                                                    <button class="p-1.5 text-emerald-600 hover:bg-emerald-50 rounded-lg"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg></button>
                                                </form>
                                                <a href="{{ route('perfil.coordenador.igreja.escala.evento.edit', ['coordenador' => $coordenador, 'igreja' => $igreja, 'evento' => $evento, 'escala_evento' => $escala_evento, 'professor' => $escala_evento->professor->id ?? 0]) }}" class="p-1.5 text-amber-600 hover:bg-amber-50 rounded-lg"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg></a>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <p class="text-xs text-gray-400 italic text-center py-4">Nenhum professor escalado.</p>
                        @endif
                    </div>
                </div>
            @empty
                <div class="col-span-full bg-gray-50 rounded-3xl p-12 border-2 border-dashed border-gray-200 text-center text-gray-400 font-bold">
                    Nenhum evento programado para esta semana.
                </div>
            @endforelse
        </div>
    </section>

    <div class="botao_centralizado">
        <a href="{{ route('perfil.coordenador.igreja.show', ['coordenador' => $coordenador, 'igreja' => $igreja]) }}" 
           class="botao_escuro">
            Voltar ao Painel
        </a>
    </div>
</main>

@endsection