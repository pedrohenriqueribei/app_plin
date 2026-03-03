@extends('layouts.simples')

@section('titulo', 'Vincular Responsáveis')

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

            <div class="max-w-2xl mx-auto">
                {{-- Botão Voltar --}}
                <div class="mb-4">
                    <a href="{{ route('admin.vincular-filhos.index') }}" class="inline-flex items-center text-sm text-slate-500 hover:text-emerald-600 transition-colors">
                        <ion-icon name="arrow-back-outline" class="mr-1"></ion-icon>
                        Voltar para a lista
                    </a>
                </div>

                {{-- Card do Formulário --}}
                <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
                    {{-- Header do Card --}}
                    <div class="bg-slate-50 border-b border-slate-200 p-6">
                        <div class="flex items-center gap-4">
                            <div class="w-16 h-16 rounded-full border-4 border-white shadow-sm overflow-hidden bg-emerald-100 flex-shrink-0">
                                @if($crianca->foto)
                                    <img src="{{ asset('storage/' . $crianca->foto) }}" class="w-full h-full object-cover">
                                @else
                                    <div class="w-full h-full flex items-center justify-center text-emerald-500">
                                        <ion-icon name="person" class="text-3xl"></ion-icon>
                                    </div>
                                @endif
                            </div>
                            <div>
                                <h1 class="text-xl font-bold text-slate-800 uppercase tracking-tight">Vincular Responsáveis</h1>
                                <p class="text-emerald-600 font-medium">Criança: {{ $crianca->nome }}</p>
                            </div>
                        </div>
                    </div>

                    {{-- Formulário --}}
                    <form action="{{ route('admin.vincular-filhos.update', $crianca) }}" method="POST" class="p-8 space-y-8">
                        @csrf
                        @method('PATCH')

                        <div class="grid grid-cols-1 gap-8">
                            {{-- Seleção da Mãe --}}
                            <div class="space-y-2">
                                <label for="mae_id" class="flex items-center gap-2 text-sm font-bold text-slate-700 uppercase tracking-wider">
                                    <ion-icon name="woman-outline" class="text-rose-500 text-lg"></ion-icon>
                                    Nome da Mãe
                                </label>
                                <div class="relative">
                                    <select name="mae_id" id="mae_id" 
                                            class="block w-full pl-4 pr-10 py-3 text-slate-600 bg-slate-50 border border-slate-200 rounded-xl appearance-none focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all cursor-pointer">
                                        <option value="">Selecione para vincular...</option>
                                        @foreach($maes as $mae)
                                            <option value="{{ $mae->id }}" {{ old('mae_id', $crianca->mae_id) == $mae->id ? 'selected' : '' }}>
                                                {{ $mae->nome }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-3 text-slate-400">
                                        <ion-icon name="chevron-down-outline"></ion-icon>
                                    </div>
                                </div>
                                @error('mae_id')
                                    <p class="mt-1 text-xs text-red-500 font-medium flex items-center gap-1">
                                        <ion-icon name="alert-circle"></ion-icon> {{ $message }}
                                    </p>
                                @enderror
                            </div>

                            {{-- Seleção do Pai --}}
                            <div class="space-y-2">
                                <label for="pai_id" class="flex items-center gap-2 text-sm font-bold text-slate-700 uppercase tracking-wider">
                                    <ion-icon name="man-outline" class="text-indigo-500 text-lg"></ion-icon>
                                    Nome do Pai
                                </label>
                                <div class="relative">
                                    <select name="pai_id" id="pai_id" 
                                            class="block w-full pl-4 pr-10 py-3 text-slate-600 bg-slate-50 border border-slate-200 rounded-xl appearance-none focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all cursor-pointer">
                                        <option value="">Selecione para vincular...</option>
                                        @foreach($pais as $pai)
                                            <option value="{{ $pai->id }}" {{ old('pai_id', $crianca->pai_id) == $pai->id ? 'selected' : '' }}>
                                                {{ $pai->nome }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-3 text-slate-400">
                                        <ion-icon name="chevron-down-outline"></ion-icon>
                                    </div>
                                </div>
                                @error('pai_id')
                                    <p class="mt-1 text-xs text-red-500 font-medium flex items-center gap-1">
                                        <ion-icon name="alert-circle"></ion-icon> {{ $message }}
                                    </p>
                                @enderror
                            </div>
                        </div>

                        {{-- Footer do Card / Ações --}}
                        <div class="pt-6 border-t border-slate-100 flex items-center justify-end gap-4">
                            <a href="{{ route('admin.vincular-filhos.index') }}" class="px-6 py-2.5 text-sm font-bold text-slate-500 hover:text-slate-700 transition-colors">
                                Cancelar
                            </a>
                            <button type="submit"
                                    class="inline-flex items-center justify-center gap-2 px-8 py-3 bg-emerald-600 text-white font-bold rounded-xl shadow-lg shadow-emerald-100 hover:bg-emerald-700 hover:-translate-y-0.5 transition-all">
                                <ion-icon name="save-outline" class="text-lg"></ion-icon>
                                Confirmar Vínculo
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </main>
    </div>
</div>
@endsection