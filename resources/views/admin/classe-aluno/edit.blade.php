@extends('layouts.simples')

@section('titulo', 'Editar Classe')

@section('conteudo')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-12">
    <div class="flex flex-col lg:flex-row gap-6">
        
        {{-- Barra Lateral --}}
        <aside class="w-full lg:w-64 flex-shrink-0">
            <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-4 sticky top-24">
                @component('admin._component._menu.barra_lateral') @endcomponent
            </div>
        </aside>

        {{-- Conteúdo Principal --}}
        <main class="flex-1 min-w-0">
            @component('msg_feedback_session') @endcomponent

            <div class="max-w-3xl mx-auto">
                {{-- Navegação --}}
                <div class="mb-4 text-left">
                    <a href="{{ route('admin.classe-aluno.index') }}" class="inline-flex items-center text-sm text-slate-500 hover:text-orange-600 transition-colors">
                        <ion-icon name="arrow-back-outline" class="mr-1"></ion-icon>
                        Voltar para a listagem
                    </a>
                </div>

                {{-- Card do Formulário --}}
                <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
                    {{-- Cabeçalho do Card --}}
                    <div class="bg-slate-50 border-b border-slate-200 p-6 flex items-center justify-between">
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 bg-amber-100 rounded-xl flex items-center justify-center text-amber-600">
                                <ion-icon name="create-outline" class="text-3xl"></ion-icon>
                            </div>
                            <div>
                                <h1 class="text-xl font-bold text-slate-800 uppercase tracking-tight">Editar Classe</h1>
                                <p class="text-slate-500 text-sm italic">Atualizando: <span class="text-amber-600 font-semibold">{{ $classeAluno->nome }}</span></p>
                            </div>
                        </div>
                    </div>

                    {{-- Formulário --}}
                    <form action="{{ route('admin.classe-aluno.update', $classeAluno->id) }}" method="POST" enctype="multipart/form-data" class="p-8">
                        @csrf
                        @method('PUT')

                        <div class="space-y-6">
                            @include('admin.classe-aluno.partials.form', [
                                'classeAluno' => $classeAluno,
                                'method' => 'PUT'
                            ])
                        </div>

                        {{-- Footer com Ações --}}
                        <div class="mt-8 pt-6 border-t border-slate-100 flex items-center justify-end gap-4">
                            <a href="{{ route('admin.classe-aluno.index') }}" 
                               class="px-6 py-2 text-sm font-bold text-slate-400 hover:text-slate-600 transition-colors">
                                Cancelar
                            </a>
                            <button type="submit" 
                                    class="inline-flex items-center gap-2 px-10 py-3 bg-orange-500 text-white font-bold rounded-xl shadow-lg shadow-orange-100 hover:bg-orange-600 hover:-translate-y-0.5 transition-all">
                                <ion-icon name="refresh-outline" class="text-lg"></ion-icon>
                                Atualizar Dados
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </main>
    </div>
</div>
@endsection