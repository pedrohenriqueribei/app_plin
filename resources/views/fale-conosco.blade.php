@extends('perfil.layouts.base')

@section('titulo', 'Fale Conosco')

@section('conteudo')

<div class="max-w-5xl mx-auto space-y-8">
    
    {{-- Cabeçalho da Página --}}
    <div class="flex flex-col gap-2 ml-2">
        <h2 class="text-3xl font-black text-slate-800 tracking-tight">Fale Conosco</h2>
        <p class="text-slate-500 font-medium">Tem alguma dúvida ou sugestão? Nossa equipe está pronta para ajudar.</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        
        {{-- Lado Esquerdo: Cards de Contato Rápido --}}
        <div class="space-y-4">
            {{-- Card Whatsapp --}}
            <div class="bg-emerald-500 p-6 rounded-[2.5rem] text-white shadow-lg shadow-emerald-100 flex flex-col gap-4">
                <div class="w-12 h-12 bg-white/20 rounded-2xl flex items-center justify-center">
                    <ion-icon name="logo-whatsapp" class="text-2xl"></ion-icon>
                </div>
                <div>
                    <h4 class="font-black uppercase tracking-widest text-[10px] text-emerald-100">WhatsApp Suporte</h4>
                    <p class="text-lg font-bold">(61) 99156-6128</p>
                </div>
            </div>

            {{-- Card E-mail --}}
            <div class="bg-violet-500 p-6 rounded-[2.5rem] text-white shadow-lg shadow-violet-100 flex flex-col gap-4">
                <div class="w-12 h-12 bg-white/20 rounded-2xl flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 12a4.5 4.5 0 1 1-9 0 4.5 4.5 0 0 1 9 0Zm0 0c0 1.657 1.007 3 2.25 3S21 13.657 21 12a9 9 0 1 0-2.636 6.364M16.5 12V8.25" />
                    </svg>
                </div>
                <div>
                    <h4 class="font-black uppercase tracking-widest text-[10px] text-violet-100">E-mail Direto</h4>
                    <p class="text-sm font-bold">pedrohenriqueribei@gmail.com</p>
                </div>
            </div>

            {{-- Card Horário --}}
            <div class="bg-amber-400 p-6 rounded-[2.5rem] text-amber-900 shadow-lg shadow-amber-100 flex flex-col gap-4">
                <div class="w-12 h-12 bg-white/30 rounded-2xl flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                    </svg>

                </div>
                <div>
                    <h4 class="font-black uppercase tracking-widest text-[10px] text-amber-800">Atendimento</h4>
                    <p class="text-sm font-bold italic">Seg à Sex: 08h às 18h</p>
                </div>
            </div>
        </div>

        {{-- Lado Direito: Formulário de Envio --}}
        <div class="lg:col-span-2">
            <div class="bg-white p-8 rounded-[3rem] border border-slate-100 shadow-sm">
                <form action="{{ route('fale_conosco.enviar') }}" method="POST" class="space-y-6">
                    @csrf
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        {{-- Assunto --}}
                        <div class="space-y-2 group">
                            <label class="text-[10px] font-black uppercase tracking-[0.2em] text-slate-400 ml-1 group-focus-within:text-violet-500">Assunto</label>
                            <select name="assunto" class="w-full bg-slate-50 border-none text-slate-700 text-sm rounded-2xl focus:ring-4 focus:ring-violet-100 block p-4 font-bold transition-all">
                                <option value="duvida">Dúvida Técnica</option>
                                <option value="financeiro">Financeiro</option>
                                <option value="sugestao">Sugestão de Melhoria</option>
                                <option value="outro">Outros</option>
                            </select>
                        </div>

                        {{-- Prioridade --}}
                        <div class="space-y-2 group">
                            <label class="text-[10px] font-black uppercase tracking-[0.2em] text-slate-400 ml-1 group-focus-within:text-violet-500">Urgência</label>
                            <div class="flex gap-2">
                                <label class="flex-1">
                                    <input type="radio" name="prioridade" value="baixa" class="sr-only peer" checked>
                                    <div class="text-center p-3 rounded-xl border-2 border-slate-100 text-xs font-bold text-slate-400 peer-checked:border-emerald-500 peer-checked:bg-emerald-50 peer-checked:text-emerald-700 transition-all cursor-pointer">Baixa</div>
                                </label>
                                <label class="flex-1">
                                    <input type="radio" name="prioridade" value="alta" class="sr-only peer">
                                    <div class="text-center p-3 rounded-xl border-2 border-slate-100 text-xs font-bold text-slate-400 peer-checked:border-red-500 peer-checked:bg-red-50 peer-checked:text-red-700 transition-all cursor-pointer">Urgente</div>
                                </label>
                            </div>
                        </div>
                    </div>

                    {{-- Mensagem --}}
                    <div class="space-y-2 group">
                        <label class="text-[10px] font-black uppercase tracking-[0.2em] text-slate-400 ml-1 group-focus-within:text-violet-500">Sua Mensagem</label>
                        <textarea name="mensagem" rows="5" placeholder="Descreva detalhadamente como podemos te ajudar..."
                            class="w-full bg-slate-50 border-none text-slate-700 text-sm rounded-[2rem] focus:ring-4 focus:ring-violet-100 block p-6 font-medium transition-all placeholder:text-slate-300"></textarea>
                    </div>

                    {{-- Botão Enviar --}}
                    <div class="flex justify-end pt-2">
                        <button type="submit" class="group flex items-center gap-3 bg-violet-600 hover:bg-violet-700 text-white px-10 py-4 rounded-2xl font-black uppercase tracking-widest text-xs transition-all hover:shadow-xl hover:shadow-violet-200 active:scale-95">
                            <span>Enviar Mensagem</span>
                            <ion-icon name="paper-plane" class="text-lg group-hover:translate-x-1 group-hover:-translate-y-1 transition-transform"></ion-icon>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection