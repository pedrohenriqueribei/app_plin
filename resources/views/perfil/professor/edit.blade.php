@extends('perfil.layouts.base')

@section('titulo', 'Atualizar Professor')

@section('conteudo')
<div class="max-w-4xl mx-auto px-4 pb-12 mt-24">
    
    {{-- Navegação e Feedback --}}
    <div class="mb-6">
        @component('msg_feedback_session') @endcomponent
        <a href="{{ route('perfil.professor.show', ['professor' => $professor]) }}" 
           class="inline-flex items-center text-sm text-slate-500 hover:text-purple-600 transition-colors font-medium">
            <ion-icon name="arrow-back-outline" class="mr-1"></ion-icon>
            Voltar para o perfil
        </a>
    </div>

    {{-- Card Principal --}}
    <main class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
        
        {{-- Header do Card --}}
        <div class="bg-slate-50 border-b border-slate-200 p-8">
            <div class="flex items-center gap-4">
                <div class="w-16 h-16 bg-purple-100 rounded-xl flex items-center justify-center text-purple-600 shadow-inner">
                    <ion-icon name="school-outline" class="text-3xl"></ion-icon>
                </div>
                <div>
                    <h2 class="text-2xl font-bold text-slate-800 tracking-tight">Atualizar Cadastro</h2>
                    <p class="text-slate-500 text-sm">Professor(a): <span class="font-semibold text-purple-700">{{ $professor->nome }}</span></p>
                </div>
            </div>
        </div>

        {{-- Formulário --}}
        <form action="{{ route('perfil.professor.update', ['professor' => $professor]) }}" 
              method="POST" 
              enctype="multipart/form-data" 
              class="p-8">
            @csrf
            @method('PUT')

            <div class="space-y-6">
                {{-- Injeção do Componente de Campos --}}
                @component('perfil.professor._component.form_edit', ['professor' => $professor])        
                @endcomponent
            </div>

            {{-- Footer do Card com Ações --}}
            <div class="mt-10 pt-6 border-t border-slate-100 flex flex-col sm:flex-row items-center justify-end gap-4">
                <a href="{{ route('perfil.professor.show', ['professor' => $professor]) }}" 
                   class="w-full sm:w-auto text-center px-6 py-3 text-sm font-bold text-slate-400 hover:text-slate-600 transition-colors uppercase tracking-wider">
                    Cancelar
                </a>
                
                <button type="submit" 
                        class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-10 py-3 bg-purple-600 text-white font-bold rounded-xl shadow-lg shadow-purple-100 hover:bg-purple-700 hover:-translate-y-0.5 transition-all uppercase tracking-wider text-sm">
                    <ion-icon name="save-outline" class="text-lg"></ion-icon>
                    Salvar Alterações
                </button>
            </div>
        </form>
    </main>
</div>
@endsection