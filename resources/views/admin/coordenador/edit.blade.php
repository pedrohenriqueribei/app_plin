@extends('layouts.simples')

@section('titulo', 'Editar Coordenador')

@section('conteudo')
<div class="min-h-screen bg-slate-50 flex">
    
    @component('admin._component._menu.barra_lateral') @endcomponent
    
    <main class="flex-1 p-4 md:p-8 mt-16 md:mt-0 transition-all duration-300">
        
        <div class="max-w-4xl mx-auto">
            @component('msg_feedback_session') @endcomponent

            <div class="bg-white rounded-[2.5rem] shadow-sm border border-slate-200 overflow-hidden">
                
                <div class="p-10 border-b border-slate-100 bg-gradient-to-br from-amber-50/50 via-white to-transparent flex flex-col md:flex-row justify-between items-center gap-6">
                    <div>
                        <div class="flex items-center gap-2 mb-3">
                            <span class="px-3 py-1 bg-amber-100 text-amber-700 text-xxs font-black uppercase tracking-widest rounded-full border border-amber-200">
                                Modo de Edição
                            </span>
                        </div>
                        <h1 class="text-3xl font-black text-slate-800 tracking-tight">Atualizar Coordenador</h1>
                        <p class="text-slate-500 text-xs font-medium mt-1 italic">
                            Alterando dados de: <span class="text-indigo-600 font-bold">{{ $coordenador->nome }}</span>
                        </p>
                    </div>
                    
                    <div class="w-16 h-16 rounded-[1.5rem] bg-amber-400 text-white flex items-center justify-center text-3xl shadow-xl shadow-amber-100">
                        <ion-icon name="create-outline"></ion-icon>
                    </div>
                </div>

                <form action="{{ route('admin.coordenador.update', ['coordenador' => $coordenador]) }}" method="POST" enctype="multipart/form-data" class="p-10">
                    @csrf
                    @method('PUT')

                    <div class="space-y-8">
                        @component('admin.coordenador._component.form_create_edit', ['coordenador' => $coordenador, 'igrejas' => $igrejas]) @endcomponent
                    </div>

                    <div class="mt-12 pt-8 border-t border-slate-100 flex flex-col md:flex-row items-center justify-between gap-6">
                        <a href="{{ route('admin.coordenador.show', $coordenador) }}" 
                           class="flex items-center gap-2 text-slate-400 hover:text-slate-600 transition-all font-bold text-xxs uppercase tracking-widest group">
                            <ion-icon name="arrow-back-outline" class="text-lg group-hover:-translate-x-1 transition-transform"></ion-icon> 
                            Cancelar e voltar ao perfil
                        </a>

                        <button type="submit" 
                                class="w-full md:w-auto px-12 py-4 bg-slate-900 text-white font-black rounded-2xl hover:bg-amber-500 transition-all shadow-lg shadow-slate-200 active:scale-95 flex items-center justify-center gap-3 text-xxs uppercase tracking-[0.2em]">
                            <ion-icon name="sync-outline" class="text-lg"></ion-icon>
                            Salvar Alterações
                        </button>
                    </div>
                </form>
            </div>

            <div class="mt-8 flex justify-center px-6">
                <p class="text-xxs font-bold text-slate-300 uppercase tracking-widest flex items-center gap-2">
                    <ion-icon name="time-outline" class="text-sm"></ion-icon>
                    Última atualização: {{ $coordenador->updated_at->format('d/m/Y \à\s H:i') }}
                </p>
            </div>
        </div>

    </main>
</div>
@endsection