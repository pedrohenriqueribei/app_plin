@extends('layouts.admin')

@section('titulo', 'Cadastrar Pastor')

@section('conteudo')

<main class="max-w-5xl mx-auto mt-12 mb-20 px-4">
    
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-10">
        <div>
            <nav class="flex mb-2" aria-label="Breadcrumb">
                <ol class="inline-flex items-center space-x-1 text-[10px] font-black text-gray-400 uppercase tracking-[0.2em]">
                    <li>Administração</li>
                    <li><svg class="w-3 h-3 mx-1" fill="currentColor" viewBox="0 0 20 20"><path d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z"></path></svg></li>
                    <li class="text-indigo-500">Novo Pastor</li>
                </ol>
            </nav>
            <h1 class="text-4xl font-black text-gray-900 tracking-tight">Cadastro de Líder</h1>
            <p class="text-gray-500 font-medium mt-1">Preencha os campos abaixo para registrar um novo pastor no sistema.</p>
        </div>

        <a href="{{ route('admin.pastor.index') }}" 
           class="flex items-center gap-2 px-6 py-3 bg-white hover:bg-gray-50 text-gray-400 hover:text-gray-600 rounded-2xl font-bold text-[10px] uppercase tracking-widest transition-all border border-gray-100 shadow-sm">
            <ion-icon name="list-outline" class="text-lg"></ion-icon> Ver Listagem
        </a>
    </div>

    <form action="{{ route('admin.pastor.store') }}" method="POST" enctype="multipart/form-data" class="space-y-8">
        @csrf

        {{-- Componente de inputs que modernizamos anteriormente --}}
        @component('admin.pastor._component.form_create_edit', ['igrejas' => $igrejas])
        @endcomponent

        <div class="flex items-center justify-center pt-8 border-t border-gray-100">
            <button type="submit" 
                    class="group relative flex items-center gap-3 px-12 py-4 bg-gray-900 hover:bg-indigo-600 text-white rounded-[2rem] font-black text-xs uppercase tracking-[0.3em] transition-all duration-300 shadow-2xl shadow-indigo-200 active:scale-95">
                <span class="relative z-10 text-white">Finalizar Cadastro</span>
                <ion-icon name="checkmark-circle" class="text-xl text-emerald-400 group-hover:text-white transition-colors"></ion-icon>
            </button>
        </div>
    </form>
</main>

@endsection