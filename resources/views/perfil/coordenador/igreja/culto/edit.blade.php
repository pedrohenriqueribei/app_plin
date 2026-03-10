@extends('perfil.layouts.base')

@section('titulo', 'Atualizar Culto')

@section('conteudo')
<main class="max-w-3xl mx-auto px-4 pb-12 mt-24">
    @component('msg_feedback_session') @endcomponent

    <div class="bg-white rounded-3xl shadow-sm border border-slate-200 overflow-hidden">
        
        <div class="p-6 border-b border-slate-100 bg-slate-50/50 flex items-center justify-between">
            <div>
                <span class="px-3 py-1 bg-amber-100 text-amber-700 text-[10px] font-black uppercase tracking-widest rounded-full">
                    Editor de Registro
                </span>
                <h1 class="text-2xl font-black text-slate-800 tracking-tight mt-2">Atualizar Culto</h1>
                <p class="text-slate-500 text-xs font-medium">Modifique as informações gerais e horários do culto.</p>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center text-2xl">
                <ion-icon name="create"></ion-icon>
            </div>
        </div>

        <form action="{{ route('perfil.coordenador.igreja.culto.update' , ['coordenador' => $coordenador, 'igreja' => $igreja, 'culto' => $culto]) }}" 
              method="POST" 
              enctype="multipart/form-data" 
              class="p-8">
            @csrf
            @method('PUT')
        
            <div class="space-y-6">
                @component('perfil.coordenador.igreja.culto._component.form_create_edit', [
                    'coordenador' => $coordenador, 
                    'igreja' => $igreja, 
                    'culto' => $culto
                ]) @endcomponent
            </div>
            
            <div class="mt-10 pt-6 border-t border-slate-100 flex flex-col md:flex-row items-center justify-between gap-4">
                <a href="{{ route('perfil.coordenador.igreja.culto.show', ['coordenador' => $coordenador, 'igreja' => $igreja, 'culto' => $culto]) }}" 
                   class="flex items-center gap-2 text-slate-400 hover:text-slate-600 transition-colors font-bold text-sm">
                    <ion-icon name="arrow-back-outline"></ion-icon> Cancelar e Voltar
                </a>

                <button type="submit" 
                        class="w-full md:w-auto px-8 py-3 bg-blue-600 text-white font-black rounded-2xl hover:bg-blue-700 transition-all shadow-lg shadow-blue-100 active:scale-95 flex items-center justify-center gap-2 text-xs uppercase tracking-widest">
                    <ion-icon name="save" class="text-lg"></ion-icon> Salvar Alterações
                </button>
            </div>
        </form>
    </div>

    <p class="mt-6 text-center text-slate-400 text-[10px] font-medium uppercase tracking-widest">
        As alterações afetarão todos os check-ins futuros vinculados a este culto.
    </p>
</main>
@endsection