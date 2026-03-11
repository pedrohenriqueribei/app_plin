@extends('layouts.simples')

@section('titulo', 'Atualizar Professor')

@section('conteudo')
<div class="min-h-screen bg-slate-50 flex">
    
    @component('admin._component._menu.barra_lateral') @endcomponent
    
    <main class="flex-1 p-4 md:p-8 mt-16 md:mt-0 transition-all duration-300">
        
        <div class="max-w-4xl mx-auto">
            @component('msg_feedback_session') @endcomponent

            <div class="bg-white rounded-[2.5rem] shadow-sm border border-slate-200 overflow-hidden">
                
                <div class="p-10 border-b border-slate-100 bg-gradient-to-br from-amber-50/40 via-white to-transparent flex flex-col md:flex-row justify-between items-center gap-6">
                    <div class="text-center md:text-left">
                        <div class="flex items-center justify-center md:justify-start gap-2 mb-3">
                            <span class="px-3 py-1 bg-amber-100 text-amber-700 text-xxs font-black uppercase tracking-[0.2em] rounded-full border border-amber-200">
                                Modo de Edição
                            </span>
                        </div>
                        <h1 class="text-3xl font-black text-slate-800 tracking-tight">Atualizar Professor</h1>
                        <p class="text-slate-500 text-xs font-medium mt-1 italic">
                            Editando o perfil de: <span class="text-emerald-600 font-bold">{{ $professor->nome }}</span>
                        </p>
                    </div>
                    
                    <div class="w-20 h-20 rounded-[1.8rem] bg-amber-400 text-white flex items-center justify-center text-4xl shadow-2xl shadow-amber-100 ring-8 ring-amber-50">
                        <ion-icon name="person-circle-outline"></ion-icon>
                    </div>
                </div>

                <form action="{{ route('admin.professor.update' , ['professor' => $professor]) }}" method="POST" enctype="multipart/form-data" class="p-10">
                    @csrf
                    @method('PUT')

                    <div class="space-y-8">
                        @component('admin.professor._component.form_create_edit', ['professor' => $professor, 'igrejas' => $igrejas]) @endcomponent
                    </div>

                    <div class="mt-12 pt-8 border-t border-slate-100 flex flex-col md:flex-row items-center justify-between gap-6">
                        <a href="{{ route('admin.professor.index') }}" 
                           class="flex items-center gap-2 text-slate-400 hover:text-slate-600 transition-all font-bold text-xxs uppercase tracking-widest group">
                            <ion-icon name="close-circle-outline" class="text-lg group-hover:rotate-90 transition-transform"></ion-icon> 
                            Descartar alterações
                        </a>

                        <button type="submit" 
                                class="w-full md:w-auto px-12 py-4 bg-slate-900 text-white font-black rounded-2xl hover:bg-emerald-600 transition-all shadow-xl shadow-slate-200 active:scale-95 flex items-center justify-center gap-3 text-xxs uppercase tracking-[0.2em]">
                            <ion-icon name="sync-outline" class="text-lg"></ion-icon>
                            Atualizar Cadastro
                        </button>
                    </div>
                </form>
            </div>

            <div class="mt-8 flex justify-center px-6">
                <p class="text-xxs font-bold text-slate-300 uppercase tracking-[0.3em] flex items-center gap-2 text-center">
                    <ion-icon name="information-circle-outline" class="text-sm"></ion-icon>
                    As informações de acesso e turmas vinculadas serão mantidas
                </p>
            </div>
        </div>

    </main>
</div>
@endsection