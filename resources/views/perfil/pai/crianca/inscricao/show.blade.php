@extends('perfil.layouts.base')

@section('titulo', 'Detalhes da Inscrição')

@section('conteudo')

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
                </div>
                <p class="text-slate-500 mt-4 leading-relaxed font-medium">{{ $evento->descricao }}</p>
                
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mt-8">
                    <div class="bg-slate-50 p-3 rounded-2xl">
                        <p class="text-[10px] uppercase font-black text-slate-400">Data Início</p>
                        <p class="text-sm font-bold text-slate-700">{{ $evento->dt_inicio_formatado }}</p>
                    </div>
                    <div class="bg-slate-50 p-3 rounded-2xl">
                        <p class="text-[10px] uppercase font-black text-slate-400">Taxa</p>
                        <p class="text-sm font-bold text-emerald-600">{{ $evento->taxa_inscricao_formatado }}</p>
                    </div>
                    <div class="bg-slate-50 p-3 rounded-2xl">
                        <p class="text-[10px] uppercase font-black text-slate-400">Parcelamento</p>
                        <p class="text-sm font-bold text-slate-700">Até {{ $evento->parcelamento }}x</p>
                    </div>
                    <div class="bg-slate-50 p-3 rounded-2xl">
                        <p class="text-[10px] uppercase font-black text-slate-400">Local</p>
                        <p class="text-sm font-bold text-slate-700">{{ $evento->local }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-3xl shadow-sm border border-slate-200 overflow-hidden mb-8">
        <div class="flex flex-col md:flex-row">
            @if($inscricao->crianca->foto)
                <div class="md:w-1/3 h-64 md:h-auto overflow-hidden border-r border-slate-100">
                    <img src="{{ asset('storage/' . $inscricao->crianca->foto) }}" alt="Foto da Criança" class="w-full h-full object-cover">
                </div>
            @endif
            <div class="p-8 flex-1">
                <div class="flex flex-col md:flex-row md:justify-between md:items-center mb-6">
                    <div>
                        <span class="px-3 py-1 {{ $inscricao->isQuitado() ? 'bg-emerald-100 text-emerald-700' : 'bg-yellow-100 text-yellow-700' }} text-[10px] font-black uppercase tracking-widest rounded-full">
                            {{ $inscricao->status_pagamento_label }}
                        </span>
                        <h2 class="text-3xl font-black text-slate-800 tracking-tight mt-2">{{ $inscricao->crianca->nome }}</h2>
                    </div>
                    <div class="mt-4 md:mt-0 text-right">
                        <p class="text-[10px] uppercase font-black text-slate-400">Total Pago</p>
                        <p class="text-2xl font-black text-emerald-600">R$ {{ number_format($inscricao->total_pago, 2, ',', '.') }}</p>
                    </div>
                </div>

                <div class="grid grid-cols-2 md:grid-cols-3 gap-6">
                    <div class="space-y-4">
                        <h4 class="text-[11px] font-black text-indigo-500 uppercase tracking-wider">Dados Pessoais</h4>
                        <div class="bg-slate-50 p-3 rounded-2xl">
                            <p class="text-[10px] uppercase font-black text-slate-400">Idade</p>
                            <p class="text-sm font-bold text-slate-700">{{ $inscricao->crianca->idade ?? 'N/A' }} anos</p>
                        </div>
                        <div class="bg-slate-50 p-3 rounded-2xl">
                            <p class="text-[10px] uppercase font-black text-slate-400">Sexo</p>
                            <p class="text-sm font-bold text-slate-700">{{ $inscricao->crianca->sexo == 'M' ? 'Masculino' : 'Feminino' }}</p>
                        </div>
                    </div>

                    <div class="space-y-4">
                        <h4 class="text-[11px] font-black text-indigo-500 uppercase tracking-wider">Filiação</h4>
                        <div class="bg-slate-50 p-3 rounded-2xl border-l-4 border-pink-400">
                            <p class="text-[10px] uppercase font-black text-slate-400">Mãe</p>
                            <p class="text-sm font-bold text-slate-700">{{ $inscricao->crianca->mae->nome ?? 'Não informada' }}</p>
                        </div>
                        <div class="bg-slate-50 p-3 rounded-2xl border-l-4 border-blue-400">
                            <p class="text-[10px] uppercase font-black text-slate-400">Pai</p>
                            <p class="text-sm font-bold text-slate-700">{{ $inscricao->crianca->pai->nome ?? 'Não informado' }}</p>
                        </div>
                    </div>

                    <div class="space-y-4">
                        <h4 class="text-[11px] font-black text-indigo-500 uppercase tracking-wider">Organização</h4>
                        <div class="bg-slate-50 p-3 rounded-2xl">
                            <p class="text-[10px] uppercase font-black text-slate-400">Classe</p>
                            <p class="text-sm font-bold text-slate-700">{{ $inscricao->classe->nome ?? 'Não definida' }}</p>
                        </div>
                        <div class="bg-slate-50 p-3 rounded-2xl">
                            <p class="text-[10px] uppercase font-black text-slate-400">Igreja</p>
                            <p class="text-sm font-bold text-slate-700">{{ $inscricao->igreja->nome ?? 'N/A' }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-3xl shadow-sm border border-slate-200 overflow-hidden">
        <div class="p-8 border-b border-slate-100">
            <h3 class="text-xl font-black text-slate-800 tracking-tight">Cronograma de Pagamento</h3>
            <p class="text-slate-500 text-sm font-medium">Detalhes das parcelas e status de confirmação</p>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50">
                        <th class="px-8 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest">Nº Parcela</th>
                        <th class="px-8 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest">Vencimento</th>
                        <th class="px-8 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest">Valor</th>
                        <th class="px-8 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest">Status</th>
                        <th class="px-8 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest">Confirmação</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($inscricao->parcelas as $parcela)
                        <tr class="hover:bg-slate-50/50 transition-colors">
                            <td class="px-8 py-4 font-bold text-slate-700 text-sm">{{ $parcela->numero_parcela }}ª Parcela</td>
                            <td class="px-8 py-4 text-slate-600 text-sm font-medium">{{ \Carbon\Carbon::parse($parcela->dt_vencimento)->format('d/m/Y') }}</td>
                            <td class="px-8 py-4 font-black text-slate-800 text-sm">R$ {{ number_format($parcela->valor_parcela, 2, ',', '.') }}</td>
                            <td class="px-8 py-4">
                                <span class="px-2 py-1 rounded-lg text-[10px] font-black uppercase tracking-wider {{ $parcela->status->color() }}">
                                    {{ $parcela->status->label() }}
                                </span>
                            </td>
                            <td class="px-8 py-4">
                                @if($parcela->status == 'pago')
                                    Pago em {{ \Carbon\Carbon::parse($parcela->dt_pagamento)->format('d/m/Y') }} 
                                    via {{ $parcela->forma_pagamento }}
                                @else
                                    <a href="{{ route('perfil.pai.inscricao.anexar.comprovante.form', [$pai, $igreja, $evento, $inscricao, 'parcela_inscricao' => $parcela]) }}" 
                                        class="inline-flex items-center justify-center gap-2 px-6 py-3 bg-gradient-to-tr from-orange-500 to-amber-400 text-white text-xs font-black uppercase tracking-widest rounded-2xl shadow-lg shadow-orange-200 hover:shadow-orange-300 hover:-translate-y-0.5 transition-all duration-200 group">
                                        
                                        <svg class="w-5 h-5 text-white/80 group-hover:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path>
                                        </svg>
                                        
                                        <span>Enviar Comprovante</span>
                                    </a>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-8 flex justify-center gap-4">
        <a href="{{ url()->previous() }}" class="inline-flex items-center bg-slate-100 text-slate-600 font-black text-xs uppercase tracking-widest px-8 py-4 rounded-2xl hover:bg-slate-200 transition-all duration-200 shadow-sm">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            Voltar
        </a>
    </div>
</main>

@endsection