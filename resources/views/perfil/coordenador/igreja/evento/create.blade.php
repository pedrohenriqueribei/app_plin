@extends('perfil.layouts.base')

@section('titulo', 'Cadastrar Evento')

@section('conteudo')
<main class="max-w-4xl mx-auto px-4 pb-12 mt-24">
    @component('msg_feedback_session') @endcomponent

    <div class="bg-white rounded-3xl shadow-sm border border-slate-200 overflow-hidden">
        
        <div class="p-6 border-b border-slate-100 bg-slate-50/50 flex items-center justify-between">
            <div>
                <span class="px-3 py-1 bg-indigo-100 text-indigo-700 text-[10px] font-black uppercase tracking-widest rounded-full">
                    Novo Planejamento
                </span>
                <h1 class="text-2xl font-black text-slate-800 tracking-tight mt-2">Cadastrar Novo Evento</h1>
                <p class="text-slate-500 text-xs font-medium">Configure datas, inscrições e detalhes gerais do evento.</p>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-indigo-50 text-indigo-600 flex items-center justify-center text-2xl shadow-inner">
                <ion-icon name="calendar-outline"></ion-icon>
            </div>
        </div>

        <form action="{{ route('perfil.coordenador.igreja.evento.store' , ['coordenador' => $coordenador, 'igreja' => $igreja]) }}" 
              method="POST" 
              enctype="multipart/form-data" 
              class="p-8">
            @csrf
        
            <div class="space-y-6">
                @component('perfil.coordenador.igreja.evento._component.form_create_edit', [
                    'coordenador' => $coordenador, 
                    'igreja' => $igreja
                ]) @endcomponent
            </div>
            
            <div class="mt-10 pt-6 border-t border-slate-100 flex flex-col md:flex-row items-center justify-between gap-4">
                <a href="{{ route('perfil.coordenador.show', ['coordenador' => $coordenador]) }}" 
                   class="flex items-center gap-2 text-slate-400 hover:text-slate-600 transition-colors font-bold text-sm">
                    <ion-icon name="arrow-back-outline"></ion-icon> Cancelar e Voltar
                </a>

                <button type="submit" 
                        class="w-full md:w-auto px-12 py-3 bg-indigo-600 text-white font-black rounded-2xl hover:bg-indigo-700 transition-all shadow-lg shadow-indigo-100 active:scale-95 flex items-center justify-center gap-2 text-xs uppercase tracking-widest">
                    <ion-icon name="rocket-outline" class="text-lg"></ion-icon> Publicar Evento
                </button>
            </div>
        </form>
    </div>

    <div class="mt-6 p-4 rounded-2xl bg-amber-50 border border-amber-100 flex items-start gap-3">
        <ion-icon name="alert-circle" class="text-amber-500 text-xl"></ion-icon>
        <p class="text-[11px] text-amber-700 font-medium leading-relaxed uppercase tracking-tight">
            <strong>Dica:</strong> Após cadastrar, você poderá escalar os professores e gerenciar as inscrições diretamente na página de detalhes do evento.
        </p>
    </div>
</main>
@endsection