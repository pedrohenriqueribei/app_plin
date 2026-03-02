@extends('perfil.layouts.base')

@section('titulo', 'Meu Perfil')

@section('conteudo')

<div class="max-w-6xl mx-auto space-y-6 pb-12">
    
    @component('msg_feedback_session')
    @endcomponent

    <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="h-32 bg-gradient-to-r from-slate-700 to-blue-500"></div>
        <div class="px-8 pb-8">
            <div class="relative flex flex-col md:flex-row items-center md:items-end -mt-16 gap-6">
                <div class="relative">
                    @if($pai->foto)
                        <img src="{{ asset('storage/' . $pai->foto) }}" alt="Foto" class="w-40 h-40 rounded-3xl object-cover border-4 border-white shadow-lg">
                    @else
                        <div class="w-40 h-40 rounded-3xl bg-gray-100 border-4 border-white shadow-lg flex items-center justify-center text-gray-400">
                            <ion-icon name="person" class="text-6xl"></ion-icon>
                        </div>
                    @endif
                </div>

                <div class="flex-1 text-center md:text-left pb-2">
                    <h1 class="text-3xl font-bold text-gray-900 font-[Poppins]">{{ $pai->nome }}</h1>
                    <p class="text-blue-600 font-medium italic">Perfil Familiar (Pai)</p>
                </div>

                <div class="flex gap-2">
                    <a href="{{ route('perfil.pai.edit', ['pai' => $pai]) }}" class="p-3 bg-gray-100 hover:bg-gray-200 rounded-2xl text-gray-600 transition-colors" title="Editar Perfil">
                        Atualizar
                    </a>
                    <a href="{{ route('perfil.pai.form.password', ['pai' => $pai]) }}" class="p-3 bg-blue-50 hover:bg-blue-100 rounded-2xl text-blue-600 transition-colors" title="Segurança">
                        Alterar Senha
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        <div class="lg:col-span-1 space-y-6">
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
                <h3 class="text-sm font-black text-gray-400 uppercase tracking-widest mb-4">Informações Cadastrais</h3>
                <div class="space-y-3 text-sm">
                    <p><span class="text-gray-400 block text-[10px] uppercase font-bold">CPF</span> <span class="text-gray-700 font-medium">{{ $pai->cpf }}</span></p>
                    <p><span class="text-gray-400 block text-[10px] uppercase font-bold">Telefone</span> <span class="text-gray-700 font-medium">{{ $pai->telefone }}</span></p>
                    <p><span class="text-gray-400 block text-[10px] uppercase font-bold">Email</span> <span class="text-gray-700 font-medium">{{ $pai->email }}</span></p>
                    <p><span class="text-gray-400 block text-[10px] uppercase font-bold">Estado Civil</span> <span class="text-gray-700 font-medium">{{ $pai->estado_civil_enum }}</span></p>
                    
                    <div class="pt-3 border-t border-gray-50 grid grid-cols-2 gap-2">
                        <div class="p-2 rounded-xl {{ $pai->membro ? 'bg-green-50 text-green-700' : 'bg-gray-50 text-gray-400' }} text-[10px] font-bold text-center uppercase">
                            Membro: {{ $pai->membro ? 'Sim' : 'Não' }}
                        </div>
                        <div class="p-2 rounded-xl {{ $pai->obreira ? 'bg-blue-50 text-blue-700' : 'bg-gray-50 text-gray-400' }} text-[10px] font-bold text-center uppercase">
                            Obreiro: {{ $pai->obreira ? 'Sim' : 'Não' }}
                        </div>
                    </div>
                </div>
            </div>

            @if($pai->endereco)
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
                <h3 class="text-sm font-black text-gray-400 uppercase tracking-widest mb-4 italic">Residência</h3>
                <div class="text-sm text-gray-600 space-y-2">
                    <p><strong class="text-gray-900">{{ $pai->endereco->logradouro }}, {{ $pai->endereco->numero }}</strong></p>
                    @if($pai->endereco->complemento) <p class="text-xs italic">{{ $pai->endereco->complemento }}</p> @endif
                    <p>{{ $pai->endereco->bairro }}</p>
                    <p>{{ $pai->endereco->cidade }} - {{ $pai->endereco->estado }}</p>
                </div>
            </div>
            @endif

            <form action="{{ route('perfil.pai.destroy', ['pai' => $pai]) }}" method="POST" class="px-2">
                @csrf @method('DELETE')
                <button type="submit" onclick="return confirm('Excluir conta permanentemente?')" class="text-xs text-red-400 hover:text-red-600 transition-colors">
                    Excluir minha conta do sistema
                </button>
            </form>
        </div>

        <div class="lg:col-span-2 space-y-6">
            
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-lg font-bold text-gray-800">Dependentes / Filhos</h3>
                    <a href="{{ route('perfil.pai.prole.create') }}" class="text-xs font-bold bg-blue-600 text-white px-4 py-2 rounded-xl hover:bg-blue-700 transition-all flex items-center gap-2 shadow-md shadow-blue-100">
                        <ion-icon name="person-add"></ion-icon> NOVO CADASTRO
                    </a>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    @forelse ($pai->filhos as $filho)
                        <div class="flex items-center gap-4 p-4 rounded-2xl border border-gray-100 hover:bg-slate-50 transition-all group relative">
                            <div class="w-14 h-14 shrink-0">
                                @if($filho->foto)
                                    <img src="{{ asset('storage/' . $filho->foto) }}" class="w-full h-full rounded-xl object-cover">
                                @else
                                    <div class="w-full h-full rounded-xl bg-blue-50 flex items-center justify-center text-blue-300">
                                        <ion-icon name="happy" class="text-2xl"></ion-icon>
                                    </div>
                                @endif
                            </div>
                            <div class="flex-1">
                                <h4 class="font-bold text-gray-800 text-sm truncate">{{ $filho->nome }}</h4>
                                <p class="text-[10px] text-gray-500 font-medium tracking-wide uppercase">{{ $filho->idade }} anos • {{ $filho->sexo_enum }}</p>
                            </div>
                            <div class="flex gap-1">
                                <a href="{{ route('perfil.pai.prole.show', ['crianca' => $filho->id]) }}" class="p-2 text-gray-400 hover:text-blue-600 transition-colors"><ion-icon name="eye-outline"></ion-icon></a>
                                <a href="{{ route('perfil.pai.prole.edit', ['crianca' => $filho->id]) }}" class="p-2 text-gray-400 hover:text-amber-600 transition-colors"><ion-icon name="create-outline"></ion-icon></a>
                            </div>
                        </div>
                    @empty
                        <div class="col-span-2 text-center py-10 bg-gray-50 rounded-3xl border-2 border-dashed border-gray-200">
                            <ion-icon name="people-outline" class="text-4xl text-gray-300 mb-2"></ion-icon>
                            <p class="text-gray-400 text-sm font-medium italic">Nenhum dependente vinculado.</p>
                        </div>
                    @endforelse
                </div>

                <div class="mt-6 p-4 bg-slate-50 rounded-2xl border border-slate-100">
                    <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-3 block italic">Já existe um cadastro? Vincule pelo nome:</label>
                    <form action="{{ route('perfil.pai.prole') }}" method="post" class="flex flex-col md:flex-row gap-2">
                        @csrf @method('PATCH')
                        <input type="hidden" name="pai_id" value="{{ $pai->id }}">
                        <input type="text" name="nome" placeholder="Nome completo da criança" class="flex-1 text-sm rounded-xl border-gray-200 focus:ring-blue-500 focus:border-blue-500">
                        <button type="submit" class="px-6 py-2 bg-slate-800 text-white text-sm font-bold rounded-xl hover:bg-slate-900 transition-colors flex items-center justify-center gap-2">
                            <ion-icon name="link-outline"></ion-icon> VINCULAR
                        </button>
                    </form>
                    @if($errors->has('nome')) <span class="text-[10px] text-red-500 font-bold mt-1">{{ $errors->first('nome') }}</span> @endif
                </div>
            </div>

            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="p-6 border-b border-gray-50 flex justify-between items-center bg-gray-50/50">
                    <h3 class="text-lg font-bold text-gray-800">Eventos e Inscrições</h3>
                    <ion-icon name="calendar-number-outline" class="text-2xl text-blue-500"></ion-icon>
                </div>
                <div class="overflow-x-auto p-4">
                    <table class="min-w-full text-sm">
                        <tbody class="divide-y divide-gray-50">
                            @forelse ($pai->inscricoes as $inscricao)
                                <tr class="group hover:bg-blue-50/30 transition-colors">
                                    <td class="py-4">
                                        <p class="font-bold text-gray-800">{{ $inscricao->crianca->nome }}</p>
                                        <p class="text-[10px] text-gray-400 font-medium uppercase tracking-tighter">{{ $inscricao->igreja->nome ?? '-' }}</p>
                                    </td>
                                    <td class="py-4">
                                        <div class="text-gray-700 font-medium">{{ $inscricao->evento->nome }}</div>
                                        <div class="text-[10px] text-blue-500 font-bold italic">{{ $inscricao->evento->dtInicioFormatado }}</div>
                                    </td>
                                    <td class="py-4">
                                        <span class="px-2 py-1 rounded-lg text-[9px] font-black uppercase tracking-widest {{ $inscricao->status_pagamento == 'pago' ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700' }}">
                                            {{ $inscricao->status_pagamento_label }}
                                        </span>
                                    </td>
                                    <td class="py-4 text-right">
                                        <div class="flex flex-col gap-1 items-end">
                                            <a href="{{ route('perfil.pai.inscricao.show', ['pai' => $pai, 'igreja' => $inscricao->igreja, 'evento' => $inscricao->evento]) }}" class="text-[10px] font-black text-blue-600 hover:underline uppercase tracking-widest">Detalhes</a>
                                            <a href="{{ route('perfil.pai.inscricao.anexar.comprovante.form', ['pai' => $pai, 'igreja' => $inscricao->igreja, 'evento' => $inscricao->evento, 'inscricao' => $inscricao]) }}" class="text-[10px] font-black text-amber-600 hover:underline uppercase tracking-widest">Pagar</a>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="py-10 text-center text-gray-400 italic">Nenhuma inscrição encontrada.</td></tr>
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
                    @forelse ($pai->checkIns->take(5) as $checkin)
                        <div class="flex justify-between items-center p-3 bg-gray-50 rounded-xl border border-gray-100">
                            <div class="flex items-center gap-3">
                                <div class="w-2 bg-green-400 h-8 rounded-full"></div>
                                <img src="{{ asset('storage/' . $checkin->culto->banner) }}" alt="Banner" class="w-16 h-16 object-cover  mx-auto shadow">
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