@extends('layouts.simples')

@section('titulo', 'Cadastrar Coordenador')

@section('conteudo')
<div class="min-h-screen bg-slate-50 flex">
    
    @component('admin._component._menu.barra_lateral') @endcomponent
    
    <main class="flex-1 p-4 md:p-8 mt-16 md:mt-0 transition-all duration-300">
        
        <div class="max-w-4xl mx-auto">
            @component('msg_feedback_session') @endcomponent

            <div class="bg-white rounded-[2.5rem] shadow-sm border border-slate-200 overflow-hidden">
                
                <div class="p-10 border-b border-slate-100 bg-gradient-to-br from-indigo-50/50 via-white to-transparent flex flex-col md:flex-row justify-between items-center gap-6">
                    <div>
                        <div class="flex items-center gap-2 mb-3">
                            <span class="px-3 py-1 bg-indigo-100 text-indigo-600 text-xxs font-black uppercase tracking-widest rounded-full">
                                Gestão de Acesso
                            </span>
                        </div>
                        <h1 class="text-3xl font-black text-slate-800 tracking-tight">Novo Coordenador</h1>
                        <p class="text-slate-500 text-xs font-medium mt-1 italic">Crie uma nova conta administrativa para gerenciar igrejas e check-ins.</p>
                    </div>
                    
                    <div class="w-16 h-16 rounded-[1.5rem] bg-slate-900 text-white flex items-center justify-center text-3xl shadow-xl shadow-indigo-100">
                        <ion-icon name="person-add-outline"></ion-icon>
                    </div>
                </div>

                <form action="{{ route('admin.coordenador.store') }}" method="POST" enctype="multipart/form-data" class="p-10">
                    @csrf

                    <div class="space-y-8">
                        @component('admin.coordenador._component.form_create_edit', ['igrejas' => $igrejas]) @endcomponent
                    </div>

                    <div class="mt-12 pt-8 border-t border-slate-100 flex flex-col md:flex-row items-center justify-between gap-6">
                        <a href="{{ route('admin.coordenador.index') }}" 
                           class="flex items-center gap-2 text-slate-400 hover:text-indigo-600 transition-all font-bold text-xxs uppercase tracking-widest group">
                            <ion-icon name="close-outline" class="text-lg group-hover:rotate-90 transition-transform"></ion-icon> 
                            Desistir do cadastro
                        </a>

                        <button type="submit" 
                                class="w-full md:w-auto px-12 py-4 bg-indigo-600 text-white font-black rounded-2xl hover:bg-slate-900 transition-all shadow-lg shadow-indigo-100 active:scale-95 flex items-center justify-center gap-3 text-xxs uppercase tracking-[0.2em]">
                            <ion-icon name="save-outline" class="text-lg"></ion-icon>
                            Salvar Coordenador
                        </button>
                    </div>
                </form>
            </div>

            <div class="mt-8 flex justify-between items-center px-6">
                <p class="text-xxs font-bold text-slate-300 uppercase tracking-widest">
                    <ion-icon name="information-circle-outline" class="align-middle text-sm"></ion-icon>
                    Campos obrigatórios marcados com *
                </p>
                <div class="h-px w-24 bg-slate-200"></div>
            </div>
        </div>

    </main>
</div>
@endsection