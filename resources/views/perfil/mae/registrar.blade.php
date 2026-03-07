@extends('perfil.layouts.base')

@section('titulo', 'Cadastro de Mãe')

@section('conteudo')

<div class="max-w-4xl mx-auto pb-12 space-y-8 mt-10">
    
    <div class="bg-gradient-to-r from-rose-500 to-rose-600 rounded-[2.5rem] p-8 text-white shadow-lg flex justify-between items-center overflow-hidden relative">
        <div class="relative z-10 max-w-xl">
            <span class="text-rose-100 text-[10px] font-black uppercase tracking-[0.2em] bg-white/20 px-3 py-1 rounded-full">Espaço da Mamãe</span>
            <h1 class="text-3xl font-bold font-[Poppins] mt-3">Bem-vinda, Mamãe!</h1>
            <p class="text-rose-50 mt-2 text-sm leading-relaxed font-medium">
                Sua tranquilidade é nossa prioridade. Complete seu perfil para que possamos oferecer o melhor cuidado e segurança para seus pequenos.
            </p>
        </div>
        {{-- Ícone decorativo suave --}}
        <ion-icon name="flower-outline" class="absolute -right-8 -bottom-8 text-[12rem] text-white/10 rotate-12"></ion-icon>
    </div>

    @component('msg_feedback_session')
    @endcomponent

    <div class="bg-white rounded-[2.5rem] p-8 md:p-12 shadow-sm border border-slate-100 relative overflow-hidden">
        {{-- Detalhe visual de canto --}}
        <div class="absolute top-0 right-0 w-40 h-40 bg-rose-50/50 rounded-bl-full -z-0"></div>

        <div class="relative z-10">
            <div class="flex items-center gap-3 mb-8">
                <div class="w-10 h-10 bg-rose-300 rounded-xl flex items-center justify-center text-rose-500">
                    <ion-icon name="person-add-outline" class="text-xl"></ion-icon>
                </div>
                <div>
                    <h2 class="text-sm font-black text-slate-800 uppercase tracking-widest">Seus Dados</h2>
                    <p class="text-[10px] text-slate-400 font-bold uppercase tracking-widest">Informações de contato e segurança</p>
                </div>
            </div>

            <form action="{{ route('perfil.mae.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf

                {{-- Container do Formulário --}}
                <div class="bg-slate-50/50 p-6 md:p-10 rounded-[2rem] border border-slate-100 shadow-inner">
                    @component('admin.mae._component.form_create_edit')
                    @endcomponent
                </div>

                {{-- Ações de Finalização --}}
                <div class="pt-8 flex flex-col items-center space-y-5">
                    <button type="submit" class="w-full md:w-auto px-16 py-5 bg-rose-500 text-white rounded-[2rem] font-black text-xs uppercase tracking-[0.2em] shadow-lg shadow-rose-200 hover:bg-rose-600 hover:-translate-y-1 transition-all flex items-center justify-center gap-3 active:scale-95">
                        <ion-icon name="heart" class="text-lg"></ion-icon>
                        Concluir meu Cadastro
                    </button>
                    
                    <div class="flex items-center gap-2 text-slate-400">
                        <ion-icon name="shield-checkmark-outline" class="text-emerald-500 text-lg"></ion-icon>
                        <span class="text-[9px] font-bold uppercase tracking-widest">Ambiente 100% Seguro e Criptografado</span>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="flex justify-center">
        <a href="{{ url()->previous() }}" class="px-6 py-2 text-slate-400 text-[10px] font-black uppercase tracking-widest hover:text-rose-500 transition-colors flex items-center gap-2">
           <ion-icon name="chevron-back-outline"></ion-icon> Voltar para o início
        </a>
    </div>
</div>

@endsection