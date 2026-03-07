@extends('perfil.layouts.base')

@section('titulo', 'Cadastro de Pai')

@section('conteudo')

<div class="max-w-4xl mx-auto pb-12 space-y-8 mt-10">
    
    <div class="bg-emerald-600 rounded-[2.5rem] p-8 text-white shadow-lg flex justify-between items-center overflow-hidden relative">
        <div class="relative z-10 max-w-xl">
            <span class="text-emerald-200 text-[10px] font-black uppercase tracking-[0.2em]">Seja Bem-vindo</span>
            <h1 class="text-3xl font-bold font-[Poppins] mt-1">Cadastro de Responsável</h1>
            <p class="text-emerald-50: mt-2 text-sm leading-relaxed">
                Preparamos um ambiente seguro e especial. Complete seu cadastro para que possamos cuidar bem de quem você ama.
            </p>
        </div>
        <ion-icon name="heart-half-outline" class="absolute -right-8 -bottom-8 text-[12rem] text-white/10"></ion-icon>
    </div>

    @component('msg_feedback_session')
    @endcomponent

    <div class="bg-white rounded-[2.5rem] p-8 md:p-12 shadow-sm border border-slate-100 relative overflow-hidden">
        {{-- Detalhe decorativo sutil --}}
        <div class="absolute top-0 right-0 w-32 h-32 bg-slate-50 rounded-bl-full -z-0"></div>

        <div class="relative z-10">
            <div class="flex items-center gap-3 mb-8">
                <div class="w-10 h-10 bg-slate-100 rounded-xl flex items-center justify-center text-slate-500">
                    <ion-icon name="person-add-outline" class="text-xl"></ion-icon>
                </div>
                <h2 class="text-sm font-black text-slate-400 uppercase tracking-[0.2em]">Informações Pessoais</h2>
            </div>

            <form action="{{ route('perfil.pai.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf

                {{-- Container do Formulário --}}
                <div class="bg-slate-50/50 p-6 md:p-8 rounded-3xl border border-slate-100">
                    @component('admin.pai._component.form_create_edit')
                    @endcomponent
                </div>

                {{-- Ações --}}
                <div class="pt-8 flex flex-col items-center space-y-4">
                    <button type="submit" class="w-full md:w-auto px-12 py-5 bg-amber-400 text-slate-900 rounded-[2rem] font-black text-xs uppercase tracking-[0.2em] shadow-lg shadow-amber-100 hover:bg-amber-500 hover:-translate-y-1 transition-all flex items-center justify-center gap-3">
                        <ion-icon name="checkmark-circle-outline" class="text-xl"></ion-icon>
                        Finalizar meu Registro
                    </button>
                    
                    <p class="text-[10px] text-slate-400 font-medium uppercase tracking-widest text-center">
                        Ao se registrar, você concorda com os protocolos de segurança do ministério infantil.
                    </p>
                </div>
            </form>
        </div>
    </div>

    <div class="text-center">
        <a href="{{ url()->previous() }}" class="text-slate-400 text-[10px] font-black uppercase tracking-widest hover:text-slate-600 transition-colors flex items-center justify-center gap-2">
           <ion-icon name="arrow-back-outline"></ion-icon> Voltar
        </a>
    </div>
</div>

@endsection