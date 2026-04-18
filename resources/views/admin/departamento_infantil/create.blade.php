@extends('perfil.layouts.base')

@section('titulo', 'Novo Departamento Infantil')

@section('conteudo')

<main class="max-w-3xl mx-auto px-6 pb-20 mt-28">
    
    <header class="mb-10">
        <nav class="flex mb-4">
            <ol class="inline-flex items-center space-x-2 text-[10px] font-black uppercase tracking-[0.2em] text-slate-400">
                <li>Configurações</li>
                <li><svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z"></path></svg></li>
                <li class="text-green-600">Novo Departamento</li>
            </ol>
        </nav>
        <h1 class="text-4xl font-black text-slate-950 tracking-tighter">Configurar Departamento</h1>
        <p class="text-slate-500 font-medium mt-2">Defina a identidade visual e o nome do seu ministério infantil.</p>
    </header>

    <div class="bg-white rounded-[2.5rem] shadow-2xl shadow-slate-200/50 border border-slate-100 overflow-hidden animate-in fade-in slide-in-from-bottom-4 duration-700">
        
        <form action="{{ route('admin.departamento.store', [$igreja]) }}" 
              method="POST" 
              enctype="multipart/form-data" 
              class="p-8 md:p-12 space-y-10">
            @csrf
            
            {{-- Igreja ID Oculto (vindo do contexto) --}}
            <input type="hidden" name="igreja_id" value="{{ $igreja->id }}">

            <div class="space-y-6">
                <label class="block text-[11px] font-black text-slate-400 uppercase tracking-[0.2em]">Logo do Departamento</label>
                
                <div class="flex flex-col md:flex-row items-center gap-8">
                    {{-- Preview da Imagem --}}
                    <div class="relative group">
                        <div class="w-32 h-32 rounded-[2rem] bg-slate-50 border-2 border-dashed border-slate-200 flex items-center justify-center overflow-hidden transition-all group-hover:border-green-300">
                            <img id="preview" class="hidden w-full h-full object-cover">
                            <svg id="placeholder-icon" class="w-8 h-8 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 00-2 2z"></path>
                            </svg>
                        </div>
                    </div>

                    {{-- Input de Arquivo Customizado --}}
                    <div class="flex-1 w-full">
                        <label for="logo" class="relative cursor-pointer">
                            <div class="px-6 py-4 bg-slate-50 border border-slate-200 rounded-2xl text-center hover:bg-slate-100 transition-colors group">
                                <span class="text-xs font-bold text-slate-600 group-hover:text-green-600 transition-colors">Clique para selecionar a imagem</span>
                                <p class="text-[10px] text-slate-400 mt-1 font-medium italic">Recomendado: Quadrado (PNG ou JPG)</p>
                            </div>
                            <input type="file" name="logo" id="logo" class="hidden" accept="image/*" onchange="previewImage(this)">
                        </label>
                        @error('logo') <span class="text-[10px] font-bold text-rose-500 mt-2 block uppercase tracking-wide">{{ $message }}</span> @enderror
                    </div>
                </div>
            </div>

            <hr class="border-slate-100">

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                {{-- Nome Curto/Apelido --}}
                <div class="space-y-2">
                    <label for="nome" class="block text-[11px] font-black text-slate-400 uppercase tracking-[0.2em]">Nome Curto</label>
                    <input type="text" name="nome" id="nome" value="{{ old('nome') }}" placeholder="Ex: Kids, Juniores"
                           class="w-full px-6 py-4 bg-slate-50 border-none rounded-2xl text-sm font-bold text-slate-700 focus:ring-2 focus:ring-green-500/20 transition-all placeholder:text-slate-300">
                    @error('nome') <span class="text-[10px] font-bold text-rose-500 uppercase">{{ $message }}</span> @enderror
                </div>

                {{-- Nome Completo --}}
                <div class="space-y-2">
                    <label for="nome_completo" class="block text-[11px] font-black text-slate-400 uppercase tracking-[0.2em]">Nome Completo</label>
                    <input type="text" name="nome_completo" id="nome_completo" value="{{ old('nome_completo') }}" placeholder="Ex: Departamento Infantil Sede"
                           class="w-full px-6 py-4 bg-slate-50 border-none rounded-2xl text-sm font-bold text-slate-700 focus:ring-2 focus:ring-green-500/20 transition-all placeholder:text-slate-300">
                    @error('nome_completo') <span class="text-[10px] font-bold text-rose-500 uppercase">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="pt-6 flex flex-col md:flex-row gap-4">
                <button type="submit" class="flex-1 inline-flex items-center justify-center gap-3 px-8 py-5 bg-slate-950 text-white text-[11px] font-black uppercase tracking-[0.2em] rounded-2xl shadow-xl shadow-slate-200 hover:bg-green-600 transition-all duration-300 active:scale-[0.98]">
                    Salvar Departamento
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                </button>
                
                <a href="{{ url()->previous() }}" class="inline-flex items-center justify-center px-8 py-5 bg-slate-100 text-slate-500 text-[11px] font-black uppercase tracking-[0.2em] rounded-2xl hover:bg-slate-200 transition-all">
                    Cancelar
                </a>
            </div>
        </form>
    </div>

    <div class="mt-8 text-center">
        <p class="text-[10px] font-bold text-slate-300 uppercase tracking-widest leading-loose">
            Vinculado à unidade: <span class="text-slate-400">{{ $igreja->nome }}</span>
        </p>
    </div>
</main>

{{-- Script para Preview da Imagem --}}
<script>
    function previewImage(input) {
        const file = input.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('preview').src = e.target.result;
                document.getElementById('preview').classList.remove('hidden');
                document.getElementById('placeholder-icon').classList.add('hidden');
            }
            reader.readAsDataURL(file);
        }
    }
</script>

@endsection