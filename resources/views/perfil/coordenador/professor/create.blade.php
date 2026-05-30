@extends('perfil.layouts.base')

@section('titulo', 'Cadastrar Professor')

@section('conteudo')
<div class="max-w-4xl mx-auto px-4 pb-12 mt-24">
    
    {{-- Navegação e Feedback --}}
    <div class="mb-6 flex items-center justify-between">
        <a href="{{ route('perfil.coordenador.igreja.coordenacao.index', ['coordenador' => $coordenador, 'igreja' => $coordenador->igreja]) }}" 
           class="inline-flex items-center text-sm text-slate-500 hover:text-green-600 transition-colors font-medium">
            <ion-icon name="arrow-back" class="mr-1"></ion-icon>
            Voltar ao Painel
        </a>
        @component('msg_feedback_session') @endcomponent
    </div>

    {{-- Card Principal --}}
    <main class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
        
        {{-- Header do Card --}}
        <div class="bg-slate-50 border-b border-slate-200 p-8">
            <div class="flex items-center gap-4">
                <div class="w-16 h-16 bg-green-600 rounded-2xl flex items-center justify-center text-white shadow-lg shadow-green-100">
                    <ion-icon name="person-add" class="text-3xl"></ion-icon>
                </div>
                <div>
                    <h1 class="text-2xl font-bold text-slate-800 tracking-tight">Novo Professor</h1>
                    <p class="text-slate-500 text-sm italic">Preencha os dados para habilitar o acesso ao sistema.</p>
                </div>
            </div>
        </div>

        {{-- Formulário --}}
        <form action="{{ route('perfil.coordenador.professor.store', ['coordenador' => $coordenador]) }}" 
              method="POST" 
              enctype="multipart/form-data" 
              class="p-8">
            @csrf

            <div class="space-y-8">
                {{-- Injeção do Componente de Formulário --}}
                @component('perfil.coordenador.professor._component.form_create_edit', [
                    'coordenador' => $coordenador, 
                    'igrejas' => $igrejas, 
                    'classeAlunos' => $classeAlunos,
                    'professor' => $professor ?? null {{-- Garante que não quebre se for nulo --}}
                ])        
                @endcomponent
            </div>

            {{-- Footer com Ações --}}
            <div class="mt-10 pt-6 border-t border-slate-100 flex flex-col sm:flex-row items-center justify-end gap-4">
                <a href="{{ route('perfil.coordenador.show', ['coordenador' => $coordenador]) }}" 
                   class="px-6 py-2 text-sm font-bold text-slate-400 hover:text-slate-600 transition-colors uppercase">
                    Cancelar
                </a>

                <button type="submit" 
                        class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-12 py-3 bg-green-600 text-white font-bold rounded-xl shadow-lg shadow-green-100 hover:bg-green-700 hover:-translate-y-0.5 transition-all uppercase tracking-wider text-sm">
                    <ion-icon name="cloud-upload" class="text-xl"></ion-icon>
                    Finalizar Cadastro
                </button>
            </div>
        </form>
    </main>
</div>
@endsection