@extends('perfil.layouts.base')

@section('titulo', 'Editar Evento')

@section('conteudo')
<main class="max-w-4xl mx-auto px-4 pb-12 mt-24">
    @component('msg_feedback_session') @endcomponent

    <div class="bg-white rounded-3xl shadow-sm border border-slate-200 overflow-hidden">
        
        <div class="p-6 border-b border-slate-100 bg-slate-50/50 flex items-center justify-between">
            <div>
                <span class="px-3 py-1 bg-amber-100 text-amber-700 text-[10px] font-black uppercase tracking-widest rounded-full">
                    Modo de Edição
                </span>
                <h1 class="text-2xl font-black text-slate-800 tracking-tight mt-2">Editar Evento</h1>
                <p class="text-slate-500 text-xs font-medium">Atualize as informações, datas ou o banner deste evento.</p>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center text-2xl shadow-inner">
                <ion-icon name="create-outline"></ion-icon>
            </div>
        </div>

        <form action="{{ route('perfil.coordenador.igreja.evento.update' , ['coordenador' => $coordenador, 'igreja' => $igreja, 'evento' => $evento]) }}" 
              method="POST" 
              enctype="multipart/form-data" 
              class="p-8">
            @csrf
            @method('PUT')
        
            <div class="space-y-6">
                @component('perfil.coordenador.igreja.evento._component.form_create_edit', [
                    'coordenador' => $coordenador, 
                    'igreja' => $igreja, 
                    'evento' => $evento
                ]) @endcomponent
            </div>
            
            <div class="mt-10 pt-6 border-t border-slate-100 flex flex-col md:flex-row items-center justify-between gap-4">
                <a href="{{ route('perfil.coordenador.igreja.evento.show', ['coordenador' => $coordenador, 'igreja' => $igreja, 'evento' => $evento]) }}" 
                   class="flex items-center gap-2 text-slate-400 hover:text-slate-600 transition-colors font-bold text-sm">
                    <ion-icon name="arrow-back-outline"></ion-icon> Cancelar e Voltar
                </a>

                <button type="submit" 
                        class="w-full md:w-auto px-12 py-3 bg-indigo-600 text-white font-black rounded-2xl hover:bg-indigo-700 transition-all shadow-lg shadow-indigo-100 active:scale-95 flex items-center justify-center gap-2 text-xs uppercase tracking-widest">
                    <ion-icon name="save-outline" class="text-lg"></ion-icon> Salvar Alterações
                </button>
            </div>
        </form>
    </div>

    <div class="mt-6 text-center">
        <p class="text-slate-400 text-[10px] font-bold uppercase tracking-widest">
            Última atualização: {{ $evento->updated_at->format('d/m/Y H:i') }}
        </p>
    </div>
</main>
@endsection