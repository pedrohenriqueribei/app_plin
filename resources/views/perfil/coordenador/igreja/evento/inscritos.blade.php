@extends('perfil.layouts.base')

@section('titulo', 'Crianças Inscritas - ' . $evento->nome)

@section('conteudo')
@php 
    use App\Enums\StatusPagamento; 
@endphp

<main class="max-w-6xl mx-auto px-4 pb-16 mt-2">

    <!-- Header do Evento -->
    <div class="bg-white rounded-3xl shadow-sm border border-slate-200 p-6 mb-8 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
        <div>
            <div class="flex items-center gap-2 mb-1">
                <span class="px-3 py-1 bg-indigo-100 text-indigo-700 text-[10px] font-black uppercase tracking-widest rounded-full">
                    {{ $evento->tipo_evento_enum }}
                </span>
                <span class="text-xs font-bold text-slate-400">
                    {{ $evento->dt_inicio_formatado }}
                </span>
            </div>
            <h1 class="text-3xl font-black text-slate-800 tracking-tight">Crianças Inscritas</h1>
            <p class="text-slate-500 font-medium text-sm mt-0.5">Evento: <strong class="text-slate-700">{{ $evento->nome }}</strong></p>
        </div>

        <div class="flex items-center gap-3">

            <!-- Botão Imprimir -->
            <button onclick="window.print()" 
            class="inline-flex items-center gap-2 px-5 py-2.5 bg-slate-800 text-white text-xs font-black uppercase tracking-wider rounded-2xl shadow-sm hover:bg-slate-900 hover:scale-105 transition-all">
                <ion-icon name="print" class="text-base"></ion-icon> Imprimir Lista
            </button>

            <a href="{{ route('perfil.coordenador.igreja.evento.show', ['coordenador' => $coordenador, 'igreja' => $igreja, 'evento' => $evento]) }}" 
               class="px-4 py-2 bg-slate-100 text-slate-600 rounded-2xl hover:bg-slate-200 transition-all font-bold text-xs uppercase tracking-wider flex items-center gap-2">
                <ion-icon name="arrow-back" class="text-base"></ion-icon>
                Voltar ao Evento
            </a>
        </div>
    </div>

    <!-- Cards de Métricas / Resumo -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
        <div class="bg-white p-5 rounded-3xl border border-slate-200 shadow-sm flex items-center gap-4">
            <div class="w-12 h-12 bg-blue-50 text-blue-600 rounded-2xl flex items-center justify-center text-xl">
                <ion-icon name="people"></ion-icon>
            </div>
            <div>
                <p class="text-[10px] uppercase font-black text-slate-400 tracking-wider">Total Inscritos</p>
                <p class="text-2xl font-black text-slate-800">{{ $evento->inscricoes->count() }}</p>
            </div>
        </div>

        <div class="bg-white p-5 rounded-3xl border border-slate-200 shadow-sm flex items-center gap-4">
            <div class="w-12 h-12 bg-emerald-50 text-emerald-600 rounded-2xl flex items-center justify-center text-xl">
                <ion-icon name="checkmark-circle"></ion-icon>
            </div>
            <div>
                <p class="text-[10px] uppercase font-black text-slate-400 tracking-wider">Check-in Realizado</p>
                <p class="text-2xl font-black text-slate-800">
                    {{ $evento->inscricoes->filter(fn($i) => $evento->checkins->pluck('crianca_id')->contains($i->crianca_id))->count() }}
                </p>
            </div>
        </div>

        <div class="bg-white p-5 rounded-3xl border border-slate-200 shadow-sm flex items-center gap-4">
            <div class="w-12 h-12 bg-teal-50 text-teal-600 rounded-2xl flex items-center justify-center text-xl">
                <ion-icon name="cash"></ion-icon>
            </div>
            <div>
                <p class="text-[10px] uppercase font-black text-slate-400 tracking-wider">Pagamentos Concluídos</p>
                <p class="text-2xl font-black text-slate-800">
                    {{ $evento->inscricoes->where('status_pagamento', StatusPagamento::CONCLUIDO)->count() }}
                </p>
            </div>
        </div>

        <div class="bg-white p-5 rounded-3xl border border-slate-200 shadow-sm flex items-center gap-4">
            <div class="w-12 h-12 bg-amber-50 text-amber-600 rounded-2xl flex items-center justify-center text-xl">
                <ion-icon name="time"></ion-icon>
            </div>
            <div>
                <p class="text-[10px] uppercase font-black text-slate-400 tracking-wider">Pagamento Pendente</p>
                <p class="text-2xl font-black text-slate-800">
                    {{ $evento->inscricoes->where('status_pagamento', StatusPagamento::PENDENTE)->count() }}
                </p>
            </div>
        </div>
    </div>

    <!-- Tabela Principal de Crianças Inscritas -->
    <div class="bg-white rounded-3xl shadow-sm border border-slate-200 overflow-hidden">
        
        <div class="p-6 border-b border-slate-100 flex flex-col md:flex-row justify-between items-start md:items-center gap-4 bg-slate-50/50">
            <div class="flex items-center gap-3">
                <div class="p-2 bg-indigo-100 text-indigo-600 rounded-xl flex items-center justify-center">
                    <ion-icon name="list" class="text-xl"></ion-icon>
                </div>
                <div>
                    <h2 class="text-lg font-black text-slate-800 tracking-tight">Relação de Inscritos</h2>
                    <p class="text-xs text-slate-500 font-medium">Lista detalhada dos participantes do evento</p>
                </div>
            </div>

            <!-- Filtros e Busca Simplificados -->
            <div class="flex items-center gap-2 w-full md:w-auto">
                <div class="relative w-full md:w-64">
                    <input type="text" id="searchInput" onkeyup="filterTable()" placeholder="Buscar por nome..." 
                           class="w-full pl-9 pr-4 py-2 bg-white border border-slate-200 rounded-xl text-xs font-medium focus:outline-none focus:ring-2 focus:ring-indigo-500 text-slate-700">
                    <ion-icon name="search" class="absolute left-3 top-2.5 text-slate-400 text-sm"></ion-icon>
                </div>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse" id="inscritosTable">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-100 text-[10px] uppercase font-black text-slate-400 tracking-wider">
                        <th class="px-6 py-4">Criança / Classe</th>
                        <th class="px-6 py-4">Responsáveis</th>
                        <th class="px-6 py-4">Status Pagamento</th>
                        <th class="px-6 py-4">Check-in</th>
                        <th class="px-6 py-4 text-right">Ação</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($evento->inscricoes as $inscricao)
                        @php
                            $fezCheckin = $evento->checkins->pluck('crianca_id')->contains($inscricao->crianca_id);
                            $registroCheckin = $fezCheckin ? $evento->checkins->firstWhere('crianca_id', $inscricao->crianca_id) : null;
                        @endphp
                        <tr class="hover:bg-slate-50/80 transition-colors">
                            
                            <!-- Dados da Criança -->
                            <td class="px-6 py-4">
                                <a href="{{ route('perfil.coordenador.igreja.inscricao.show', ['coordenador' => $coordenador, 'igreja' => $igreja, 'inscricao' => $inscricao]) }}" 
                                   class="inline-flex items-center gap-1 px-3 py-1.5 bg-slate-100 text-slate-600 hover:bg-orange-300 hover:text-white hover:scale-125 rounded-xl transition-all font-bold text-xs">
                                
                                    <div class="flex items-center gap-3">
                                        <img src="{{ $inscricao->crianca->foto ? asset('storage/' . $inscricao->crianca->foto) : asset('images/default_kid.png') }}" 
                                            class="w-11 h-11 rounded-full object-cover shadow-sm border border-slate-100">
                                        <div>
                                            <p class="font-black text-slate-800 text-sm kid-name">{{ $inscricao->crianca->nome }}</p>
                                            <p class="text-xs text-slate-400 font-medium">
                                                {{ $inscricao->classe->nome ?? 'Sem classe' }} 
                                                @if($inscricao->crianca->data_nascimento)
                                                    • {{ \Carbon\Carbon::parse($inscricao->crianca->data_nascimento)->age }} anos
                                                @endif
                                            </p>
                                        </div>
                                    </div>
                                </a>
                            </td>

                            <!-- Responsáveis -->
                            <td class="px-6 py-4">
                                <div class="text-xs">
                                    @if($inscricao->mae)
                                        <p class="font-bold text-slate-700 flex items-center gap-1">
                                            <span class="text-[9px] px-1.5 py-0.5 bg-rose-50 text-rose-600 rounded-md font-black uppercase">Mãe</span>
                                            {{ $inscricao->mae->nome }}
                                        </p>
                                    @endif
                                    @if($inscricao->pai)
                                        <p class="font-bold text-slate-700 flex items-center gap-1 mt-0.5">
                                            <span class="text-[9px] px-1.5 py-0.5 bg-blue-50 text-blue-600 rounded-md font-black uppercase">Pai</span>
                                            {{ $inscricao->pai->nome }}
                                        </p>
                                    @endif
                                    @if(!$inscricao->mae && !$inscricao->pai)
                                        <p class="text-slate-400 italic">Não informado</p>
                                    @endif
                                </div>
                            </td>

                            <!-- Status de Pagamento -->
                            <td class="px-6 py-4">
                                @switch($inscricao->status_pagamento)
                                    @case(StatusPagamento::CONCLUIDO)
                                        <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-emerald-100 text-emerald-700 text-[10px] font-black uppercase tracking-wider rounded-full">
                                            <span class="w-1.5 h-1.5 bg-emerald-500 rounded-full"></span>
                                            {{ $inscricao->status_pagamento_label }}
                                        </span>
                                        @break

                                    @case(StatusPagamento::PENDENTE)
                                        <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-amber-100 text-amber-700 text-[10px] font-black uppercase tracking-wider rounded-full">
                                            <span class="w-1.5 h-1.5 bg-amber-500 rounded-full"></span>
                                            {{ $inscricao->status_pagamento_label }}
                                        </span>
                                        @break

                                    @case(StatusPagamento::ISENTO)
                                    @case(StatusPagamento::GRATUITO)
                                        <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-blue-100 text-blue-700 text-[10px] font-black uppercase tracking-wider rounded-full">
                                            <span class="w-1.5 h-1.5 bg-blue-500 rounded-full"></span>
                                            {{ $inscricao->status_pagamento_label }}
                                        </span>
                                        @break

                                    @default
                                        <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-rose-100 text-rose-700 text-[10px] font-black uppercase tracking-wider rounded-full">
                                            <span class="w-1.5 h-1.5 bg-rose-500 rounded-full"></span>
                                            {{ $inscricao->status_pagamento_label }}
                                        </span>
                                @endswitch
                            </td>

                            <!-- Check-in -->
                            <td class="px-6 py-4">
                                @if($fezCheckin)
                                    <div class="flex items-center gap-2">
                                        <div class="w-7 h-7 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center text-base">
                                            <ion-icon name="checkmark-done"></ion-icon>
                                        </div>
                                        <div>
                                            <p class="text-xs font-bold text-emerald-600">Presente</p>
                                            <p class="text-[10px] text-slate-400 font-medium">
                                                {{ $registroCheckin ? $registroCheckin->created_at->format('H:i') : '' }}
                                            </p>
                                        </div>
                                    </div>
                                @else
                                    <div class="flex items-center gap-2">
                                        <div class="w-7 h-7 rounded-full bg-slate-100 text-slate-400 flex items-center justify-center text-base">
                                            <ion-icon name="ellipse-outline"></ion-icon>
                                        </div>
                                        <p class="text-xs font-bold text-slate-400">Ausente</p>
                                    </div>
                                @endif
                            </td>

                            <!-- Ações -->
                            <td class="px-6 py-4 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    @php
                                        // Verifica se esta criança já realizou check-in neste evento
                                        $checkinFeito = $evento->checkIns->where('crianca_id', $inscricao->crianca_id)->first();
                                    @endphp

                                    @if(!$checkinFeito)
                                        <!-- Botão para Realizar o Check-in -->
                                        <form action="{{ route('perfil.coordenador.igreja.evento.checkin.store', ['coordenador' => $coordenador, 'igreja' => $igreja, 'evento' => $evento, 'inscricao' => $inscricao]) }}" method="POST">
                                            @csrf
                                            <button type="submit" 
                                                    class="inline-flex items-center gap-1.5 px-3 py-2 bg-blue-50 text-blue-600 text-[10px] font-black uppercase tracking-wider rounded-xl hover:bg-blue-600 hover:text-white transition-all shadow-sm hover:scale-125"
                                                    title="Realizar Check-in">
                                                <ion-icon name="checkmark-circle-outline" class="text-base"></ion-icon> Check-in
                                            </button>
                                        </form>
                                    @else
                                        <!-- Indicador caso já tenha feito check-in -->
                                        <span class="inline-flex items-center gap-1 px-3 py-2 bg-emerald-50 text-emerald-600 text-[10px] font-black uppercase tracking-wider rounded-xl">
                                            <ion-icon name="checkmark" class="text-base"></ion-icon> Feito
                                        </span>
                                    @endif

                                    
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center">
                                <div class="flex flex-col items-center gap-2">
                                    <ion-icon name="accessibility-outline" class="text-4xl text-slate-300"></ion-icon>
                                    <p class="text-slate-400 font-medium text-sm">Nenhuma criança inscrita até o momento.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Botão de Voltar ao Rodapé -->
    <div class="mt-8 flex justify-start">
        <a href="{{ route('perfil.coordenador.igreja.evento.show', ['coordenador' => $coordenador, 'igreja' => $igreja, 'evento' => $evento]) }}" 
           class="flex items-center gap-2 text-slate-400 hover:text-slate-600 transition-colors font-bold text-sm">
            <ion-icon name="arrow-back"></ion-icon> Voltar para Detalhes do Evento
        </a>
    </div>

</main>
@endsection

@section('scripts')
<script>
    function filterTable() {
        const input = document.getElementById('filtroInscritos'); // Ajustado para o ID do input
        const filter = input.value.toLowerCase();
        const table = document.getElementById('inscritosTable'); // Certifique-se de colocar id="inscritosTable" na sua <table>
        const rows = table.getElementsByTagName('tr');

        for (let i = 1; i < rows.length; i++) {
            const nameCell = rows[i].querySelector('.nome-crianca'); // Ajustado para a classe do nome
            if (nameCell) {
                const textValue = nameCell.textContent || nameCell.innerText;
                if (textValue.toLowerCase().indexOf(filter) > -1) {
                    rows[i].style.display = "";
                } else {
                    rows[i].style.display = "none";
                }
            }
        }
    }

    // Vinculando a função ao evento de digitação do input
    document.getElementById('filtroInscritos').addEventListener('keyup', filterTable);
</script>



@endsection