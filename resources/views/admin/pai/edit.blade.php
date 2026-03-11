@extends('layouts.simples')

@section('titulo', 'Editar Perfil do Responsável')

@section('conteudo')
<div class="min-h-screen bg-slate-50 flex">
    
    @component('admin._component._menu.barra_lateral') @endcomponent
    
    <main class="flex-1 p-4 md:p-8 mt-16 md:mt-0 transition-all duration-300">
        
        <div class="max-w-5xl mx-auto">
            @component('msg_feedback_session') @endcomponent

            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-10">
                <div class="flex items-center gap-4">
                    <div class="w-2 h-12 bg-gradient-to-b from-indigo-600 to-violet-500 rounded-full"></div>
                    <div>
                        <h1 class="text-3xl font-black text-slate-800 tracking-tighter">
                            Atualizar Perfil
                        </h1>
                        <p class="text-[10px] text-indigo-500 uppercase tracking-[0.4em] font-black">
                            Editando: {{ $pai->nome }}
                        </p>
                    </div>
                </div>

                <div class="flex items-center gap-6">
                    <a href="{{ route('admin.pai.show', $pai->id) }}" class="flex items-center gap-2 text-slate-400 hover:text-indigo-600 font-black text-xxs uppercase tracking-widest transition-all">
                        <ion-icon name="eye-outline" class="text-lg"></ion-icon>
                        Ver Perfil
                    </a>
                    <a href="{{ route('admin.pai.index') }}" class="flex items-center gap-2 text-slate-400 hover:text-rose-500 font-black text-xxs uppercase tracking-widest transition-all group">
                        <ion-icon name="close-circle-outline" class="text-lg group-hover:rotate-90 transition-transform"></ion-icon>
                        Cancelar
                    </a>
                </div>
            </div>

            <form action="{{ route('admin.pai.update', ['pai' => $pai]) }}" method="POST" enctype="multipart/form-data" class="pb-20">
                @csrf
                @method('PUT')

                @component('admin.pai._component.form_create_edit', ['pai' => $pai])
                @endcomponent

                <div class="mt-12 flex flex-col items-center gap-4">
                    <button type="submit" class="group relative px-16 py-4 bg-slate-900 text-white rounded-2xl font-black text-xs uppercase tracking-[0.3em] hover:shadow-2xl hover:shadow-indigo-200 transition-all overflow-hidden">
                        <span class="relative z-10 flex items-center gap-2">
                            <ion-icon name="save-outline" class="text-lg"></ion-icon>
                            Salvar Alterações
                        </span>
                        <div class="absolute inset-0 bg-indigo-600 translate-y-full group-hover:translate-y-0 transition-transform duration-300"></div>
                    </button>
                    
                    <div class="flex items-center gap-2 opacity-50">
                        <span class="w-8 h-[1px] bg-slate-300"></span>
                        <p class="text-[9px] text-slate-500 font-bold uppercase tracking-widest">
                            Última atualização: {{ $pai->updated_at->format('d/m/Y H:i') }}
                        </p>
                        <span class="w-8 h-[1px] bg-slate-300"></span>
                    </div>
                </div>
            </form>
        </div>
    </main>
</div>
@endsection