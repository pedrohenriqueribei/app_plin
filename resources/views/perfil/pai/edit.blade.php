@extends('perfil.layouts.base')

@section('titulo', 'Atualizar Perfil: ' . $pai->nome)

@section('conteudo')

<div class="max-w-4xl mx-auto space-y-6 pb-12">
    
    <div class="flex items-center justify-between">
        <a href="{{ route('perfil.pai.show', ['pai' => $pai]) }}" class="flex items-center gap-2 text-sm font-bold text-slate-500 hover:text-blue-600 transition-colors">
            <ion-icon name="arrow-back-outline"></ion-icon>
            VOLTAR AO PERFIL
        </a>
    </div>

    <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
        
        <div class="px-8 py-6 bg-gradient-to-r from-slate-800 to-slate-700 text-white">
            <div class="flex items-center gap-4">
                <div class="p-3 bg-white/10 rounded-2xl">
                    <ion-icon name="create-outline" class="text-3xl"></ion-icon>
                </div>
                <div>
                    <h1 class="text-2xl font-bold font-[Poppins]">Atualizar Cadastro</h1>
                    <p class="text-slate-300 text-xs uppercase tracking-widest font-medium">Mantenha seus dados sempre atualizados</p>
                </div>
            </div>
        </div>

        <div class="p-8">
            <form action="{{ route('perfil.pai.update', ['pai' => $pai]) }}" method="POST" enctype="multipart/form-data" class="space-y-8">
                @csrf
                @method('PUT')

                {{-- Dica: O componente de formulário herdará o grid se estiver bem estruturado --}}
                <div class="prose-sm max-w-none">
                    @component('admin.pai._component.form_create_edit', ['pai' => $pai])
                    @endcomponent
                </div>

                <div class="pt-8 border-t border-slate-50 flex flex-col md:flex-row items-center justify-between gap-4">
                    <div class="flex items-center gap-2 text-slate-400">
                        <ion-icon name="information-circle-outline" class="text-lg"></ion-icon>
                        <span class="text-xs italic">Campos com * são de preenchimento obrigatório.</span>
                    </div>

                    <div class="flex gap-3 w-full md:w-auto">
                        <a href="{{ route('perfil.pai.show', ['pai' => $pai]) }}" 
                           class="flex-1 md:flex-none text-center px-8 py-3 rounded-2xl bg-slate-100 text-slate-600 font-bold text-sm hover:bg-slate-200 transition-all">
                            Descartar Alterações
                        </a>
                        
                        <button type="submit" 
                                class="flex-1 md:flex-none px-10 py-3 rounded-2xl bg-blue-600 text-white font-bold text-sm hover:bg-blue-700 shadow-lg shadow-blue-100 transition-all flex items-center justify-center gap-2">
                            <ion-icon name="checkmark-circle-outline" class="text-lg"></ion-icon>
                            SALVAR ATUALIZAÇÕES
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="flex items-center justify-center gap-2 text-slate-400 text-[11px] uppercase tracking-tighter font-bold">
        <ion-icon name="lock-closed-outline"></ion-icon>
        Ambiente Seguro para Proteção de Dados Familiares
    </div>
</div>

@endsection