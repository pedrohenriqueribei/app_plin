@extends('perfil.layouts.base')

@section('titulo', 'Enviar comprovante')

@section('conteudo')

<main class="max-w-2xl mx-auto px-4 pb-16 mt-2">
    
    <div class="bg-white rounded-3xl shadow-xl shadow-slate-200/50 border border-slate-100 overflow-hidden">
        <div class="bg-slate-50 px-8 py-6 border-b border-slate-100">
            @component('msg_feedback_session')
            @endcomponent
            
            <span class="text-[10px] font-black uppercase tracking-[0.2em] text-indigo-500">{{ $evento->nome }}</span>
            <h1 class="text-2xl font-black text-slate-800 tracking-tight mt-1">Confirmar Pagamento - Parcela nº {{ $parcela_inscricao->numero_parcela }}</h1>
            <p class="text-slate-500 text-sm mt-1 font-medium">Anexe o comprovante para validarmos sua parcela.</p>
        </div>

        <form action="{{ route('perfil.pai.inscricao.anexar.comprovante.store', ['pai' => $pai, 'igreja' => $igreja, 'evento' => $evento, 'inscricao' => $inscricao, 'parcela_inscricao' => $parcela_inscricao ]) }}" 
              method="post" 
              enctype="multipart/form-data" 
              class="p-8 space-y-8">
            @csrf
            @method('PUT')

            <div class="space-y-4">
                <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest">
                    Forma de Pagamento
                </label>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
                    @foreach(['PIX', 'Cartão', 'Boleto', 'Dinheiro'] as $metodo)
                    <label class="relative flex flex-col items-center justify-center p-4 border-2 border-slate-100 rounded-2xl cursor-pointer hover:bg-slate-50 transition-all group">
                        <input type="radio" name="forma_pagamento" value="{{ $metodo }}" class="peer hidden" {{ old('forma_pagamento') == $metodo ? 'checked' : '' }} required>
                        <div class="peer-checked:border-indigo-500 peer-checked:bg-indigo-50 absolute inset-0 rounded-2xl border-2 border-transparent transition-all"></div>
                        
                        <span class="relative text-xs font-bold text-slate-600 peer-checked:text-indigo-600 uppercase">{{ $metodo }}</span>
                    </label>
                    @endforeach
                </div>
                @error('forma_pagamento')
                    <span class="text-xs font-bold text-red-500">{{ $message }}</span>
                @enderror
            </div>

            <div class="space-y-4">
                <label for="comprovante" class="block text-[10px] font-black text-slate-400 uppercase tracking-widest">
                    Arquivo do Comprovante
                </label>
                
                <div class="relative">
                    <input type="file" name="comprovante" id="comprovante" accept="image/*,application/pdf"
                           class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10"
                           onchange="updateFileName(this)">
                    
                    <div id="dropzone-visual" class="border-2 border-dashed border-slate-200 rounded-3xl p-10 flex flex-col items-center justify-center bg-slate-50/50 group-hover:bg-slate-50 transition-colors">
                        <div class="p-4 bg-white rounded-2xl shadow-sm mb-4">
                            <svg class="w-8 h-8 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path>
                            </svg>
                        </div>
                        <p id="file-name" class="text-sm font-bold text-slate-700">Clique ou arraste o arquivo aqui</p>
                        <p class="text-[10px] text-slate-400 font-medium mt-1">PNG, JPG ou PDF (Máx. 10MB)</p>
                    </div>
                </div>
                @error('comprovante')
                    <span class="text-xs font-bold text-red-500">{{ $message }}</span>
                @enderror
            </div>

            <div class="pt-4 flex flex-col gap-3">
                <button type="submit" class="w-full inline-flex items-center justify-center gap-3 px-8 py-4 bg-indigo-600 text-white text-xs font-black uppercase tracking-widest rounded-2xl shadow-lg shadow-indigo-100 hover:bg-indigo-700 hover:-translate-y-0.5 transition-all duration-200 group">
                    <span>Enviar Comprovante</span>
                    <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                    </svg>
                </button>
                
                <a href="{{ route('perfil.pai.inscricao.show', ['pai' => $pai, 'igreja' => $inscricao->igreja, 'evento' => $inscricao->evento, 'inscricao' => $inscricao]) }}" 
                   class="w-full text-center py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest hover:text-slate-600 transition-colors">
                    Cancelar e Voltar
                </a>
            </div>
        </form>
    </div>
</main>

<script>
    function updateFileName(input) {
        const fileName = input.files[0]?.name || "Clique ou arraste o arquivo aqui";
        document.getElementById('file-name').innerText = fileName;
        document.getElementById('dropzone-visual').classList.add('border-indigo-200', 'bg-indigo-50/30');
    }
</script>

@endsection