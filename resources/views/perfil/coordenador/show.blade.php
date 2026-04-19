@extends('perfil.layouts.base')

@section('titulo', 'Perfil Coordenador')

@section('conteudo')

<div class="max-w-6xl mx-auto space-y-6 pb-12">
    
    @component('msg_feedback_session')
    @endcomponent

    <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="h-32 bg-gradient-to-r from-green-700 to-green-500"></div>
        <div class="px-8 pb-8">
            <div class="relative flex flex-col md:flex-row items-center md:items-end -mt-16 gap-6">
                <div class="relative">
                    @if($coordenador->foto)
                        <img src="{{ asset('storage/' . $coordenador->foto) }}" alt="Foto" class="w-40 h-40 rounded-3xl object-cover border-4 border-white shadow-lg">
                    @else
                        <div class="w-40 h-40 rounded-3xl bg-gray-200 border-4 border-white shadow-lg flex items-center justify-center">
                            <ion-icon name="person" class="text-6xl text-gray-400"></ion-icon>
                        </div>
                    @endif
                </div>

                <div class="flex-1 text-center md:text-left pb-2">
                    <h1 class="text-3xl font-bold text-gray-900 font-[Poppins]">{{ $coordenador->nome }}</h1>
                    <div class="flex items-center justify-center md:justify-start gap-2">
                        <span class="px-3 py-1 bg-green-100 text-green-700 text-xs font-bold rounded-full uppercase tracking-wider">
                            Coordenador de Ensino
                        </span>
                        @if($coordenador->igreja)
                            <p class="text-gray-500 font-medium">• {{ $coordenador->igreja->nome }}</p>
                        @endif
                    </div>
                </div>

                <div class="flex flex-col items-center p-4 rounded-2xl border border-green-100 bg-green-50">
                    <span class="text-[10px] uppercase font-bold text-green-400 tracking-widest">Equipe</span>
                    <span class="text-3xl font-black text-green-700">{{ $igreja->professores()->ativos()->count() }}</span>
                    <span class="text-[10px] text-green-400 font-medium">Professores</span>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        <div class="lg:col-span-1 space-y-6">
            
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
                <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center gap-2">
                    <ion-icon name="information-circle-outline" class="text-green-500"></ion-icon>
                    Informações Pessoais
                </h3>
                <div class="space-y-4 text-sm">
                    {{-- 
                        <div>
                            <p class="text-gray-400 font-medium uppercase text-[10px]">CPF</p>
                            <p class="text-gray-700 font-semibold">{{ $coordenador->cpf }}</p>
                        </div>
                    --}}
                    <div>
                        <p class="text-gray-400 font-medium uppercase text-[10px]">Função</p>
                        <p class="text-gray-700 font-semibold italic">{{ $coordenador->funcao }}</p>
                    </div>
                    <div>
                        <p class="text-gray-400 font-medium uppercase text-[10px]">E-mail</p>
                        <p class="text-gray-700 font-semibold italic">{{ $coordenador->email }}</p>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <p class="text-gray-400 font-medium uppercase text-[10px]">Telefone</p>
                            <p class="text-gray-700 font-semibold">{{ $coordenador->telefone }}</p>
                        </div>
                        <div>
                            <p class="text-gray-400 font-medium uppercase text-[10px]">Entrada</p>
                            <p class="text-gray-700 font-semibold text-xs">{{ $coordenador->dt_entrada_formatado ?? '---' }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
                <h3 class="text-lg font-bold text-gray-800 mb-4">Área da Coordenação</h3>

                @if($coordenador->igreja->departamentoInfantil)
                    <a href="{{ route('perfil.coordenador.igreja.coordenacao.index', ['coordenador' => $coordenador, 'igreja' => $igreja]) }}" class="transition-transform duration-300 hover:scale-105 block" >
                        <div class="flex items-center gap-4 p-3 bg-pink-50 rounded-xl">
                            @if(isset($igreja->departamentoInfantil->logo))
                                <img src="{{ asset('storage/' . $igreja->departamentoInfantil->logo) }}" class="w-12 h-12 rounded-lg object-cover shadow-sm">
                            @else
                                <div class="w-12 h-12 bg-green-200 rounded-lg flex items-center justify-center text-green-600 font-bold">
                                    {{ substr($igreja->departamentoInfantil->nome, 0, 1) }}
                                </div>
                            @endif
                            <div>
                                <p class="text-sm font-bold text-gray-800">{{ $igreja->departamentoInfantil->nome }} - Coordenação</p>
                            </div>
                        </div>
                    </a>
                @else
                    <p class="text-sm text-gray-400 italic text-center py-4">Nenhum Departamento Infantil.</p>
                @endif

                @if($coordenador->igreja)
                    <a href="{{ route('perfil.coordenador.igreja.show', ['coordenador' => $coordenador, 'igreja' => $igreja]) }}" class="transition-transform duration-300 hover:scale-105 block">
                    <div class="flex items-center gap-4 p-3 bg-blue-50 rounded-xl">
                        @if(isset($igreja->logo))
                            <img src="{{ asset('storage/' . $igreja->logo) }}" class="w-12 h-12 rounded-lg object-cover shadow-sm">
                        @else
                            <div class="w-12 h-12 bg-green-200 rounded-lg flex items-center justify-center text-green-600 font-bold">
                                {{ substr($igreja->nome, 0, 1) }}
                            </div>
                        @endif
                        <div>
                            <p class="text-sm font-bold text-gray-800">{{ $igreja->nome }}</p>
                        </div>
                    </div>
                    </a>
                @else
                    <p class="text-sm text-gray-400 italic text-center py-4">Nenhuma igreja vinculada.</p>
                @endif
            </div>
        </div>

        <div class="lg:col-span-2 space-y-6">
            
            <!-- Escalas não confirmadas -->
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
                <h2 class="text-lg font-bold mb-4 text-gray-700">
                    <ion-icon name="close" class="text-red-600"></ion-icon>
                    Escalas não confirmadas
                </h2>

                {{-- Ícone de Ajuda com Tooltip --}}
                <div class="group relative cursor-help">
                    <ion-icon name="help-circle-outline" class="text-slate-300 text-lg hover:text-indigo-500 transition-colors"></ion-icon>
                    
                    {{-- Balão de Explicação --}}
                    <div class="absolute bottom-full left-1/2 -translate-x-1/2 mb-2 w-64 p-4 bg-slate-900 text-white text-[11px] font-medium rounded-2xl opacity-0 group-hover:opacity-100 transition-opacity pointer-events-none shadow-2xl z-50">
                        <p class="leading-relaxed">
                            Estas são escalas onde o professor marcou que <span class="text-rose-400 font-bold">não pode comparecer</span> a escala. Deverá ser substituído.
                        </p>
                        {{-- Triângulo do Balão --}}
                        <div class="absolute top-full left-1/2 -translate-x-1/2 border-8 border-transparent border-t-slate-900"></div>
                    </div>
                </div>

                @if($nao_confirmadas->isEmpty())
                    <p class="text-sm text-gray-500">Nenhuma escala não confirmada encontrada.</p>
                @else
                    <ul class="space-y-3">
                        @foreach($nao_confirmadas as $escala)
                            <li class="flex items-center justify-between p-3 bg-gray-50 rounded-lg hover:bg-gray-100 transition">
                                <a href="{{ route('perfil.coordenador.igreja.escala.show', ['coordenador'=> $coordenador, 'igreja' => $igreja, 'escala' => $escala, 'data' => $escala->dt_escala->format('Y-m-d'), 'culto_id' => $escala->culto->id]) }}"
                                               class="relative p-2 rounded-xl border border-gray-100 bg-white hover:border-blue-300 hover:shadow-sm transition-all text-center">
                                    <div>
                                        <p class="text-sm font-semibold text-gray-800">
                                            {{ $escala->nome_hora }}
                                        </p>
                                        <p class="text-xs text-gray-500">
                                            Data: {{ $escala->dt_escala_formatado }}
                                        </p>
                                    </div>
                                </a>

                                <div>
                                    <p class="text-sm font-semibold text-gray-800">Prof. {{ $escala->professor->primeiro_nome }}</p>
                                    <p class="text-xs text-gray-500">{{ $escala->classe->nome }}</p>
                                </div>
                                <span class="text-xs px-2 py-1 rounded bg-red-100 text-red-600">
                                    {{ $escala->status_label }}
                                </span>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>

            <!-- Parcelas aguardando confirmação -->
            <div class="bg-white rounded-[2.5rem] p-8 shadow-sm border border-slate-200 overflow-hidden relative">
                {{-- Header Interno --}}
                <div class="flex items-center justify-between mb-8">
                    <h2 class="text-xxs font-black text-slate-400 uppercase tracking-[0.3em] flex items-center gap-2">
                        <ion-icon name="cash-outline" class="text-lg text-amber-500"></ion-icon>
                        Parcelas aguardando confirmação
                    </h2>
                    <span class="px-4 py-1 bg-slate-50 text-slate-400 text-[10px] font-bold rounded-full border border-slate-100">
                        Total: {{ $aguardando->count() }}
                    </span>
                </div>

                {{-- Ícone de Ajuda com Tooltip --}}
                <div class="group relative cursor-help">
                    <ion-icon name="help-circle-outline" class="text-slate-300 text-lg hover:text-indigo-500 transition-colors"></ion-icon>
                    
                    {{-- Balão de Explicação --}}
                    <div class="absolute bottom-full left-1/2 -translate-x-1/2 mb-2 w-64 p-4 bg-slate-900 text-white text-[11px] font-medium rounded-2xl opacity-0 group-hover:opacity-100 transition-opacity pointer-events-none shadow-2xl z-50">
                        <p class="leading-relaxed">
                            Estas são parcelas onde a mãe ou o pai anexou comprovante de pagamento e deverá ser confirmado ou não o pagamento.
                        </p>
                        {{-- Triângulo do Balão --}}
                        <div class="absolute top-full left-1/2 -translate-x-1/2 border-8 border-transparent border-t-slate-900"></div>
                    </div>
                </div>

                @if($aguardando->isEmpty())
                    <div class="py-12 text-center">
                        <div class="w-16 h-16 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-4">
                            <ion-icon name="checkmark-done-outline" class="text-2xl text-slate-300"></ion-icon>
                        </div>
                        <p class="text-xxs font-black text-slate-300 uppercase tracking-widest">Tudo em dia por aqui.</p>
                    </div>
                @else
                    <ul class="space-y-4">
                        @foreach($aguardando as $parcela)
                            <a href="{{ route('perfil.coordenador.igreja.inscricao.show', [$coordenador, $igreja, $parcela->inscricao]) }}">
                            <li class="group flex flex-col md:flex-row md:items-center justify-between p-4 bg-slate-50/50 border border-transparent hover:border-indigo-100 hover:bg-white hover:shadow-xl hover:shadow-slate-200/40 rounded-[1.8rem] transition-all duration-300 gap-4">
                                
                                {{-- Coluna: Inscrito & Evento --}}
                                <div class="flex items-center gap-4 min-w-[280px]">
                                    {{-- Avatar da Criança --}}
                                    <div class="relative shrink-0">
                                        <div class="w-12 h-12 rounded-2xl overflow-hidden shadow-sm ring-2 ring-white">
                                            <img src="{{ $parcela->inscricao->crianca->foto ? asset('storage/' . $parcela->inscricao->crianca->foto) : 'https://ui-avatars.com/api/?name='.urlencode($parcela->inscricao->crianca->primeiro_nome).'&bg=6366f1&color=fff' }}" 
                                                class="w-full h-full object-cover">
                                        </div>
                                        {{-- Mini Banner do Evento como Badge --}}
                                        <div class="absolute -bottom-1 -right-1 w-6 h-6 rounded-lg overflow-hidden border-2 border-white shadow-sm">
                                            <img src="{{ asset('storage/' . $parcela->inscricao->evento->banner) }}" class="w-full h-full object-cover">
                                        </div>
                                    </div>

                                    <div>
                                        <p class="text-xs font-black text-slate-800 uppercase tracking-tight">
                                            {{ $parcela->inscricao->crianca->primeiro_nome }}
                                        </p>
                                        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest truncate max-w-[150px]">
                                            {{ $parcela->inscricao->evento->nome }}
                                        </p>
                                    </div>
                                </div>

                                {{-- Coluna: Valores --}}
                                <div class="flex flex-row md:flex-col items-center md:items-start justify-between md:justify-center gap-1 bg-white md:bg-transparent p-3 md:p-0 rounded-2xl">
                                    <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest md:hidden">Vencimento & Valor</p>
                                    <div class="text-right md:text-left">
                                        <p class="text-sm font-black text-slate-700">
                                            R$ {{ number_format($parcela->valor_parcela, 2, ',', '.') }}
                                        </p>
                                        <p class="text-[10px] font-bold text-indigo-500 uppercase tracking-widest">
                                            Vence {{ $parcela->dt_vencimento ? $parcela->dt_vencimento->format('d/m/Y') : '--/--/----' }}
                                        </p>
                                    </div>
                                </div>

                                {{-- Coluna: Status e Ação --}}
                                <div class="flex items-center justify-between md:justify-end gap-4">
                                    <span class="px-3 py-1.5 rounded-xl bg-amber-50 text-amber-600 border border-amber-100 text-[9px] font-black uppercase tracking-[0.15em]">
                                        {{ $parcela->status->label() }}
                                    </span>

                                    <button class="p-2 text-slate-400 hover:text-indigo-600 hover:bg-indigo-50 rounded-xl transition-all">
                                        <ion-icon name="chevron-forward-outline" class="text-lg"></ion-icon>
                                    </button>
                                </div>

                            </li>
                            </a>
                        @endforeach
                    </ul>
                @endif
            </div>

            <div class="flex flex-wrap items-center justify-between gap-4 p-6 bg-gray-50 rounded-2xl border border-gray-200 border-dashed">
                <div class="flex items-center gap-6">
                    <a href="{{ route('perfil.coordenador.form.password', ['coordenador' => $coordenador]) }}" class="text-sm font-bold text-orange-600 hover:text-orange-700 flex items-center gap-1">
                        <ion-icon name="lock-closed-outline"></ion-icon> Alterar Senha
                    </a>
                    <a href="{{ route('perfil.coordenador.edit', ['coordenador' => $coordenador]) }}" class="text-sm font-bold text-green-600 hover:text-green-700 flex items-center gap-1">
                        <ion-icon name="create-outline"></ion-icon> Editar Perfil
                    </a>
                </div>
                
                <form action="{{ route('perfil.coordenador.destroy', ['coordenador' => $coordenador]) }}" method="POST">
                    @csrf @method('DELETE')
                    <button type="submit" onclick="return confirm('Excluir conta permanentemente?')" class="text-xs font-medium text-red-400 hover:text-red-600 transition-colors">
                        Desativar Conta
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection