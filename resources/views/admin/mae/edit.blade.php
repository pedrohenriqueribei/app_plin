@extends('layouts.simples')

@section('titulo', 'Atualizar Cadastro de mãe Mãe')

@section('conteudo')
<div class="min-h-screen bg-slate-50 flex">
    
    @component('admin._component._menu.barra_lateral') @endcomponent
    
    <main class="flex-1 p-4 md:p-8 mt-16 md:mt-0 transition-all duration-300">
        
        <div class="max-w-4xl mx-auto">
            @component('msg_feedback_session') @endcomponent
        </div>

        <div class="max-w-4xl mx-auto bg-white rounded-[2rem] shadow-sm border border-slate-200 overflow-hidden">
            
            <div class="p-8 border-b border-slate-100 bg-gradient-to-r from-rose-50/50 to-transparent flex items-center justify-between">
                <div>
                    <div class="flex items-center gap-2 mb-2">
                        <span class="px-3 py-1 bg-orange-100 text-orange-600 text-[10px] font-black uppercase tracking-widest rounded-full">
                            Atualizar Registro
                        </span>
                    </div>
                    <h1 class="text-3xl font-black text-slate-800 tracking-tight">Atualizar Cadastro de Mãe</h1>
                    <p class="text-slate-500 text-xs font-medium mt-1">Preencha os dados pessoais e de contato da responsável.</p>
                </div>
                <div class="w-14 h-14 rounded-2xl bg-rose-50 text-rose-500 flex items-center justify-center text-3xl shadow-inner">
                    <ion-icon name="woman-outline"></ion-icon>
                </div>
            </div>

            <form action="{{ route('admin.mae.update', ['mae' => $mae]) }}" method="POST" enctype="multipart/form-data" class="p-8">
                @csrf
                @method('PUT')

                <div class="space-y-6">
                    @component('admin.mae._component.form_create_edit', ['mae' => $mae]) @endcomponent
                </div>

                <div class="mt-10 pt-8 border-t border-slate-100 flex flex-col md:flex-row items-center justify-between gap-6">
                    <a href="{{ route('admin.mae.index') }}" 
                       class="flex items-center gap-2 text-slate-400 hover:text-rose-500 transition-all font-bold text-sm group">
                        <ion-icon name="arrow-back-outline" class="group-hover:-translate-x-1 transition-transform"></ion-icon> 
                        Voltar sem salvar
                    </a>

                    <button type="submit" 
                            class="w-full md:w-auto px-16 py-4 bg-slate-900 text-white font-black rounded-2xl hover:bg-rose-600 transition-all shadow-lg shadow-slate-200 active:scale-95 flex items-center justify-center gap-3 text-xs uppercase tracking-[0.2em]">
                        <ion-icon name="cloud-upload-outline" class="text-lg"></ion-icon>
                        Atualizar Cadastro
                    </button>
                </div>
            </form>
        </div>

        <div class="max-w-4xl mx-auto mt-6 px-4">
            <div class="flex items-center gap-4 text-slate-400">
                <div class="h-[1px] flex-1 bg-slate-200"></div>
                <p class="text-[10px] font-bold uppercase tracking-widest">Painel Administrativo v2.0</p>
                <div class="h-[1px] flex-1 bg-slate-200"></div>
            </div>
        </div>

    </main>
</div>
@endsection


