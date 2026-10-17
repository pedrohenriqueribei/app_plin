@extends('perfil.layouts.base')

@section('titulo', 'Gestão de Inscrição')

@section('conteudo')

<main class="max-w-7xl mx-auto px-4 pb-16 mt-8">
    
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
        <div>
            <nav class="flex mb-2" aria-label="Breadcrumb">
                <ol class="inline-flex items-center space-x-2 text-[10px] font-black uppercase tracking-widest text-slate-400">
                    <li>
                        <a href="{{ route('perfil.coordenador.igreja.inscricao.index', [$coordenador, $coordenador->igreja]) }}">Inscrições</a>
                    </li>
                    <li><svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z"></path></svg></li>
                    <li class="text-indigo-500">ID #{{ $inscricao->id }}</li>
                </ol>
            </nav>
            <h1 class="text-3xl font-black text-slate-800 tracking-tight">Detalhes do Inscrito</h1>
        </div>
        
        <div class="flex gap-3">
            <!--
            <button class="inline-flex items-center px-5 py-2.5 bg-white border border-slate-200 text-slate-600 text-xs font-black uppercase tracking-widest rounded-xl hover:bg-slate-50 transition-all shadow-sm">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
                Imprimir Ficha
            </button>
            -->
            <a href="{{ route('perfil.coordenador.igreja.evento.show', ['coordenador' => $coordenador, 'igreja' => $coordenador->igreja, 'evento' => $inscricao->evento]) }}" class="inline-flex items-center px-5 py-2.5 bg-slate-800 text-white text-xs font-black uppercase tracking-widest rounded-xl hover:bg-slate-900 transition-all shadow-lg shadow-slate-200">
                Voltar
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        
        <div class="lg:col-span-8 space-y-8">
            
            <div class="bg-white rounded-[2rem] shadow-sm border border-slate-200 overflow-hidden">
                <div class="flex flex-col md:flex-row">
                    <div class="md:w-1/3 relative">
                        <img src="{{ $inscricao->crianca->foto ? asset('storage/' . $inscricao->crianca->foto) : 'https://ui-avatars.com/api/?name='.urlencode($inscricao->crianca->nome).'&background=6366f1&color=fff&size=512' }}" 
                             class="w-full h-full object-cover min-h-[250px]" alt="Foto">
                        <div class="absolute top-4 left-4">
                            <span class="px-3 py-1 bg-white/90 backdrop-blur text-[10px] font-black uppercase tracking-widest rounded-full shadow-sm">
                                {{ $inscricao->classe->nome ?? 'Sem Classe' }}
                            </span>
                        </div>
                    </div>
                    
                    <div class="p-8 flex-1">
                        <div class="mb-6">
                            <h3 class="text-[10px] font-black text-indigo-500 uppercase tracking-[0.2em] mb-1">Informações do Inscrito</h3>
                            <h2 class="text-3xl font-black text-slate-800 leading-none">{{ $inscricao->crianca->nome }}</h2>
                        </div>

                        <div class="grid grid-cols-2 gap-6">
                            <div>
                                <p class="text-[10px] uppercase font-black text-slate-400">Idade / Sexo</p>
                                <p class="text-sm font-bold text-slate-700">{{ $inscricao->crianca->idade }} anos ({{ $inscricao->crianca->sexo }})</p>
                            </div>
                            <div>
                                <p class="text-[10px] uppercase font-black text-slate-400">Igreja</p>
                                <p class="text-sm font-bold text-slate-700">{{ $inscricao->igreja->nome ?? 'Sede' }}</p>
                            </div>
                            <div class="col-span-2 p-4 bg-slate-50 rounded-2xl border border-slate-100">
                                <p class="text-[10px] uppercase font-black text-slate-400 mb-1">Responsáveis (Filiação)</p>
                                <div class="flex flex-col gap-1">
                                    <span class="text-sm font-bold text-slate-700 flex items-center">
                                        <div class="w-2 h-2 rounded-full bg-pink-400 mr-2"></div> Mãe: {{ $inscricao->crianca->mae->nome ?? 'N/D' }}
                                    </span>
                                    <span class="text-sm font-bold text-slate-700 flex items-center">
                                        <div class="w-2 h-2 rounded-full bg-blue-400 mr-2"></div> Pai: {{ $inscricao->crianca->pai->nome ?? 'N/D' }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-[2rem] shadow-sm border border-slate-200 overflow-hidden">
                <div class="px-8 py-6 border-b border-slate-100 flex justify-between items-center bg-slate-50/50">
                    <div>
                        <h3 class="text-lg font-black text-slate-800 tracking-tight">Fluxo de Pagamento</h3>
                        <p class="text-xs text-slate-500 font-medium">Controle de parcelas e recebimentos</p>
                    </div>
                    <div class="text-right">
                        <span class="text-[10px] font-black text-slate-400 uppercase block">Plano</span>
                        <span class="text-sm font-bold text-slate-700">{{ $inscricao->parcelamento }}x Parcelas</span>
                    </div>
                </div>
                
                <div class="overflow-x-auto">
                    <table class="w-full text-left">
                        <thead>
                            <tr class="text-[10px] font-black text-slate-400 uppercase tracking-widest border-b border-slate-100">
                                <th class="px-8 py-4">Parcela</th>
                                <th class="px-8 py-4">Vencimento</th>
                                <th class="px-8 py-4">Valor</th>
                                <th class="px-8 py-4 text-center">Status</th>
                                <th class="px-8 py-4">Ação</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach($inscricao->parcelas as $parcela)
                            <tr class="group hover:bg-slate-50/50 transition-all">
                                <td class="px-8 py-4 text-sm font-bold text-slate-700">{{ $parcela->numero_parcela }}º</td>
                                <td class="px-8 py-4 text-sm text-slate-500">{{ \Carbon\Carbon::parse($parcela->dt_vencimento)->format('d/m/Y') }}</td>
                                <td class="px-8 py-4 text-sm font-black text-slate-800">R$ {{ number_format($parcela->valor_parcela, 2, ',', '.') }}</td>
                                <td class="px-8 py-4 text-center">
                                    <span class="px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-widest {{ $parcela->status->color() }}">
                                        {{ $parcela->status->label() }}
                                    </span>
                                </td>
                                
                                <td class="px-8 py-4">
                                    <div class="flex items-center gap-2">
                                        <div x-data="{ openModal: false, imgUrl: '' }"> 
                                            @if($parcela->comprovante)
                                                <button 
                                                    @click="openModal = true; imgUrl = '{{ asset('storage/' . $parcela->comprovante) }}'"
                                                    class="p-2 bg-yellow-50 text-yellow-600 rounded-lg hover:bg-yellow-600 hover:text-yellow-800 transition-all inline-block" 
                                                    title="Ver Comprovante">
                                                    <x-heroicon-s-document-currency-dollar class="w-5 h-5 text-yellow-600 group-hover:text-white"/>
                                                </button>
                                            @endif

                                            <div    
                                                x-show="openModal" 
                                                x-transition:enter="transition ease-out duration-300"
                                                x-transition:enter-start="opacity-0"
                                                x-transition:enter-end="opacity-100"
                                                x-transition:leave="transition ease-in duration-200"
                                                x-transition:leave-start="opacity-100"
                                                x-transition:leave-end="opacity-0"
                                                class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/80 backdrop-blur-sm"
                                                style="display: none;"
                                                @keydown.escape.window="openModal = false"
                                            >
                                                <div 
                                                    @click.away="openModal = false" 
                                                    class="bg-white rounded-[2rem] overflow-hidden max-w-2xl w-full shadow-2xl"
                                                >
                                                    <div class="p-6 border-b border-slate-100 flex justify-between items-center">
                                                        <h3 class="text-lg font-black text-slate-800 uppercase tracking-widest text-[10px]">Visualizar Comprovante</h3>
                                                        <button @click="openModal = false" class="text-slate-400 hover:text-slate-600 transition-colors">
                                                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                                        </button>
                                                    </div>
                                                    
                                                    <div class="p-4 bg-slate-50 flex justify-center">
                                                        <img :src="imgUrl" class="max-h-[70vh] rounded-xl shadow-inner object-contain" alt="Comprovante">
                                                    </div>

                                                    <div class="p-6 text-center">
                                                        <a :href="imgUrl" download class="inline-flex items-center text-[10px] font-black uppercase tracking-widest text-indigo-600 hover:text-indigo-800">
                                                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                                                            Baixar Arquivo
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    
                                        <form action="{{ route('perfil.coordenador.igreja.inscricao.confirmar.pagamento', ['coordenador'=>$coordenador, 'igreja' => $coordenador->igreja, 'inscricao' => $inscricao, 'parcela_inscricao' => $parcela]) }}" method="POST">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="status" value="pago"> {{-- Exemplo de valor para aprovação --}}
                                            
                                            <button type="submit" 
                                                class="group flex items-center gap-2 px-4 py-2 bg-emerald-50 text-emerald-600 text-[10px] font-black uppercase tracking-widest rounded-xl hover:bg-emerald-600 hover:text-white transition-all duration-300 shadow-sm border border-emerald-100"
                                                onclick="return confirm('Deseja confirmar o pagamento desta inscrição?')"
                                                title="Aprovar pagamento da parcela">
                                                <x-heroicon-s-check class="w-5 h-5"/>
        
                                            </button>
                                        </form>

                                        <form action="{{ route('perfil.coordenador.igreja.inscricao.rejeitar.pagamento', [$coordenador, $coordenador->igreja, $inscricao, 'parcela_inscricao' => $parcela]) }}" method="POST">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="status" value="reprovado">
                                            
                                            <button type="submit" 
                                                class="group flex items-center gap-2 px-4 py-2 bg-rose-50 text-rose-600 text-[10px] font-black uppercase tracking-widest rounded-xl hover:bg-rose-600 hover:text-white transition-all duration-300 shadow-sm border border-rose-100"
                                                onclick="return confirm('Tem certeza que deseja reprovar este comprovante?')"
                                                title="Rejeitar pagamento da parcela">
                                                <x-heroicon-s-x-mark class="w-5 h-5"/>
                                                
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="lg:col-span-4 space-y-6">
            
            <div class="bg-indigo-600 rounded-[2rem] p-8 text-white shadow-xl shadow-indigo-100 relative overflow-hidden">
                <svg class="absolute -right-4 -bottom-4 w-32 h-32 text-white/10" fill="currentColor" viewBox="0 0 20 20"><path d="M13 6a3 3 0 11-6 0 3 3 0 016 0zM18 8a2 2 0 11-4 0 2 2 0 014 0zM14 15a4 4 0 00-8 0v3h8v-3zM6 8a2 2 0 11-4 0 2 2 0 014 0zM16 18v-3a5.972 5.972 0 00-.75-2.906A3.005 3.005 0 0119 15v3h-3zM4.75 12.094A5.973 5.973 0 004 15v3H1v-3a3 3 0 013.75-2.906z"></path></svg>
                
                <h4 class="text-[10px] font-black uppercase tracking-[0.2em] text-indigo-200 mb-4">Evento Vinculado</h4>
                <p class="text-xl font-black leading-tight mb-6">{{ $inscricao->evento->nome }}</p>
                
                <div class="space-y-4 relative z-10">
                    <div class="flex justify-between items-center border-b border-white/10 pb-2">
                        <span class="text-xs font-medium text-indigo-100">Status Geral</span>
                        <span class="px-2 py-1 bg-white text-indigo-600 text-[10px] font-black rounded-lg uppercase tracking-wider">
                            {{ $inscricao->status_pagamento_label }}
                        </span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-xs font-medium text-indigo-100">Total Pago</span>
                        <span class="text-lg font-black">R$ {{ number_format($inscricao->total_pago, 2, ',', '.') }}</span>
                    </div>
                </div>

                @if($inscricao->status_pagamento === App\Enums\StatusPagamento::PENDENTE && $inscricao->evento->taxa_inscricao == 0)
                    <div class="flex justify-center mt-8">
                        <a href="{{ route('perfil.coordenador.igreja.evento.gestao.confirmar.pendente', ['coordenador' => $coordenador, 'igreja' => $coordenador->igreja, 'evento' => $inscricao->evento, 'inscricao' => $inscricao]) }}" class="inline-block px-4 py-4 bg-green-400 hover:bg-green-500 active:scale-95 text-white text-[10px] font-black rounded-lg uppercase tracking-wider transition-all duration-200 cursor-pointer shadow-sm hover:shadow">
                            Confirmar inscrição
                        </a>
                    </div>
                @endif
            </div>

            <div class="bg-white rounded-[2rem] p-8 shadow-sm border border-slate-200">
                <h4 class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-6">Contatos Rápidos</h4>
                
                <div class="space-y-6">
                    <div class="flex items-center gap-4">
                        <div class="w-10 h-10 rounded-xl bg-slate-100 flex items-center justify-center text-slate-500">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                        </div>
                        <div>
                            <p class="text-[10px] font-black text-slate-400 uppercase">Mãe / Celular</p>
                            <p class="text-sm font-bold text-slate-700">{{ $inscricao->mae->telefone ?? 'Não cadastrado' }}</p>
                        </div>
                    </div>

                    <div class="flex items-center gap-4">
                        <div class="w-10 h-10 rounded-xl bg-slate-100 flex items-center justify-center text-slate-500">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                        </div>
                        <div>
                            <p class="text-[10px] font-black text-slate-400 uppercase">Pai / Celular</p>
                            <p class="text-sm font-bold text-slate-700">{{ $inscricao->pai->telefone ?? 'Não cadastrado' }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <form action="{{ route('perfil.coordenador.igreja.inscricao.isentar', ['coordenador' => $coordenador, 'igreja' => $coordenador->igreja, 'evento' => $evento, 'inscricao' => $inscricao]) }}" method="POST" class="inline">
                @csrf
                @method('PUT')
                <button type="submit" class="inline-flex items-center px-5 py-4 bg-blue-500 text-white text-xs font-black uppercase tracking-widest rounded-xl hover:bg-blue-600 transition-all shadow-lg shadow-slate-200 mt-6">
                    Isentar Inscrição
                </button>
            </form>

            <form action="{{ route('perfil.coordenador.igreja.inscricao.cancelar', ['coordenador' => $coordenador, 'igreja' => $coordenador->igreja, 'evento' => $evento, 'inscricao' => $inscricao]) }}" method="POST" class="inline">
                @csrf
                @method('PUT')
                <button type="submit" class="inline-flex items-center px-5 py-4 bg-red-500 text-white text-xs font-black uppercase tracking-widest rounded-xl hover:bg-red-600 transition-all shadow-lg shadow-slate-200">
                    Cancelar Inscrição
                </button>
            </form>

            @if($inscricao->status_pagamento === App\Enums\StatusPagamento::ISENTO || $inscricao->status_pagamento === App\Enums\StatusPagamento::CANCELADO )
            <form action="{{ route('perfil.coordenador.igreja.inscricao.retornar.pendente', ['coordenador' => $coordenador, 'igreja' => $coordenador->igreja, 'evento' => $evento, 'inscricao' => $inscricao]) }}" method="POST" class="inline">
                @csrf
                @method('PUT')
                <button type="submit" class="inline-flex items-center px-5 py-4 bg-yellow-500 text-white text-xs font-black uppercase tracking-widest rounded-xl hover:bg-yellow-600 transition-all shadow-lg shadow-slate-200 mt-6">
                    Retornar para Pendente
                </button>
            </form>
            @endif
        </div>
    </div>
</main>

@endsection
