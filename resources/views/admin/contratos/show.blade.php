@extends('layouts.simples')

@section('titulo', 'Contrato')

@section('conteudo')

<div class="mx-auto bg-grey-400 mt-24">
    
    <!--Screen-->
    <div class="min-h-screen flex flex-col"> 
        
        <div class="flex flex-1">
            @component('admin._component._menu.barra_lateral')
            @endcomponent
            
            <!--Main-->
            <main class="bg-white-300 flex-1 p-3 overflow-hidden bg-white m-3 rounded shadow ">
                @component('msg_feedback_session')
                @endcomponent
    
                <h2 class="titulo-1">📄  Contrato nº {{ $contrato->id }}</h2>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div><span class="font-semibold text-gray-600">Nome:</span> {{ $contrato->nome_contrato ?? '—' }}</div>
                    <div><span class="font-semibold text-gray-600">Descrição:</span> {{ $contrato->descricao }}</div>
                    <div><span class="font-semibold text-gray-600">Tipo:</span> {{ $contrato->tipo_contrato }}</div>
                    <div><span class="font-semibold text-gray-600">Data do Contrato:</span> {{ \Carbon\Carbon::parse($contrato->data_contrato)->format('d/m/Y') }}</div>
                    <div><span class="font-semibold text-gray-600">Início:</span> {{ \Carbon\Carbon::parse($contrato->inicio_contrato)->format('d/m/Y') }}</div>
                    <div><span class="font-semibold text-gray-600">Término:</span> {{ $contrato->termino_contrato ? \Carbon\Carbon::parse($contrato->termino_contrato)->format('d/m/Y') : '—' }}</div>
                    <div><span class="font-semibold text-gray-600">Status:</span> {{ ucfirst($contrato->status_contrato) }}</div>
                    <div><span class="font-semibold text-gray-600">Data de Pagamento:</span> {{ $contrato->dt_pagamento ? \Carbon\Carbon::parse($contrato->dt_pagamento)->format('d/m/Y') : '—' }}</div>
                    <div><span class="font-semibold text-gray-600">Valor:</span> R$ {{ number_format($contrato->vl_contrato, 2, ',', '.') }}</div>
                    <div><span class="font-semibold text-gray-600">Pagamento:</span> {{ ucfirst($contrato->condicao_pagamento ?? '—') }}</div>
                    <div><span class="font-semibold text-gray-600">Parcelas:</span> {{ $contrato->quantidade_parcelas }}</div>
                    <div><span class="font-semibold text-gray-600">Valor da Parcela:</span> R$ {{ number_format($contrato->vl_parcela, 2, ',', '.') }}</div>
                    <div><span class="font-semibold text-gray-600">Status Pagamento:</span> {{ ucfirst($contrato->status_pagamento) }}</div>
                    <div><span class="font-semibold text-gray-600">Responsável:</span> {{ $contrato->nome_responsavel ?? '—' }}</div>
                    <div><span class="font-semibold text-gray-600">Telefone:</span> {{ $contrato->telefone ?? '—' }}</div>
                    <div><span class="font-semibold text-gray-600">Igreja:</span> {{ $contrato->igreja->nome ?? '—' }}</div>
                    <div><span class="font-semibold text-gray-600">Coordenador:</span> {{ $contrato->coordenador->nome ?? '—' }}</div>
                </div>

                <div class="mt-6">
                    <h3 class="text-lg font-semibold text-gray-700">📌 Informações adicionais</h3>
                    <p class="text-gray-600 whitespace-pre-line">{{ $contrato->informacoes_adicionais }}</p>

                    <h3 class="text-lg font-semibold text-gray-700 mt-4">📜 Cláusulas</h3>
                    <p class="text-gray-600 whitespace-pre-line">{{ $contrato->clausulas }}</p>

                    <h3 class="text-lg font-semibold text-gray-700 mt-4">📝 Observações</h3>
                    <p class="text-gray-600 whitespace-pre-line">{{ $contrato->observacoes }}</p>
                </div>

                <hr class="my-6">

                <h3 class="text-xl font-bold text-gray-800">📊 Parcelas</h3>
                <div class="overflow-x-auto mt-4">
                    <table class="w-full text-sm text-left text-gray-600 border border-gray-300">
                        <thead class="bg-gray-100 text-gray-700 uppercase">
                            <tr>
                                <th class="px-3 py-2">#</th>
                                <th class="px-3 py-2">Valor</th>
                                <th class="px-3 py-2">Vencimento</th>
                                <th class="px-3 py-2">Pagamento</th>
                                <th class="px-3 py-2">Forma</th>
                                <th class="px-3 py-2">Status</th>
                                <th class="px-3 py-2">Ações</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($contrato->parcelas as $parcela)
                                <tr class="border-t">
                                    <td class="px-3 py-2">{{ $loop->iteration }}</td>
                                    <td class="px-3 py-2">R$ {{ number_format($parcela->vl_parcela, 2, ',', '.') }}</td>
                                    <td class="px-3 py-2">{{ $parcela->dt_vencimento ? \Carbon\Carbon::parse($parcela->dt_vencimento)->format('d/m/Y') : '—' }}</td>
                                    <td class="px-3 py-2">{{ $parcela->dt_pagemento ? \Carbon\Carbon::parse($parcela->dt_pagemento)->format('d/m/Y') : '—' }}</td>
                                    <td class="px-3 py-2">{{ $parcela->forma_pagamento ?? '—' }}</td>
                                    <td class="px-3 py-2">{{ ucfirst($parcela->status) }}</td>
                                    <td class="px-3 py-2">
                                        <form action="{{ route('admin.parcela.pagar', ['parcela_contrato' => $parcela]) }}" method="POST" class="space-y-6">
                                            @csrf
                                            @method('PATCH')    
                                            
                                            <!-- Botão de submit -->
                                            <div>
                                                <button type="submit"
                                                        class="rounded-md bg-green-600 py-1 px-2.5 border border-transparent text-center text-sm text-white transition-all shadow-sm hover:shadow focus:bg-green-500 focus:shadow-none active:bg-green-500 hover:bg-green-500 active:shadow-none disabled:pointer-events-none disabled:opacity-50 disabled:shadow-none"">
                                                    Pagar
                                                </button>
                                            </div>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-3 py-2 text-center text-gray-500">Nenhuma parcela cadastrada.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>


                <br>
                <a href="{{ route('admin.contratos.index') }}" class="botao_verde">← Voltar para lista</a>
            </main>
        </div>
    </div>
</div>

@endsection