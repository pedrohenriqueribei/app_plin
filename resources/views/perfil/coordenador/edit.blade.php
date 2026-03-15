@extends('perfil.layouts.base')

@section('titulo', 'Editar Coordenador')

@section('conteudo')
<main class="flex-1 p-6 md:p-12 bg-slate-50 min-h-screen">
    
    <div class="max-w-4xl mx-auto">
        {{-- Alertas de Feedback --}}
        @component('msg_feedback_session') @endcomponent

        {{-- Header da Página --}}
        <div class="flex flex-col md:flex-row items-center justify-between mb-10 gap-4">
            <div class="flex items-center gap-4">
                <div class="w-16 h-16 bg-amber-400 rounded-[1.5rem] flex items-center justify-center shadow-lg shadow-amber-100">
                    <ion-icon name="person-add-outline" class="text-3xl text-white"></ion-icon>
                </div>
                <div>
                    <h2 class="text-3xl font-black text-slate-800 tracking-tight">Atualizar Cadastro</h2>
                    <p class="text-slate-500 font-medium text-sm">Gerencie os dados do coordenador da instituição.</p>
                </div>
            </div>

            <a href="{{ route('perfil.coordenador.show', ['coordenador' => $coordenador]) }}" 
               class="flex items-center gap-2 px-6 py-3 bg-white text-slate-500 font-bold rounded-2xl border border-slate-200 hover:bg-slate-50 transition-all text-xs uppercase tracking-widest">
                <ion-icon name="arrow-back-outline"></ion-icon>
                Voltar
            </a>
        </div>

        {{-- Card do Formulário --}}
        <div class="bg-white p-8 md:p-12 rounded-[3rem] shadow-sm border border-slate-100">
            <form action="{{ route('perfil.coordenador.update', $coordenador) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
            
                @component('perfil.coordenador._component.form_edit', ['coordenador' => $coordenador, 'igrejas' => $igrejas]) 
                @endcomponent

                <input type="hidden" name="igreja_id" value="{{ $coordenador->igreja->id }}">
                
                <div class="mt-12 flex justify-end">
                    <button type="submit" class="group flex items-center gap-3 bg-violet-600 hover:bg-violet-700 text-white px-12 py-5 rounded-[2rem] font-black uppercase tracking-[0.15em] text-xs transition-all hover:shadow-2xl hover:shadow-violet-200 active:scale-95">
                        <span>Salvar Alterações</span>
                        <ion-icon name="checkmark-circle" class="text-xl group-hover:rotate-12 transition-transform"></ion-icon>
                    </button>
                </div>
            </form>
        </div>
    </div>
</main>
@endsection