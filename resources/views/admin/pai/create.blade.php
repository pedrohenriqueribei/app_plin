@extends('layouts.simples')

@section('titulo', 'Cadastrar Responsável')

@section('conteudo')
<div class="min-h-screen bg-slate-50 flex">
    
    @component('admin._component._menu.barra_lateral') @endcomponent
    
    <main class="flex-1 p-4 md:p-8 mt-16 md:mt-0 transition-all duration-300">
        
        <div class="max-w-5xl mx-auto">
            @component('msg_feedback_session') @endcomponent

            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-10">
                <div>
                    <h1 class="text-3xl font-black text-slate-800 tracking-tighter flex items-center gap-3">
                        <span class="w-1.5 h-8 bg-indigo-600 rounded-full inline-block"></span>
                        Novo Responsável
                    </h1>
                    <p class="text-[10px] text-slate-400 uppercase tracking-[0.4em] font-bold mt-1 ml-4">Módulo de Gestão Familiar</p>
                </div>

                <a href="{{ route('admin.pai.index') }}" class="flex items-center gap-2 text-slate-400 hover:text-indigo-600 font-black text-xxs uppercase tracking-widest transition-all group">
                    <ion-icon name="arrow-back-outline" class="text-lg group-hover:-translate-x-1 transition-transform"></ion-icon>
                    Cancelar e Voltar
                </a>
            </div>

            <form action="{{ route('admin.pai.store') }}" method="POST" enctype="multipart/form-data" class="pb-20">
                @csrf

                @component('admin.pai._component.form_create_edit')
                @endcomponent

                <div class="mt-12 flex flex-col items-center gap-4">
                    <button type="submit" class="group relative px-12 py-4 bg-indigo-600 text-white rounded-2xl font-black text-xs uppercase tracking-[0.3em] hover:bg-indigo-700 transition-all shadow-xl shadow-indigo-200 overflow-hidden">
                        <span class="relative z-10 flex items-center gap-2">
                            <ion-icon name="cloud-upload" class="text-lg"></ion-icon>
                            Finalizar Cadastro
                        </span>
                        <div class="absolute inset-0 bg-gradient-to-r from-indigo-600 to-violet-600 opacity-0 group-hover:opacity-100 transition-opacity"></div>
                    </button>
                    
                    <p class="text-[9px] text-slate-400 font-bold uppercase tracking-widest">
                        Certifique-se de que os dados de contato estão corretos
                    </p>
                </div>
            </form>
        </div>
    </main>
</div>
@endsection