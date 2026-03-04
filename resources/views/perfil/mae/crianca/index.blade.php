@extends('perfil.layouts.base')

@section('titulo', 'Check-in')

@section('conteudo')

<main class="max-w-3xl mx-auto mt-12 mb-12 px-4">
    @component('msg_feedback_session') @endcomponent

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden mb-6">
        <div class="bg-gradient-to-r from-pink-300 via-purple-300 to-indigo-400 px-6 py-4 rounded-t-2xl">
            <h2 class="text-white font-bold text-lg flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                Dados da Responsável
            </h2>
        </div>
        
        <div class="p-6 flex flex-col md:flex-row items-center gap-6">
            @if($mae->foto)
                <img src="{{ asset('storage/' . $mae->foto) }}" alt="Foto" class="w-24 h-24 rounded-2xl object-cover shadow-md border-4 border-gray-50">
            @else
                <div class="w-24 h-24 rounded-2xl bg-gray-100 flex items-center justify-center text-gray-400">
                    <svg class="w-12 h-12" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"></path></svg>
                </div>
            @endif
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 flex-1">
                <div>
                    <p class="text-xs uppercase tracking-wider text-gray-400 font-bold">Nome Completo</p>
                    <p class="text-gray-800 font-medium">{{ $mae->nome }}</p>
                </div>
                <div>
                    <p class="text-xs uppercase tracking-wider text-gray-400 font-bold">Documento (CPF)</p>
                    <p class="text-gray-800 font-medium">{{ $mae->cpf }}</p>
                </div>
                <div class="md:col-span-2">
                    <p class="text-xs uppercase tracking-wider text-gray-400 font-bold">Telefone de Contato</p>
                    <p class="text-gray-800 font-medium">{{ $mae->telefone }}</p>
                </div>
            </div>
        </div>
    </div>

    <form action="{{ route('perfil.mae.crianca.checkin', ['mae' => $mae]) }}" method="POST">
        @csrf
        <input type="hidden" name="igreja_id" value="{{ $igreja->id }}">

        <div class="space-y-6">
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                <h3 class="text-gray-900 font-bold mb-4 flex items-center gap-2">
                    <svg class="w-5 h-5 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                    Check-in em
                </h3>

                @if($culto)
                    <div class="relative">
                        <span class="absolute -top-2 left-3 bg-white px-1 text-xs font-bold text-blue-600">Culto Identificado</span>
                        <input type="text" value="{{ $culto->nome }}" readonly class="w-full bg-blue-50 border-2 border-blue-100 rounded-xl px-4 py-3 text-blue-900 font-bold outline-none">
                        <input type="hidden" name="culto_id" value="{{ $culto->id }}">
                    </div>
                @elseif($evento)
                    <div class="relative">
                        <span class="absolute -top-2 left-3 bg-white px-1 text-xs font-bold text-emerald-600">Evento Identificado</span>
                        <input type="text" value="{{ $evento->nome }}" readonly class="w-full bg-emerald-50 border-2 border-emerald-100 rounded-xl px-4 py-3 text-emerald-900 font-bold outline-none">
                        <input type="hidden" name="evento_id" value="{{ $evento->id }}">
                    </div>
                @else
                    <div class="bg-red-50 border-2 border-red-100 p-4 rounded-xl flex items-center gap-3">
                        <svg class="w-6 h-6 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        <p class="text-red-800 font-medium text-sm">Nenhum culto ou evento disponível neste horário.</p>
                    </div>
                @endif
            </div>

            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                <label for="crianca_id" class="block text-gray-900 font-bold mb-4">Selecionar Filho(a)</label>
                <select name="crianca_id" id="crianca_id" 
                    class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 focus:ring-2 focus:ring-indigo-500 transition-all outline-none"
                    {{ is_null($culto) && is_null($evento) ? 'disabled' : '' }}>
                    @foreach ($mae->filhos as $filho)
                        <option value="{{ $filho->id }}">{{ $filho->nome }}</option>
                    @endforeach
                </select>
                @error('crianca_id') <p class="text-red-500 text-xs mt-2 font-bold">{{ $message }}</p> @enderror
            </div>

            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                <label for="observacao_responsavel" class="block text-gray-900 font-bold mb-4">Observação Importante</label>
                <textarea name="observacao_responsavel" id="observacao_responsavel" rows="3" 
                    placeholder="Ex: Alergias, quem pode retirar, ou alguma recomendação..."
                    class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 focus:ring-2 focus:ring-indigo-500 transition-all outline-none"></textarea>
            </div>

            <button type="submit" 
                class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-black py-4 rounded-2xl shadow-lg shadow-indigo-100 transition-all transform hover:-translate-y-1 active:scale-95 disabled:opacity-50 disabled:transform-none"
                {{ is_null($culto) && is_null($evento) ? 'disabled' : '' }}>
                CONFIRMAR CHECK-IN
            </button>
        </div>
    </form>

    <div class="mt-12 pt-8 border-t border-gray-100 text-center">
        <p class="text-gray-400 text-xs uppercase font-bold tracking-widest mb-2">Unidade Local</p>
        <h2 class="text-xl font-black text-gray-800 mb-6">{{ $igreja->nome }}</h2>

        <div class="bg-indigo-50 rounded-2xl p-6 border border-indigo-100">
            <h4 class="text-indigo-900 font-bold mb-2">Novo em algum evento?</h4>
            <p class="text-indigo-700 text-sm mb-4">Caso precise inscrever seu filho em uma nova atividade ministerial, use o botão abaixo.</p>
            <a href="{{ route('perfil.mae.inscricao.index', ['mae' => $mae, 'igreja' => $igreja]) }}" 
               class="inline-flex items-center gap-2 bg-white text-indigo-600 font-bold px-6 py-3 rounded-xl shadow-sm hover:shadow-md transition-all">
                Fazer Nova Inscrição
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path></svg>
            </a>
        </div>
    </div>
</main>

@endsection