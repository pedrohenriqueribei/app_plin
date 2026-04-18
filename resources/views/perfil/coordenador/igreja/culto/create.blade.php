@extends('perfil.layouts.base')

@section('titulo', 'Cadastrar Culto')

@section('conteudo')
<main class="max-w-3xl mx-auto px-4 pb-12 mt-24">
    @component('msg_feedback_session') @endcomponent

    <div class="bg-white rounded-3xl shadow-sm border border-slate-200 overflow-hidden">
        
        <div class="p-6 border-b border-slate-100 bg-slate-50/50 flex items-center justify-between">
            <div>
                <span class="px-3 py-1 bg-blue-100 text-blue-700 text-[10px] font-black uppercase tracking-widest rounded-full">
                    Novo Registro
                </span>
                <h1 class="text-2xl font-black text-slate-800 tracking-tight mt-2">Cadastrar Culto</h1>
                <p class="text-slate-500 text-xs font-medium">Defina os horários e informações para os novos check-ins.</p>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center text-2xl">
                <ion-icon name="add-circle"></ion-icon>
            </div>
        </div>

        <form action="{{ route('perfil.coordenador.igreja.culto.store' , ['coordenador' => $coordenador, 'igreja' => $igreja]) }}" 
              method="POST" 
              enctype="multipart/form-data" 
              class="p-8">
            @csrf
        
            <div class="space-y-6">
                @component('perfil.coordenador.igreja.culto._component.form_create_edit', [
                    'coordenador' => $coordenador, 
                    'igreja' => $igreja
                ]) @endcomponent
            </div>
            
            <div class="mt-10 pt-6 border-t border-slate-100 flex flex-col md:flex-row items-center justify-between gap-4">
                <a href="{{ route('perfil.coordenador.igreja.coordenacao.index', ['coordenador' => $coordenador, 'igreja' => $igreja]) }}" 
                   class="flex items-center gap-2 text-slate-400 hover:text-slate-600 transition-colors font-bold text-sm">
                    <ion-icon name="arrow-back-outline"></ion-icon> Voltar
                </a>

                <button type="submit" 
                        class="w-full md:w-auto px-10 py-3 bg-emerald-500 text-white font-black rounded-2xl hover:bg-emerald-600 transition-all shadow-lg shadow-emerald-100 active:scale-95 flex items-center justify-center gap-2 text-xs uppercase tracking-widest">
                    <ion-icon name="checkmark-circle" class="text-lg"></ion-icon> Criar Culto
                </button>
            </div>
        </form>
    </div>

    <div class="mt-6 flex justify-center items-center gap-2 text-slate-400">
        <ion-icon name="information-circle-outline"></ion-icon>
        <span class="text-[10px] font-bold uppercase tracking-widest">Preencha todos os campos obrigatórios</span>
    </div>
</main>
@endsection