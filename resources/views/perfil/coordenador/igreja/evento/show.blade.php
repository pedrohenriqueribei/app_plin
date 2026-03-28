@extends('perfil.layouts.base')

@section('titulo', 'Detalhes do Evento')

@section('conteudo')
@php use App\Enums\StatusEscala; @endphp

<main class="max-w-6xl mx-auto px-4 pb-16 mt-24">

    <div class="bg-white rounded-3xl shadow-sm border border-slate-200 overflow-hidden mb-8">
        <div class="flex flex-col md:flex-row">
            @if($evento->banner)
                <div class="md:w-1/3 h-64 md:h-auto overflow-hidden">
                    <img src="{{ asset('storage/' . $evento->banner) }}" alt="Banner" class="w-full h-full object-cover">
                </div>
            @endif
            <div class="p-8 flex-1">
                <div class="flex justify-between items-start">
                    <div>
                        <span class="px-3 py-1 bg-indigo-100 text-indigo-700 text-[10px] font-black uppercase tracking-widest rounded-full">
                            {{ $evento->tipo_evento_enum }}
                        </span>
                        <h1 class="text-4xl font-black text-slate-800 tracking-tight mt-3">{{ $evento->nome }}</h1>
                    </div>
                    <div class="flex gap-2">
                        <a href="{{ route('perfil.coordenador.igreja.evento.edit', ['coordenador' => $coordenador, 'igreja' => $igreja, 'evento' => $evento]) }}" 
                           class="p-3 bg-slate-100 text-slate-600 rounded-2xl hover:bg-slate-200 transition-all shadow-sm flex items-center gap-2 font-bold text-sm">
                            <ion-icon name="create"></ion-icon>
                        </a>
                    </div>
                </div>
                <p class="text-slate-500 mt-4 leading-relaxed font-medium">{{ $evento->descricao }}</p>
                
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mt-8">
                    <div class="bg-slate-50 p-3 rounded-2xl">
                        <p class="text-[10px] uppercase font-black text-slate-400">Data Início</p>
                        <p class="text-sm font-bold text-slate-700">{{ $evento->dt_inicio_formatado }}</p>
                    </div>
                    <div class="bg-slate-50 p-3 rounded-2xl">
                        <p class="text-[10px] uppercase font-black text-slate-400">Hora Início</p>
                        <p class="text-sm font-bold text-slate-700">{{ $evento->hora_inicio_formatado }}</p>
                    </div>
                    
                    <div class="bg-slate-50 p-3 rounded-2xl">
                        <p class="text-[10px] uppercase font-black text-slate-400">Taxa</p>
                        <p class="text-sm font-bold text-emerald-600">{{ $evento->taxa_inscricao_formatado }}</p>
                    </div>
                    <div class="bg-slate-50 p-3 rounded-2xl border-2 border-dashed border-indigo-100 flex items-center justify-center">
                        <a href="{{ route('perfil.coordenador.igreja.evento.gestao.index', ['coordenador' => $coordenador, 'igreja' => $igreja, 'evento' => $evento]) }}" 
                           class="text-indigo-600 font-black text-[10px] uppercase flex items-center gap-1 hover:scale-105 transition-transform">
                            <ion-icon name="cash" class="text-lg"></ion-icon> Gestão Financeira
                        </a>
                    </div>
                    <div class="bg-slate-50 p-3 rounded-2xl">
                        <p class="text-[10px] uppercase font-black text-slate-400">Término</p>
                        <p class="text-sm font-bold text-slate-700">{{ $evento->dt_fim_formatado }}</p>
                    </div>
                    <div class="bg-slate-50 p-3 rounded-2xl">
                        <p class="text-[10px] uppercase font-black text-slate-400">Hora Término</p>
                        <p class="text-sm font-bold text-slate-700">{{ $evento->hora_fim_formatado }}</p>
                    </div>
                    <div class="bg-slate-50 p-3 rounded-2xl">
                        <p class="text-[10px] uppercase font-black text-slate-400">Início das Inscrições</p>
                        <p class="text-sm font-bold text-slate-700">{{ $evento->dt_inicio_inscricoes_formatado }}</p>
                    </div>
                    <div class="bg-slate-50 p-3 rounded-2xl">
                        <p class="text-[10px] uppercase font-black text-slate-400">Fim das Inscrições</p>
                        <p class="text-sm font-bold text-slate-700">{{ $evento->dt_limite_inscricoes_formatado }}</p>
                    </div>
                    <div class="bg-slate-50 p-3 rounded-2xl">
                        <p class="text-[10px] uppercase font-black text-slate-400">Check-in</p>
                        <p class="text-sm font-bold text-slate-700">{{ $evento->checkin_somente_inscritos_label }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <!-- Equipes -->
        <div class="bg-white rounded-3xl shadow-sm border border-slate-200 overflow-hidden mb-8">
            <div class="p-6 border-b border-slate-100 flex justify-between items-center">
                <h2 class="text-lg font-black text-slate-700 flex items-center gap-2">
                    <ion-icon name="people" class="text-blue-500"></ion-icon> Equipes de Trabalho
                </h2>
                <a href="{{ route('perfil.coordenador.igreja.evento.equipe.create', ['coordenador' => $coordenador, 'igreja' => $igreja, 'evento' => $evento]) }}" 
                    class="px-4 py-2 bg-blue-600 text-white text-[10px] font-black uppercase rounded-full shadow-lg shadow-blue-100 hover:bg-blue-700 transition-all">
                    Nova Equipe
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <tbody class="divide-y divide-slate-100">
                        @forelse($evento->equipes as $equipe)
                            <tr class="hover:bg-slate-50 transition-colors">
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-4">
                                        <a href="{{ route('perfil.coordenador.igreja.evento.equipe.show', ['coordenador' => $coordenador, 'igreja' => $igreja, 'evento' => $evento, 'equipe' => $equipe]) }}">
                                            <p>{{ $equipe->nome }}</p>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr><td class="px-6 py-8 text-center text-slate-400 font-medium">Nenhuma equipe.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>

        <!-- Escala de professores -->
        <div class="bg-white rounded-3xl shadow-sm border border-slate-200 overflow-hidden mb-8">
            <div class="p-6 border-b border-slate-100 flex justify-between items-center">
                <h2 class="text-lg font-black text-slate-700 flex items-center gap-2">
                    <ion-icon name="school" class="text-blue-500"></ion-icon> Escala de Professores
                </h2>
                <a href="{{ route('perfil.coordenador.igreja.escala.evento.create', ['coordenador' => $coordenador, 'igreja' => $igreja, 'evento' => $evento]) }}" 
                class="px-4 py-2 bg-blue-600 text-white text-[10px] font-black uppercase rounded-full shadow-lg shadow-blue-100 hover:bg-blue-700 transition-all">
                    Escalar Novo
                </a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <tbody class="divide-y divide-slate-100">
                        @forelse($evento->escalaEventos as $escala_evento)
                            <tr class="hover:bg-slate-50 transition-colors">
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-4">
                                        <img src="{{ $escala_evento->classe->foto ? asset('storage/' . $escala_evento->classe->foto) : asset('images/default_class.png') }}" 
                                            class="w-12 h-12 rounded-xl object-cover shadow-sm">
                                        <div>
                                            <p class="font-black text-slate-700 leading-none">{{ $escala_evento->professor->nome }}</p>
                                            <p class="text-xs text-slate-400 mt-1">{{ $escala_evento->classe->nome }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="px-3 py-1 bg-slate-100 text-slate-600 text-[9px] font-black uppercase rounded-full">
                                        {{ $escala_evento->status_label }}
                                    </span>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-2">
                                        <form action="{{ route('perfil.coordenador.igreja.escala.evento.lancar.presenca', ['coordenador' => $coordenador, 'igreja' => $igreja, 'evento' => $evento, 'escala_evento' => $escala_evento, 'professor' => $escala_evento->professor->id]) }}" method="post">
                                            @csrf @method('PATCH')
                                            <button title="Presente" class="w-8 h-8 rounded-full bg-emerald-50 text-emerald-600 flex items-center justify-center hover:bg-emerald-500 hover:text-white transition-all"><ion-icon name="checkmark"></ion-icon></button>
                                        </form>
                                        <form action="{{ route('perfil.coordenador.igreja.escala.evento.lancar.falta', ['coordenador' => $coordenador, 'igreja' => $igreja, 'evento' => $evento, 'escala_evento' => $escala_evento, 'professor' => $escala_evento->professor->id]) }}" method="post">
                                            @csrf @method('PATCH')
                                            <button title="Falta" class="w-8 h-8 rounded-full bg-rose-50 text-rose-600 flex items-center justify-center hover:bg-rose-500 hover:text-white transition-all"><ion-icon name="close"></ion-icon></button>
                                        </form>
                                        <form action="{{ route('perfil.coordenador.igreja.escala.evento.cancelar', ['coordenador' => $coordenador, 'igreja' => $igreja, 'evento' => $evento, 'escala_evento' => $escala_evento, 'professor' => $escala_evento->professor->id]) }}" method="post">
                                            @csrf @method('DELETE')
                                            <button title="Excluir da Escala" class="w-8 h-8 rounded-full bg-slate-50 text-slate-400 flex items-center justify-center hover:bg-slate-800 hover:text-white transition-all"><ion-icon name="trash"></ion-icon></button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td class="px-6 py-8 text-center text-slate-400 font-medium">Nenhum professor escalado.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        
        <div class="bg-white rounded-3xl shadow-sm border border-slate-200 overflow-hidden">
            <div class="p-6 border-b border-slate-100 flex justify-between items-center bg-blue-50/30">
                <h2 class="text-lg font-black text-slate-700 flex items-center gap-2">
                    <x-heroicon-s-qr-code class="text-blue-600"/> Check-ins
                </h2>
                <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">{{ $evento->checkins->count() }} total</span>
            </div>
            <div class="max-h-[400px] overflow-y-auto">
                <table class="w-full text-left">
                    <tbody class="divide-y divide-slate-100">
                        @forelse($evento->checkins as $checkin)
                            <tr class="hover:bg-slate-50 transition-colors">
                                <td class="px-4 py-3">
                                    <div class="flex items-center gap-3">
                                        <img src="{{ $checkin->crianca->foto ? asset('storage/' . $checkin->crianca->foto) : asset('images/default_kid.png') }}" class="w-10 h-10 rounded-full object-cover">
                                        <div>
                                            <p class="text-xs font-black text-slate-700">{{ $checkin->crianca->nome }}</p>
                                            <p class="text-[10px] text-slate-400">{{ $checkin->created_at->format('H:i') }} • {{ $checkin->classe->nome }}</p>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td class="px-6 py-8 text-center text-slate-400 text-xs">Aguardando check-ins...</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="bg-white rounded-3xl shadow-sm border border-slate-200 overflow-hidden">
            <div class="p-6 border-b border-slate-100 flex justify-between items-center bg-emerald-50/30">
                <h2 class="text-lg font-black text-slate-700 flex items-center gap-2">
                    <ion-icon name="basketball" class="text-blue-500 w-8 h-8"></ion-icon> Inscrições
                    
                </h2>
                <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">{{ $evento->inscricoes->count() }} crianças</span>
            </div>
            <div class="max-h-[400px] overflow-y-auto">
                <table class="w-full text-left">
                    <tbody class="divide-y divide-slate-100">
                        @forelse($evento->inscricoes as $inscricao)
                            <tr class="hover:bg-slate-50 transition-colors">
                                <td class="px-4 py-3">
                                    <div class="flex items-center justify-between">
                                        <div class="flex items-center gap-3">
                                            <img src="{{ $inscricao->crianca->foto ? asset('storage/' . $inscricao->crianca->foto) : asset('images/default_kid.png') }}" class="w-10 h-10 rounded-full object-cover">
                                            <div>
                                                <p class="text-xs font-black text-slate-700">{{ $inscricao->crianca->nome }}</p>
                                                <p class="text-[9px] font-bold {{ $inscricao->status_pagamento_label == 'Pago' ? 'text-emerald-500' : 'text-amber-500' }} uppercase">{{ $inscricao->status_pagamento_label }}</p>
                                            </div>
                                        </div>
                                        <div class="flex gap-1">
                                            <form action="{{ route('perfil.coordenador.igreja.inscricao.confirmar.pagamento', ['coordenador' => $coordenador, 'igreja' => $igreja, 'inscricao' => $inscricao]) }}" method="POST">
                                                @csrf @method('PUT')
                                                <button class="text-[10px] bg-emerald-100 text-emerald-700 px-2 py-1 rounded-lg font-bold hover:bg-emerald-200 transition-all">Pagar</button>
                                            </form>
                                            <a href="{{ route('perfil.coordenador.igreja.inscricao.comprovante', ['coordenador' => $coordenador, 'igreja' => $igreja, 'inscricao' => $inscricao ]) }}" class="text-[10px] bg-slate-100 text-slate-600 px-2 py-1 rounded-lg font-bold hover:bg-slate-200 transition-all">Ver</a>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td class="px-6 py-8 text-center text-slate-400 text-xs">Nenhuma inscrição ainda.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="mt-12 flex flex-col md:flex-row items-center justify-between gap-4">
        <a href="{{ route('perfil.coordenador.igreja.show', ['coordenador' => $coordenador, 'igreja' => $igreja]) }}" 
           class="flex items-center gap-2 text-slate-400 hover:text-slate-600 transition-colors font-bold text-sm">
            <ion-icon name="arrow-back-outline"></ion-icon> Voltar para Igreja
        </a>

        <form action="{{ route('perfil.coordenador.igreja.evento.destroy', ['coordenador' => $coordenador, 'igreja' => $igreja, 'evento' => $evento ]) }}" 
              method="post" onsubmit="return confirm('Deseja realmente excluir este evento?');">
            @csrf @method('DELETE')
            <button type="submit" class="px-6 py-3 bg-red-50 text-red-600 hover:bg-red-600 hover:text-white transition-all rounded-2xl font-bold text-xs uppercase tracking-widest flex items-center gap-2">
                <ion-icon name="trash-outline"></ion-icon> Excluir Evento
            </button>
        </form>
    </div>
</main>
@endsection