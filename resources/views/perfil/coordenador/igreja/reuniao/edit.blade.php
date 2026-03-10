@extends('perfil.layouts.base')

@section('titulo', 'Editar Reunião')

@section('conteudo')

<main class="max-w-4xl mx-auto mt-12 mb-20 px-4">
    <div class="bg-white rounded-[2.5rem] shadow-2xl shadow-gray-200/50 border border-gray-100 overflow-hidden">
        
        <div class="bg-gradient-to-r from-gray-800 to-gray-900 p-8 text-white relative">
            <div class="relative z-10">
                <span class="text-orange-500 font-black uppercase text-[10px] tracking-[0.3em]">Modo de Edição</span>
                <h1 class="text-3xl font-black tracking-tight mt-1">Ajustar Detalhes</h1>
                <p class="text-gray-400 font-medium">Alterando: {{ $reuniao->titulo }}</p>
            </div>
            <svg class="absolute right-8 top-1/2 -translate-y-1/2 w-24 h-24 text-white/5" fill="currentColor" viewBox="0 0 24 24"><path d="M14.06 9.02l.92.92L5.92 19H5v-.92l9.06-9.06M17.66 3c-.25 0-.51.1-.7.29l-1.83 1.83 3.75 3.75 1.83-1.83c.39-.39.39-1.02 0-1.41l-2.34-2.34c-.2-.2-.45-.29-.71-.29zm-3.6 3.19L3 17.25V21h3.75L17.81 9.94l-3.75-3.75z"/></svg>
        </div>

        <form method="POST" action="{{ route('perfil.coordenador.igreja.reuniao.update', [$coordenador, $igreja, $reuniao]) }}" class="p-8 md:p-12 space-y-10">
            @csrf
            @method('PUT')

            <section class="space-y-6">
                <div class="flex items-center gap-2 mb-2">
                    <span class="w-8 h-8 rounded-lg bg-gray-100 text-gray-600 flex items-center justify-center font-bold text-sm">01</span>
                    <h2 class="text-lg font-black text-gray-800 uppercase tracking-wider">Informações da Pauta</h2>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="md:col-span-2">
                        <label class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-2">Título da Reunião</label>
                        <input type="text" name="titulo" value="{{ old('titulo', $reuniao->titulo) }}"
                            @class([
                                'w-full px-5 py-4 rounded-2xl border-gray-100 bg-gray-50 transition-all font-semibold focus:bg-white focus:ring-4 focus:ring-orange-100 focus:border-orange-500',
                                'border-red-500 ring-4 ring-red-50' => $errors->has('titulo')
                            ]) >
                        @error('titulo') <span class="text-red-500 text-xs font-bold mt-2 ml-2 block">{{ $message }}</span> @enderror
                    </div>

                    <div class="md:col-span-2">
                        <label class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-2">Pauta / Descrição</label>
                        <textarea name="descricao" rows="4" 
                            @class([
                                'w-full px-5 py-4 rounded-2xl border-gray-100 bg-gray-50 transition-all font-medium focus:bg-white focus:ring-4 focus:ring-orange-100 focus:border-orange-500',
                                'border-red-500' => $errors->has('descricao')
                            ])>{{ old('descricao', $reuniao->descricao) }}</textarea>
                        @error('descricao') <span class="text-red-500 text-xs font-bold mt-2 ml-2 block">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-2">Tipo de Público</label>
                        <select name="tipo" class="w-full px-5 py-4 rounded-2xl border-gray-100 bg-gray-50 focus:bg-white focus:ring-4 focus:ring-orange-100 focus:border-orange-500 transition-all font-bold text-gray-700">
                            @foreach(['professores', 'coordenacao', 'pais', 'geral'] as $tipo)
                                <option value="{{ $tipo }}" {{ old('tipo', $reuniao->tipo) == $tipo ? 'selected' : '' }}>{{ ucfirst($tipo) }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-2">Status da Reunião</label>
                        <select name="status" class="w-full px-5 py-4 rounded-2xl border-gray-100 bg-gray-50 focus:bg-white focus:ring-4 focus:ring-orange-100 focus:border-orange-500 transition-all font-bold text-gray-700">
                            @foreach(['agendada', 'realizada', 'cancelada'] as $status)
                                <option value="{{ $status }}" {{ old('status', $reuniao->status) == $status ? 'selected' : '' }}>{{ ucfirst($status) }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </section>

            <hr class="border-gray-100">

            <section class="space-y-6">
                <div class="flex items-center gap-2 mb-2">
                    <span class="w-8 h-8 rounded-lg bg-gray-100 text-gray-600 flex items-center justify-center font-bold text-sm">02</span>
                    <h2 class="text-lg font-black text-gray-800 uppercase tracking-wider">Logística e Horários</h2>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div>
                        <label class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-2">Data</label>
                        <input type="date" name="data" value="{{ old('data', $reuniao->data->format('Y-m-d')) }}"
                            @class([
                                'w-full px-5 py-4 rounded-2xl border-gray-100 bg-gray-50 transition-all font-bold focus:bg-white focus:ring-4 focus:ring-orange-100 focus:border-orange-500',
                                'border-red-500 ring-4 ring-red-50' => $errors->has('data')
                            ]) >
                        @error('data') <span class="text-red-500 text-xs font-bold mt-2 ml-2 block">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-2">Início</label>
                        <input type="time" name="hora_inicio" value="{{ old('hora_inicio', $reuniao->hora_inicio->format('H:i')) }}"
                            @class([
                                'w-full px-5 py-4 rounded-2xl border-gray-100 bg-gray-50 transition-all font-bold focus:bg-white focus:ring-4 focus:ring-orange-100 focus:border-orange-500',
                                'border-red-500 ring-4 ring-red-50' => $errors->has('hora_inicio')
                            ]) >
                        @error('hora_inicio') <span class="text-red-500 text-xs font-bold mt-2 ml-2 block">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-2">Fim</label>
                        <input type="time" name="hora_fim" value="{{ old('hora_fim', $reuniao->hora_fim ? $reuniao->hora_fim->format('H:i') : '') }}"
                            class="w-full px-5 py-4 rounded-2xl border-gray-100 bg-gray-50 focus:bg-white focus:ring-4 focus:ring-orange-100 focus:border-orange-500 transition-all font-bold">
                    </div>
                </div>

                <div class="space-y-4">
                    <div class="flex items-center gap-4 p-4 bg-gray-50 rounded-2xl border border-gray-100">
                        <div class="relative inline-block w-12 h-6 transition duration-200 ease-in-out rounded-full shadow-inner">
                            <input type="checkbox" name="online" id="toggle_online" value="1" {{ old('online', $reuniao->online) ? 'checked' : '' }}
                                   class="absolute w-6 h-6 rounded-full bg-white border-2 border-gray-300 appearance-none cursor-pointer checked:right-0 checked:border-orange-500 right-6 transition-all duration-200" 
                                   onchange="toggleLinkField()">
                            <label for="toggle_online" class="block w-full h-full bg-gray-200 rounded-full cursor-pointer"></label>
                        </div>
                        <label for="toggle_online" class="text-sm font-black text-gray-700 uppercase tracking-tight cursor-pointer">Reunião Online</label>
                    </div>

                    <div id="campo_local" class="{{ old('online', $reuniao->online) ? 'opacity-50' : '' }}">
                        <label class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-2">Local Presencial</label>
                        <input type="text" name="local" value="{{ old('local', $reuniao->local) }}"
                               class="w-full px-5 py-4 rounded-2xl border-gray-100 bg-gray-50 focus:bg-white focus:ring-4 focus:ring-orange-100 focus:border-orange-500 transition-all font-semibold">
                    </div>

                    <div id="campo_link" class="{{ old('online', $reuniao->online) ? '' : 'hidden' }}">
                        <label class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-2">Link da Chamada</label>
                        <input type="url" name="link_reuniao" value="{{ old('link_reuniao', $reuniao->link_reuniao) }}"
                               class="w-full px-5 py-4 rounded-2xl border-orange-200 bg-orange-50/30 focus:bg-white focus:ring-4 focus:ring-orange-100 focus:border-orange-500 transition-all font-semibold text-orange-700">
                    </div>
                </div>
            </section>

            <div class="pt-10 flex flex-col md:flex-row justify-between items-center gap-6">
                <a href="{{ route('perfil.coordenador.igreja.reuniao.show', [$coordenador, $igreja, $reuniao]) }}"
                   class="text-gray-400 font-black uppercase text-xs tracking-[0.2em] hover:text-gray-600 transition">
                    ← Voltar sem salvar
                </a>

                <div class="flex gap-4 w-full md:w-auto">
                    <button type="submit"
                            class="flex-1 md:flex-none px-12 py-5 bg-orange-600 text-white rounded-2xl font-black uppercase text-sm tracking-widest hover:bg-orange-700 transition-all shadow-xl shadow-orange-100 active:scale-95">
                        Atualizar Reunião
                    </button>
                </div>
            </div>
        </form>
    </div>
</main>
@endsection

@section('scripts')

<script>
    window.onload = function() {
        toggleLinkField();
    };

    function toggleLinkField() {
        const isOnline = document.getElementById('toggle_online').checked;
        const campoLink = document.getElementById('campo_link');
        const campoLocal = document.getElementById('campo_local');

        if (isOnline) {
            campoLink.classList.remove('hidden');
            campoLocal.classList.add('opacity-50');
        } else {
            campoLink.classList.add('hidden');
            campoLocal.classList.remove('opacity-50');
        }
    }
</script>

@endsection