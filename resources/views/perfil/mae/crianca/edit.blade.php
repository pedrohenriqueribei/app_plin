@extends('perfil.layouts.base')

@section('titulo', 'Atualizar dados de filho(a)')

@section('conteudo')

<main class="max-w-4xl mx-auto mt-12 mb-20 px-4">
    <div class="mb-8 flex items-center justify-between">
        <div>
            <nav class="flex mb-2" aria-label="Breadcrumb">
                <ol class="inline-flex items-center space-x-1 text-xs font-medium text-gray-400 uppercase tracking-widest">
                    <li>Família</li>
                    <li><svg class="w-3 h-3 mx-1" fill="currentColor" viewBox="0 0 20 20"><path d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z"></path></svg></li>
                    <li class="text-sky-500 font-bold">Atualizar Cadastro</li>
                </ol>
            </nav>
            <h1 class="text-3xl font-black text-gray-900 tracking-tight">
                {{ $crianca->nome }}
            </h1>
            <p class="text-gray-500 mt-1 flex items-center gap-2">
                <ion-icon name="heart-circle-outline" class="text-rose-500"></ion-icon> 
                Mantenha as informações de saúde sempre atualizadas.
            </p>
        </div>
        
        <a href="{{ url()->previous() }}" class="hidden md:flex items-center gap-2 text-gray-400 hover:text-gray-600 transition-colors font-bold text-xs uppercase tracking-widest">
            <ion-icon name="arrow-back"></ion-icon> Voltar
        </a>
    </div>

    <div class="bg-white rounded-[2rem] shadow-2xl shadow-gray-200/50 border border-gray-100 overflow-hidden">
        <form action="{{ route('perfil.mae.prole.update', ['mae' => $mae, 'crianca' => $crianca]) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            
            <div class="p-8 md:p-10">
                @component('admin.crianca._component.form_create_edit', ['mae' => $mae,'crianca' => $crianca])
                @endcomponent
            </div>

            <div class="bg-gray-50/80 px-8 py-6 border-t border-gray-100 flex flex-col md:flex-row items-center justify-between gap-4">
                <p class="text-xs text-gray-400 font-medium max-w-xs text-center md:text-left">
                    Ao clicar em atualizar, as novas informações serão aplicadas imediatamente aos registros da igreja.
                </p>
                <button type="submit" class="w-full md:w-auto h-14 px-10 bg-sky-600 text-white font-black rounded-2xl hover:bg-sky-700 transition-all shadow-xl shadow-sky-200 active:scale-95 flex items-center justify-center gap-2 text-xs uppercase tracking-widest">
                    <ion-icon name="save-outline" class="text-lg"></ion-icon>
                    Salvar Alterações
                </button>
            </div>
        </form>
    </div>
</main>

@endsection