@extends('perfil.layouts.base')

@section('titulo', 'Check-in')

@section('conteudo')

<main class="max-w-3xl mx-auto mt-12 mb-12 px-4">
    @component('msg_feedback_session') @endcomponent

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden mb-6">
        <div class="bg-gradient-to-r from-blue-300 via-blue-600 to-blue-900 px-6 py-4 rounded-t-2xl">
            <h2 class="text-white font-bold text-lg flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                Dados do Responsável
            </h2>
        </div>

        <div class="p-6 flex flex-col md:flex-row items-center gap-6">
            @if($pai->foto)
                <img src="{{ asset('storage/' . $pai->foto) }}" alt="Foto" class="w-24 h-24 rounded-2xl object-cover shadow-md border-4 border-gray-50">
            @else
                <div class="w-24 h-24 rounded-2xl bg-slate-100 flex items-center justify-center text-slate-400">
                    <svg class="w-12 h-12" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"></path></svg>
                </div>
            @endif
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 flex-1">
                <div>
                    <p class="text-[10px] uppercase tracking-widest text-slate-400 font-bold">Nome</p>
                    <p class="text-slate-800 font-bold">{{ $pai->nome }}</p>
                </div>
                <div>
                    <p class="text-[10px] uppercase tracking-widest text-slate-400 font-bold">Local</p>
                    <p class="text-slate-800 font-medium">{{ $pai->endereco->bairro }}</p>
                </div>
                <div class="md:col-span-2">
                    <p class="text-[10px] uppercase tracking-widest text-slate-400 font-bold">Telefone</p>
                    <p class="text-slate-800 font-medium">{{ $pai->telefone }}</p>
                </div>
            </div>
        </div>
    </div>

    <form action="{{ route('perfil.pai.crianca.checkin', ['pai' => $pai]) }}" method="POST">
        @csrf
        <input type="hidden" name="igreja_id" value="{{ $igreja->id }}">

        <div class="space-y-6">
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                <h3 class="text-slate-900 font-bold mb-4 flex items-center gap-2">
                    <svg class="w-5 h-5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                    Check-in em
                </h3>

                @if($culto)
                    <div class="relative">
                        <span class="absolute -top-2 left-3 bg-white px-1 text-[10px] font-black text-blue-600 uppercase tracking-tighter">Culto Ativo</span>
                        <input type="text" value="{{ $culto->nome }}" readonly class="w-full bg-blue-50 border-2 border-blue-100 rounded-xl px-4 py-3 text-blue-900 font-bold outline-none">
                        <input type="hidden" name="culto_id" value="{{ $culto->id }}">
                    </div>
                @elseif($evento)
                    <div class="relative">
                        <span class="absolute -top-2 left-3 bg-white px-1 text-[10px] font-black text-green-600 uppercase tracking-tighter">Evento Ativo</span>
                        <input type="text" value="{{ $evento->nome }}" readonly class="w-full bg-green-50 border-2 border-green-100 rounded-xl px-4 py-3 text-green-900 font-bold outline-none">
                        <input type="hidden" name="evento_id" value="{{ $evento->id }}">
                    </div>
                @else
                    <div class="bg-red-50 border-2 border-red-100 p-4 rounded-xl flex items-center gap-3">
                        <svg class="w-6 h-6 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        <p class="text-red-800 font-medium text-sm">Atenção: Nenhum culto ou evento disponível para check-in agora.</p>
                    </div>
                @endif
            </div>

            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                <label for="crianca_id" class="block text-slate-900 font-bold mb-4 italic">Selecione o Filho(a)</label>
                <select name="crianca_id" id="crianca_id" 
                    class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-4 font-bold text-slate-700 focus:ring-2 focus:ring-blue-500 transition-all outline-none appearance-none"
                    {{ is_null($culto) && is_null($evento) ? 'disabled' : '' }}>
                    @foreach ($pai->filhos as $filho)
                        <option value="{{ $filho->id }}">{{ $filho->nome }}</option>
                    @endforeach
                </select>
                
                @error('crianca_id') <p class="text-red-500 text-xs mt-2 font-bold">{{ $message }}</p> @enderror
                
                @if ($errors->has('checkin'))
                    <div class="mt-4 p-3 bg-orange-50 border-l-4 border-orange-400 text-orange-800 text-sm font-medium">
                        {{ $errors->first('checkin') }}
                    </div>
                @endif
            </div>

            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                <label for="observacao_responsavel" class="block text-slate-900 font-bold mb-4">Observações Médicas ou de Saída</label>
                <textarea name="observacao_responsavel" id="observacao_responsavel" rows="3" 
                    placeholder="Ex: Alergia a amendoim, sai com a tia Maria..."
                    class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 focus:ring-2 focus:ring-blue-500 transition-all outline-none"></textarea>
            </div>

            <button type="submit" 
                class="w-full bg-blue-600 hover:bg-blue-700 text-white font-black py-4 rounded-2xl shadow-xl shadow-blue-100 transition-all transform hover:-translate-y-1 active:scale-95 disabled:opacity-50"
                {{ is_null($culto) && is_null($evento) ? 'disabled' : '' }}>
                CONFIRMAR ENTRADA
            </button>
        </div>
    </form>

    <div class="mt-12 text-center">
        <div class="inline-block px-4 py-1 bg-slate-100 rounded-full text-[10px] font-bold text-slate-500 uppercase tracking-widest mb-2">
            Localização Atual
        </div>
        <h2 class="text-2xl font-black text-slate-800 mb-8">{{ $igreja->nome }}</h2>

        <div class="bg-white rounded-3xl p-8 border-2 border-dashed border-slate-200">
            <h4 class="text-slate-900 font-extrabold mb-2 uppercase tracking-tight">Inscrição em Eventos</h4>
            <p class="text-slate-500 text-sm mb-6">Deseja cadastrar seu filho em uma nova atividade ou conferência?</p>
            <a href="{{ route('perfil.pai.inscricao.index', ['pai' => $pai, 'igreja' => $igreja]) }}" 
               class="inline-flex items-center gap-3 bg-slate-900 text-white font-bold px-8 py-4 rounded-2xl hover:bg-slate-800 transition-all shadow-lg">
                Fazer Nova Inscrição
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
            </a>
        </div>
    </div>
</main>

@endsection