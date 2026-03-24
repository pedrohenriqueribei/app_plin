@extends('perfil.layouts.base')

@section('titulo', 'Cadastrar Filho(a)')

@section('conteudo')

<div class="max-w-4xl mx-auto space-y-6 pb-12">
    
    <div class="bg-gradient-to-r from-emerald-500 to-teal-600 rounded-3xl p-6 shadow-lg shadow-emerald-100 flex items-center gap-4 text-white">
        <div class="bg-white/20 p-3 rounded-2xl">
            <ion-icon name="heart" class="text-3xl"></ion-icon>
        </div>
        <div>
            <h2 class="font-bold text-lg">Seus filhos em boas mãos.</h2>
            <p class="text-emerald-50 font-medium text-sm">Preencha os dados abaixo para garantir a segurança e o cuidado do seu pequeno nas atividades.</p>
        </div>
    </div>

    <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
        
        <div class="px-8 py-6 border-b border-gray-50 bg-gray-50/30 flex justify-between items-center">
            <div>
                <h1 class="text-2xl font-bold text-gray-800 font-[Poppins]">Nova Criança</h1>
                <p class="text-xs text-gray-400 font-medium uppercase tracking-widest">Informações de Identificação</p>
            </div>
            <a href="{{ url()->previous() }}" class="text-gray-400 hover:text-gray-600 transition-colors">
                <ion-icon name="close-outline" class="text-3xl"></ion-icon>
            </a>
        </div>

        <div class="p-8">
            {{-- A rota de destino deve ser dinâmica ou ajustada conforme quem está logado (Pai ou Mãe) --}}
            @php
                $route = Route::has('perfil.mae.prole.store') ? route('perfil.mae.prole.store', ['mae' => $mae]) : route('perfil.pai.prole.store');
            @endphp

            <form action="{{ $route }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf

                {{-- Componente de campos (admin/crianca/_component/form_create_edit) --}}
                <div class="prose-sm max-w-none">
                    @component('admin.crianca._component.form_create_edit')
                    @endcomponent
                </div>

                <div class="mt-10 pt-6 border-t border-gray-100 flex flex-col md:flex-row gap-4 items-center justify-between">
                    <p class="text-xs text-gray-400 italic">
                        * Ao cadastrar, você declara que os dados informados são verídicos.
                    </p>
                    
                    <div class="flex gap-3 w-full md:w-auto">
                        <a href="{{ url()->previous() }}" class="flex-1 md:flex-none text-center px-6 py-3 rounded-2xl bg-gray-100 text-gray-600 font-bold text-sm hover:bg-gray-200 transition-all">
                            Cancelar
                        </a>
                        <button type="submit" class="flex-1 md:flex-none px-8 py-3 rounded-2xl bg-orange-500 text-white font-bold text-sm hover:bg-orange-600 shadow-lg shadow-orange-100 transition-all flex items-center justify-center gap-2">
                            <ion-icon name="cloud-upload-outline" class="text-lg"></ion-icon>
                            CONCLUIR CADASTRO
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection