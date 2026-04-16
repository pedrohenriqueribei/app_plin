@extends('perfil.layouts.base')

@section('titulo', 'Detalhes do Evento')

@section('conteudo')
@php use App\Enums\StatusEscala; @endphp

<main class="max-w-6xl mx-auto px-4 pb-16 mt-2">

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

                    <div class="bg-slate-50 p-3 rounded-2xl">
                        <p class="text-[10px] uppercase font-black text-slate-400">Idade Mínima</p>
                        <p class="text-sm font-bold text-slate-700">{{ $evento->idade_min }} anos</p>
                    </div>
                    <div class="bg-slate-50 p-3 rounded-2xl">
                        <p class="text-[10px] uppercase font-black text-slate-400">Idade Máxima</p>
                        <p class="text-sm font-bold text-slate-700">{{ $evento->idade_max }} anos</p>
                    </div>
                    <div class="bg-slate-50 p-3 rounded-2xl">
                        <p class="text-[10px] uppercase font-black text-slate-400">Parcelamento em até</p>
                        <p class="text-sm font-bold text-slate-700">{{ $evento->parcelamento }}x</p>
                    </div>
                </div>
                <p class="text-slate-700 mt-4 leading-relaxed font-medium">Local: {{ $evento->local }}</p>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <!-- Equipes -->
        <div class="bg-white rounded-3xl shadow-sm border border-slate-200 overflow-hidden mb-8 transition-all hover:shadow-md">
            
            <div class="p-6 border-b border-slate-100 flex justify-between items-center bg-slate-50/50">
                <div class="flex items-center gap-3">
                    <div class="p-2 bg-blue-100 text-blue-600 rounded-lg flex items-center justify-center">
                        <ion-icon name="people" class="text-xl"></ion-icon>
                    </div>
                    <div>
                        <h2 class="text-lg font-black text-slate-800 tracking-tight">Equipes de Trabalho</h2>
                        <p class="text-xs text-slate-500 font-medium">Gestão de colaboradores</p>
                    </div>
                </div>
                
                <a href="{{ route('perfil.coordenador.igreja.evento.equipe.create', ['coordenador' => $coordenador, 'igreja' => $igreja, 'evento' => $evento]) }}" 
                    class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 text-white text-[11px] font-bold uppercase rounded-xl shadow-lg shadow-blue-200 hover:bg-blue-700 hover:-translate-y-0.5 transition-all">
                    <ion-icon name="add-circle" class="text-lg"></ion-icon>
                    Nova Equipe
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <tbody class="divide-y divide-slate-100">
                        @forelse($evento->equipes as $equipe)
                            <tr class="group hover:bg-blue-50/30 transition-all cursor-pointer">
                                <td class="px-6 py-4">
                                    <a href="{{ route('perfil.coordenador.igreja.evento.equipe.show', ['coordenador' => $coordenador, 'igreja' => $igreja, 'evento' => $evento, 'equipe' => $equipe]) }}" 
                                    class="flex items-center justify-between group-hover:no-underline">
                                        
                                        <div class="flex items-center gap-4">
                                            <div class="h-10 w-10 rounded-full bg-slate-100 flex items-center justify-center text-slate-500 group-hover:bg-blue-100 group-hover:text-blue-600 transition-colors">
                                                <span class="font-bold text-sm">{{ substr($equipe->nome, 0, 2) }}</span>
                                            </div>
                                            
                                            <div>
                                                <p class="font-bold text-slate-700 group-hover:text-blue-700 transition-colors">{{ $equipe->nome }}</p>
                                                <p class="text-xs text-slate-400 line-clamp-1">{{ $equipe->descricao ?? 'Sem descrição informada.' }}</p>
                                            </div>
                                        </div>

                                        <div class="flex items-center gap-4">
                                            <span class="hidden md:flex items-center gap-1 px-2.5 py-1 rounded-full bg-slate-100 text-slate-500 text-[10px] font-bold uppercase tracking-wider group-hover:bg-white transition-colors">
                                                <ion-icon name="person"></ion-icon>
                                                {{ $equipe->integrantes->count() }}
                                            </span>
                                            
                                            <ion-icon name="chevron-forward" class="text-slate-300 group-hover:text-blue-400 transform group-hover:translate-x-1 transition-all"></ion-icon>
                                        </div>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td class="px-6 py-12 text-center">
                                    <div class="flex flex-col items-center gap-2">
                                        <ion-icon name="file-tray-outline" class="text-4xl text-slate-200"></ion-icon>
                                        <p class="text-slate-400 font-medium">Nenhuma equipe organizada para este evento.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($evento->equipes->isNotEmpty())
                <div class="p-4 bg-slate-50 border-t border-slate-100 text-center">
                    <a href="{{ route('perfil.coordenador.igreja.evento.equipe.index', ['coordenador' => $coordenador, 'igreja' => $igreja, 'evento' => $evento]) }}" 
                    class="text-xs font-bold text-slate-500 hover:text-blue-600 transition-colors uppercase tracking-widest">
                        Ver todas as equipes
                    </a>
                </div>
            @endif
        </div>

        <!-- Escala de professores -->
        <div class="bg-white rounded-3xl shadow-sm border border-slate-200 overflow-hidden mb-8">
            <div class="p-6 border-b border-slate-100 flex justify-between items-center">
                <h2 class="text-lg font-black text-slate-700 flex items-center gap-2">
                    <ion-icon name="school" class="text-blue-500"></ion-icon> Escala de Professores
                </h2>
                <a href="{{ route('perfil.coordenador.igreja.escala.evento.create', ['coordenador' => $coordenador, 'igreja' => $igreja, 'evento' => $evento]) }}" 
                class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 text-white text-[11px] font-bold uppercase rounded-xl shadow-lg shadow-blue-200 hover:bg-blue-700 hover:-translate-y-0.5 transition-all">
                    <ion-icon name="person-add" class="text-lg"></ion-icon>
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
                    <ion-icon name="basketball" class="text-yellow-500 w-8 h-8"></ion-icon> Inscrições
                    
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
                                        <a href="{{ route('perfil.coordenador.igreja.inscricao.show', ['coordenador' => $coordenador, 'igreja' => $igreja, 'inscricao' => $inscricao ]) }}" class="text-[10px] bg-slate-100 text-slate-600 px-2 py-1 rounded-lg font-bold hover:bg-slate-200 transition-all">
                                            <div class="flex items-center gap-3">
                                                <img src="{{ $inscricao->crianca->foto ? asset('storage/' . $inscricao->crianca->foto) : asset('images/default_kid.png') }}" class="w-10 h-10 rounded-full object-cover">
                                                <div>
                                                    <p class="text-xs font-black text-slate-700">{{ $inscricao->crianca->nome }}</p>
                                                    <p class="text-[9px] font-bold {{ $inscricao->status_pagamento_label == 'Pago' ? 'text-emerald-500' : 'text-amber-500' }} uppercase">{{ $inscricao->status_pagamento_label }}</p>
                                                </div>
                                            </div>
                                        </a>
                                        <div class="flex gap-1">
                                            y
                                        </div>
                                        <div class="flex gap-1">
                                            z
                                        </div>
                                        <div class="flex gap-1">
                                            x
                                            <!--
                                                <form action="{{ route('perfil.coordenador.igreja.inscricao.confirmar.pagamento', ['coordenador' => $coordenador, 'igreja' => $igreja, 'inscricao' => $inscricao]) }}" method="POST">
                                                    @csrf @method('PUT')
                                                    <button class="text-[10px] bg-emerald-100 text-emerald-700 px-2 py-1 rounded-lg font-bold hover:bg-emerald-200 transition-all">Pagar</button>
                                                </form>
                                            -->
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