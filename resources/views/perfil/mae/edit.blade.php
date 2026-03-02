@extends('perfil.layouts.base')

@section('titulo', 'Atualizar Perfil: ' . $mae->nome)

@section('conteudo')

<div class="max-w-4xl mx-auto space-y-6 pb-12">
    
    <div class="flex items-center justify-between">
        <a href="{{ route('perfil.mae.show', ['mae' => $mae]) }}" class="flex items-center gap-2 text-sm font-bold text-slate-500 hover:text-rose-600 transition-colors">
            <ion-icon name="arrow-back-outline"></ion-icon>
            VOLTAR AO MEU PERFIL
        </a>
    </div>

    <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
        
        <div class="px-8 py-6 bg-gradient-to-r from-rose-600 to-pink-400 text-white">
            <div class="flex items-center gap-4">
                <div class="p-3 bg-white/20 rounded-2xl backdrop-blur-sm">
                    <ion-icon name="woman-outline" class="text-3xl"></ion-icon>
                </div>
                <div>
                    <h1 class="text-2xl font-bold font-[Poppins]">Editar Meus Dados</h1>
                    <p class="text-rose-100 text-xs uppercase tracking-widest font-medium">Mantenha seu cadastro da família atualizado</p>
                </div>
            </div>
        </div>

        <div class="p-8">
            @component('msg_feedback_session')
            @endcomponent

            <form action="{{ route('perfil.mae.update', ['mae' => $mae]) }}" method="POST" enctype="multipart/form-data" class="space-y-8">
                @csrf
                @method('PUT')

                {{-- Componente Interno de Formulário --}}
                <div class="prose-sm max-w-none">
                    @component('admin.mae._component.form_create_edit', ['mae' => $mae])
                    @endcomponent
                </div>

                <div class="pt-8 border-t border-slate-50 flex flex-col md:flex-row items-center justify-between gap-4">
                    <div class="flex items-center gap-2 text-slate-400">
                        <ion-icon name="heart-half-outline" class="text-lg text-rose-400"></ion-icon>
                        <span class="text-xs italic tracking-tight font-medium uppercase">Cuidando dos seus dados com carinho.</span>
                    </div>

                    <div class="flex gap-3 w-full md:w-auto">
                        <a href="{{ route('perfil.mae.show', ['mae' => $mae]) }}" 
                           class="flex-1 md:flex-none text-center px-8 py-3 rounded-2xl bg-slate-100 text-slate-600 font-bold text-sm hover:bg-slate-200 transition-all">
                            Descartar
                        </a>
                        
                        <button type="submit" 
                                class="flex-1 md:flex-none px-10 py-3 rounded-2xl bg-rose-500 text-white font-bold text-sm hover:bg-rose-600 shadow-lg shadow-rose-100 transition-all flex items-center justify-center gap-2">
                            <ion-icon name="save-outline" class="text-lg"></ion-icon>
                            ATUALIZAR CADASTRO
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="flex items-center justify-center gap-2 text-slate-300 text-[10px] uppercase tracking-[0.2em] font-black">
        <ion-icon name="shield-checkmark"></ion-icon>
        Conexão Criptografada & Segura
    </div>
</div>

@endsection