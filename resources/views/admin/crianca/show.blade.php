@extends('layouts.simples')

@section('titulo', 'Detalhes da Criança')

@section('conteudo')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 pb-12">
    <div class="flex flex-col lg:flex-row gap-6">
        
        {{-- Barra Lateral (Menu Admin) --}}
        <aside class="w-full lg:w-64">
            <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-4">
                @component('admin._component._menu.barra_lateral') @endcomponent
            </div>
        </aside>

        {{-- Área de Conteúdo Principal --}}
        <main class="flex-1">
            {{-- Feedback de Mensagens (Sucesso/Erro) --}}
            @component('msg_feedback_session') @endcomponent

            <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
                
                {{-- Cabeçalho com Gradiente Suave --}}
                <div class="h-24 bg-gradient-to-r flex items-center px-8 
                    {{ $crianca->sexo === 'M' ? 'from-sky-400 to-blue-500' : 'from-pink-400 to-rose-500' }}">
                    
                    <h1 class="text-2xl font-bold text-white drop-shadow-sm">
                        <ion-icon name="{{ $crianca->sexo === 'M' ? 'happy-outline' : 'rose-outline' }}" class="align-middle mr-2"></ion-icon>
                        Ficha da Criança: {{ $crianca->nome }}
                    </h1>
                </div>

                <div class="p-8">
                    {{-- O seu Componente de Grid (Ajuste as classes internas dele se necessário) --}}
                    <div class="bg-slate-50 rounded-lg border border-slate-100 p-6">
                        @component('admin.crianca._component.grid_show', ['crianca' => $crianca])
                        @endcomponent
                    </div>

                    {{-- Ações --}}
                    <div class="mt-8 flex flex-col sm:flex-row items-center justify-between gap-4 border-t border-slate-100 pt-6">
                        <a href="{{ route('admin.crianca.index') }}" 
                           class="flex items-center gap-2 px-6 py-2.5 text-slate-600 font-semibold hover:text-sky-600 transition">
                            <ion-icon name="arrow-back-outline"></ion-icon>
                            Voltar para a lista
                        </a>

                        <div class="flex gap-3">
                            <a href="{{ route('admin.crianca.edit', $crianca) }}" 
                               class="flex items-center gap-2 px-6 py-2.5 bg-sky-600 text-white font-bold rounded-lg shadow-md shadow-sky-200 hover:bg-sky-700 hover:shadow-none transition-all">
                                <ion-icon name="create-outline"></ion-icon>
                                Editar Dados
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Dica: Se quiser adicionar seções extras (como "Responsáveis" ou "Histórico"), pode criar novos cards abaixo --}}
        </main>
    </div>
</div>
@endsection