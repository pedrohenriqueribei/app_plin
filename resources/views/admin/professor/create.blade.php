@extends('layouts.simples')

@section('titulo', 'Cadastrar Professor')

@section('conteudo')
<div class="min-h-screen bg-slate-50 flex">
    
    @component('admin._component._menu.barra_lateral') @endcomponent
    
    <main class="flex-1 p-4 md:p-8 mt-16 md:mt-0 transition-all duration-300">
        
        <div class="max-w-4xl mx-auto">
            @component('msg_feedback_session') @endcomponent

            <div class="bg-white rounded-[2.5rem] shadow-sm border border-slate-200 overflow-hidden">
                
                <div class="p-10 border-b border-slate-100 bg-gradient-to-br from-emerald-50 via-white to-transparent flex flex-col md:flex-row justify-between items-center gap-6">
                    <div class="text-center md:text-left">
                        <div class="flex items-center justify-center md:justify-start gap-2 mb-3">
                            <span class="px-3 py-1 bg-emerald-100 text-emerald-600 text-xxs font-black uppercase tracking-widest rounded-full border border-emerald-200">
                                Corpo Docente
                            </span>
                        </div>
                        <h1 class="text-3xl font-black text-slate-800 tracking-tight">Novo Professor</h1>
                        <p class="text-slate-500 text-xs font-medium mt-1 italic">
                            Adicione um novo instrutor para gerenciar as classes e alunos.
                        </p>
                    </div>
                    
                    <div class="w-20 h-20 rounded-[1.8rem] bg-emerald-500 text-white flex items-center justify-center text-4xl shadow-2xl shadow-emerald-100 ring-8 ring-emerald-50">
                        <ion-icon name="school-outline"></ion-icon>
                    </div>
                </div>

                <form action="{{ route('admin.professor.store') }}" method="POST" enctype="multipart/form-data" class="p-10">
                    @csrf

                    <div class="space-y-8">
                        @component('admin.professor._component.form_create_edit', ['igrejas' => $igrejas]) @endcomponent
                    </div>

                    <div class="mt-12 pt-8 border-t border-slate-100 flex flex-col md:flex-row items-center justify-between gap-6">
                        <a href="{{ route('admin.professor.index') }}" 
                           class="flex items-center gap-2 text-slate-400 hover:text-slate-600 transition-all font-bold text-xxs uppercase tracking-widest group">
                            <ion-icon name="arrow-back-outline" class="text-lg group-hover:-translate-x-1 transition-transform"></ion-icon> 
                            Lista de Professores
                        </a>

                        <button type="submit" 
                                class="w-full md:w-auto px-12 py-4 bg-slate-900 text-white font-black rounded-2xl hover:bg-emerald-600 transition-all shadow-xl shadow-slate-200 active:scale-95 flex items-center justify-center gap-3 text-xxs uppercase tracking-[0.2em]">
                            <ion-icon name="checkmark-circle-outline" class="text-lg"></ion-icon>
                            Confirmar Cadastro
                        </button>
                    </div>
                </form>
            </div>

            <div class="mt-8 flex items-center justify-center gap-4 opacity-40">
                <div class="h-px w-12 bg-slate-300"></div>
                <p class="text-[9px] font-black text-slate-400 uppercase tracking-[0.4em]">Gestão Acadêmica v2.0</p>
                <div class="h-px w-12 bg-slate-300"></div>
            </div>
        </div>

    </main>
</div>
@endsection