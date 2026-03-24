@extends('perfil.layouts.base')

@section('titulo', 'Meu Perfil')

@section('conteudo')

<div class="max-w-6xl mx-auto space-y-6 pb-12">
    
    @component('msg_feedback_session')
    @endcomponent

    <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="h-32 bg-gradient-to-r from-rose-600 to-pink-400"></div>
        <div class="px-8 pb-8">
            <div class="relative flex flex-col md:flex-row items-center md:items-end -mt-16 gap-6">
                <div class="relative">
                    @if($mae->foto)
                        <img src="{{ asset('storage/' . $mae->foto) }}" alt="Foto" class="w-40 h-40 rounded-3xl object-cover border-4 border-white shadow-lg">
                    @else
                        <div class="w-40 h-40 rounded-3xl bg-gray-100 border-4 border-white shadow-lg flex items-center justify-center text-gray-400">
                            <ion-icon name="person" class="text-6xl"></ion-icon>
                        </div>
                    @endif
                </div>

                <div class="flex-1 text-center md:text-left pb-2">
                    <h1 class="text-3xl font-bold text-gray-900 font-[Poppins]">{{ $mae->nome }}</h1>
                    <p class="text-rose-500 font-medium italic">Perfil Familiar</p>
                </div>

                <div class="flex gap-2">
                    <a href="{{ route('perfil.mae.edit', $mae) }}" class="p-3 bg-gray-100 hover:bg-gray-200 rounded-2xl text-gray-600 transition-colors" title="Editar Perfil">
                        Atualizar cadastro
                    </a>
                    <a href="{{ route('perfil.mae.form.password', ['mae' => $mae]) }}" class="p-3 bg-orange-50 hover:bg-orange-100 rounded-2xl text-orange-600 transition-colors" title="Senha">
                        Alterar Senha
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        <div class="lg:col-span-1 space-y-6">
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
                <h3 class="text-sm font-black text-gray-400 uppercase tracking-widest mb-4">Dados Pessoais</h3>
                @include('perfil.mae._components.dados_pessoais', ['mae' => $mae])
            </div>

            @if($mae->endereco)
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
                <h3 class="text-sm font-black text-gray-400 uppercase tracking-widest mb-4 italic">Endereço</h3>
                <div class="text-sm text-gray-600 space-y-2">
                    <p><strong class="text-gray-900">Logradouro:</strong> {{ $mae->endereco->logradouro }}, {{ $mae->endereco->numero }}</p>
                    <p><strong>Bairro:</strong> {{ $mae->endereco->bairro }}</p>
                    <p><strong>Cidade/UF:</strong> {{ $mae->endereco->cidade }} - {{ $mae->endereco->estado }}</p>
                    <p><strong>CEP:</strong> {{ $mae->endereco->cep }}</p>
                </div>
            </div>
            @endif

            <form action="{{ route('perfil.mae.destroy', ['mae' => $mae]) }}" method="POST" class="px-2">
                @csrf @method('DELETE')
                <button type="submit" onclick="return confirm('Excluir conta?')" class="text-xs text-red-400 hover:text-red-600 transition-colors font-medium">
                    Desejo encerrar minha conta e apagar meus dados
                </button>
            </form>
        </div>

        <div class="lg:col-span-2 space-y-6">
            
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-lg font-bold text-gray-800">Meus Filhos(as)</h3>
                    <a href="{{ route('perfil.mae.prole.create', ['mae' => $mae]) }}" class="text-xs font-bold bg-rose-500 text-white px-4 py-2 rounded-xl hover:bg-rose-600 transition-all flex items-center gap-2">
                        <ion-icon name="add-circle"></ion-icon> CADASTRAR FILHO
                    </a>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    @forelse ($mae->filhos as $filho)
                        <div class="flex items-center gap-4 p-4 rounded-2xl border border-gray-50 hover:border-rose-100 hover:bg-rose-50/30 transition-all group">
                            <div class="relative w-16 h-16 shrink-0">
                                @if($filho->foto)
                                    <img src="{{ asset('storage/' . $filho->foto) }}" class="w-full h-full rounded-2xl object-cover shadow-sm">
                                @else
                                    <div class="w-full h-full rounded-2xl bg-gray-100 flex items-center justify-center text-gray-400">
                                        <ion-icon name="happy-outline" class="text-2xl"></ion-icon>
                                    </div>
                                @endif
                            </div>

                            <a href="{{ route('perfil.mae.prole.show', ['mae' => $mae, 'crianca' => $filho->id]) }}" title="Ver filho(a)">
                                <div class="flex-1 min-w-0">
                                    <h4 class="font-bold text-gray-800 truncate">{{ $filho->nome }}</h4>
                                    <p class="text-xs text-gray-500">{{ $filho->idade }} anos • {{ $filho->sexo_enum }}</p>
                                </div>
                            </a>
                            <div class="flex flex-col gap-1">
                                 
                                <a href="{{ route('perfil.mae.prole.edit', ['mae' => $mae, 'crianca' => $filho->id]) }}" class="p-2 text-amber-500 hover:bg-amber-100 rounded-lg transition-colors" title="Editar"><ion-icon name="create"></ion-icon></a>
                            </div>
                        </div>
                    @empty
                        <div class="col-span-2 text-center py-8 bg-gray-50 rounded-2xl border-2 border-dashed border-gray-100">
                            <p class="text-gray-400 text-sm italic font-medium">Nenhum filho cadastrado.</p>
                        </div>
                    @endforelse
                </div>

                <div class="mt-8 pt-8 border-t border-gray-50">
                    <div class="bg-pink-100 rounded-[2rem] p-6 text-white relative overflow-hidden">
                        <div class="absolute right-0 top-0 -mr-4 -mt-4 w-20 h-20 bg-pink-50 rounded-full"></div>
                        <h4 class="text-xs font-black uppercase tracking-[0.2em] mb-4 text-rose-500">Vincular cadastro existente</h4>
                        <form action="{{ route('perfil.mae.prole.vincular', $mae) }}" method="post" class="flex flex-col sm:flex-row gap-3">
                            @csrf @method('PATCH')
                            <input type="text" name="nome" placeholder="Nome completo da criança" class="flex-1 h-12 px-5 bg-pink-200 border-none rounded-xl text-pink-500 text-sm placeholder-pink-500 focus:ring-2 focus:ring-rose-500 transition-all">
                            <button type="submit" class="h-12 px-8 bg-rose-500 hover:bg-rose-600 text-white text-xs font-black uppercase tracking-widest rounded-xl transition-all active:scale-95 shadow-lg shadow-rose-900/20">Vincular</button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
                <h3 class="text-lg font-bold text-gray-800 mb-4">Inscrições em Eventos</h3>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-100 text-sm">
                        <thead>
                            <tr class="text-left text-[10px] uppercase text-gray-400 font-bold tracking-widest">
                                <th class="pb-3">Criança</th>
                                <th class="pb-3">Evento</th>
                                <th class="pb-3">Status</th>
                                <th class="pb-3 text-right">Ações</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50">
                            @forelse ($mae->inscricoes as $inscricao)
                                <tr>
                                    <td class="py-4 font-bold text-gray-700">{{ $inscricao->crianca->nome }}</td>
                                    <td class="py-4">
                                        <div class="text-gray-800 font-medium">{{ $inscricao->evento->nome }}</div>
                                        <div class="text-[10px] text-sky-600 font-bold">{{ $inscricao->igreja->nome }}</div>
                                    </td>
                                    <td class="py-4">
                                        <span class="px-2 py-1 rounded-md text-[10px] font-black uppercase {{ $inscricao->status_pagamento == 'pago' ? 'bg-green-100 text-green-700' : 'bg-amber-100 text-amber-700' }}">
                                            {{ $inscricao->status_pagamento_label }}
                                        </span>
                                    </td>
                                    <td class="py-4 text-right space-x-1">
                                        <a href="{{ route('perfil.mae.inscricao.show', ['mae' => $mae, 'igreja' => $inscricao->igreja, 'evento' => $inscricao->evento]) }}" class="text-blue-500 hover:underline font-bold text-xs uppercase tracking-tighter">Ver</a>
                                        <a href="{{ route('perfil.mae.inscricao.anexar.comprovante.form', ['mae' => $mae, 'igreja' => $inscricao->igreja, 'evento' => $inscricao->evento, 'inscricao' => $inscricao]) }}" class="text-amber-500 hover:underline font-bold text-xs uppercase tracking-tighter">Comprovante</a>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="py-6 text-center text-gray-400 italic">Nenhuma inscrição recente.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
                <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center gap-2">
                    <ion-icon name="checkmark-circle" class="text-green-500"></ion-icon>
                    Últimos Check-ins
                </h3>
                <div class="space-y-3">
                    @forelse ($mae->checkIns->take(5) as $checkin)
                        <div class="flex justify-between items-center p-3 bg-gray-50 rounded-xl border border-gray-100">
                            <div class="flex items-center gap-3">
                                <div class="w-2 bg-green-400 h-8 rounded-full"></div>
                                @if($checkin->culto?->banner)
                                    <img src="{{ asset('storage/' . $checkin->culto->banner) }}" alt="Banner" class="w-16 h-16 object-cover  mx-auto shadow">
                                @endif
                                <div>
                                    <p class="text-sm font-bold text-gray-700">{{ $checkin->crianca->nome }}</p>
                                    <p class="text-[10px] text-gray-500 italic uppercase">{{ $checkin->culto->nome ?? $checkin->evento->nome }}</p>
                                </div>
                            </div>
                            <div class="text-right">
                                <p class="text-xs font-medium text-gray-600">{{ $checkin->created_at_formatado }}</p>
                                <p class="text-[10px] text-gray-400 font-bold uppercase tracking-widest">{{ $checkin->igreja->nome ?? '-' }}</p>
                            </div>
                        </div>
                    @empty
                        <p class="text-center text-gray-400 text-sm py-4 italic">Nenhum check-in realizado até agora.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>

@endsection