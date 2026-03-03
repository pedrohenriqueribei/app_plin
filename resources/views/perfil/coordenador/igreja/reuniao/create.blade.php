@extends('perfil.layouts.base')

@section('titulo', 'Nova Reunião')

@section('conteudo')

<main class="max-w-4xl mx-auto mt-12 mb-20 px-4">
    <div class="bg-white rounded-[2.5rem] shadow-2xl shadow-gray-200/50 border border-gray-100 overflow-hidden">
        
        @component('msg_feedback_session') @endcomponent

        <div class="bg-gradient-to-r from-orange-500 to-amber-500 p-8 text-white">
            <h1 class="text-3xl font-black tracking-tight">Criar Nova Reunião</h1>
            <p class="text-orange-100 font-medium">Preencha os detalhes para agendar o encontro.</p>
        </div>

        <form method="POST" action="{{ route('perfil.coordenador.igreja.reuniao.store', [$coordenador, $igreja]) }}" class="p-8 md:p-12 space-y-10">
            @csrf

            <section class="space-y-6">
                <div class="flex items-center gap-2 mb-2">
                    <span class="w-8 h-8 rounded-lg bg-orange-100 text-orange-600 flex items-center justify-center font-bold text-sm">01</span>
                    <h2 class="text-lg font-black text-gray-600 uppercase tracking-wider ">Informações Básicas</h2>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="md:col-span-2">
                        <label class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-2">Título da Reunião</label>
                        <input type="text" name="titulo" value="{{ old('titulo') }}" placeholder="Ex: Planejamento Trimestral"
                               class="w-full px-5 py-4 rounded-2xl border-gray-100 bg-gray-50 focus:bg-white focus:ring-4 focus:ring-orange-100 focus:border-orange-500 transition-all font-semibold @error('titulo') border-red-500 ring-4 ring-red-50 @enderror">
                        @error('titulo') <span class="text-red-500 text-xs font-bold mt-2 ml-2">{{ $message }}</span> @enderror
                    </div>

                    <div class="md:col-span-2">
                        <label class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-2">Pauta / Descrição</label>
                        <textarea name="descricao" rows="3" placeholder="O que será discutido?"
                                  class="w-full px-5 py-4 rounded-2xl border-gray-100 bg-gray-50 focus:bg-white focus:ring-4 focus:ring-orange-100 focus:border-orange-500 transition-all font-medium @error('descricao') border-red-500 @enderror">{{ old('descricao') }}</textarea>
                        @error('descricao') <span class="text-red-500 text-xs font-bold mt-2 ml-2">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-2">Tipo de Público</label>
                        <select name="tipo" class="w-full px-5 py-4 rounded-2xl border-gray-100 bg-gray-50 focus:bg-white focus:ring-4 focus:ring-orange-100 focus:border-orange-500 transition-all font-bold text-gray-700">
                            <option value="professores" {{ old('tipo') == 'professores' ? 'selected' : '' }}>Professores</option>
                            <option value="coordenacao" {{ old('tipo') == 'coordenacao' ? 'selected' : '' }}>Coordenação</option>
                            <option value="pais" {{ old('tipo') == 'pais' ? 'selected' : '' }}>Pais</option>
                            <option value="geral" {{ old('tipo') == 'geral' ? 'selected' : '' }}>Geral</option>
                        </select>
                        @error('tipo') <span class="text-red-500 text-xs font-bold mt-2 ml-2">{{ $message }}</span> @enderror
                    </div>
                </div>
            </section>

            <hr class="border-gray-100">

            <section class="space-y-6">
                <div class="flex items-center gap-2 mb-2">
                    <span class="w-8 h-8 rounded-lg bg-orange-100 text-orange-600 flex items-center justify-center font-bold text-sm">02</span>
                    <h2 class="text-lg font-black text-gray-800 uppercase tracking-wider ">Quando e Onde</h2>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div>
                        <label class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-2">Data</label>
                        <input type="date" name="data" value="{{ old('data') }}"
                               class="w-full px-5 py-4 rounded-2xl border-gray-100 bg-gray-50 focus:bg-white focus:ring-4 focus:ring-orange-100 focus:border-orange-500 transition-all font-bold 
                               @error('data') border-red-500 @enderror">
                        @error('data') <span class="text-red-500 text-xs font-bold mt-2 ml-2">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-2">Início</label>
                        <input type="time" name="hora_inicio" value="{{ old('hora_inicio') }}"
                               class="w-full px-5 py-4 rounded-2xl border-gray-100 bg-gray-50 focus:bg-white focus:ring-4 focus:ring-orange-100 focus:border-orange-500 transition-all font-bold 
                               @error('hora_inicio') border-red-500 @enderror">
                        @error('hora_inicio') <span class="text-red-500 text-xs font-bold mt-2 ml-2">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-2">Fim (Opcional)</label>
                        <input type="time" name="hora_fim" value="{{ old('hora_fim') }}"
                               class="w-full px-5 py-4 rounded-2xl border-gray-100 bg-gray-50 focus:bg-white focus:ring-4 focus:ring-orange-100 focus:border-orange-500 transition-all font-bold">
                    </div>
                </div>

                <div class="space-y-4">
                    <div class="flex items-center gap-4 p-4 bg-orange-50 rounded-2xl border border-orange-100">
                        <div class="relative inline-block w-12 h-6 transition duration-200 ease-in-out rounded-full shadow-inner">
                            <input type="checkbox" name="online" id="toggle_online" value="1" {{ old('online') ? 'checked' : '' }} 
                                   class="absolute w-6 h-6 rounded-full bg-white border-2 border-gray-300 appearance-none cursor-pointer checked:right-0 checked:border-orange-500 right-6 transition-all duration-200" onchange="toggleLinkField()">
                            <label for="toggle_online" class="block w-full h-full bg-gray-200 rounded-full cursor-pointer"></label>
                        </div>
                        <label for="toggle_online" class="text-sm font-black text-orange-800 uppercase tracking-tight cursor-pointer">A reunião será online?</label>
                    </div>

                    <div id="campo_local" class="{{ old('online') ? 'opacity-50' : '' }}">
                        <label class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-2">Local Presencial</label>
                        <input type="text" name="local" value="{{ old('local') }}" placeholder="Sala, Endereço ou Departamento"
                               class="w-full px-5 py-4 rounded-2xl border-gray-100 bg-gray-50 focus:bg-white focus:ring-4 focus:ring-orange-100 focus:border-orange-500 transition-all font-semibold">
                        @error('local') <span class="text-red-500 text-xs font-bold mt-2 ml-2">{{ $message }}</span> @enderror
                    </div>

                    <div id="campo_link" class="{{ old('online') ? '' : 'hidden' }}">
                        <label class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-2">Link da Chamada (Meet, Zoom, WhatsApp)</label>
                        <input type="url" name="link_reuniao" value="{{ old('link_reuniao') }}" placeholder="https://meet.google.com/..."
                               class="w-full px-5 py-4 rounded-2xl border-orange-200 bg-orange-50/30 focus:bg-white focus:ring-4 focus:ring-orange-100 focus:border-orange-500 transition-all font-semibold text-orange-700">
                        @error('link_reuniao') <span class="text-red-500 text-xs font-bold mt-2 ml-2">{{ $message }}</span> @enderror
                    </div>
                </div>
            </section>

            <div class="pt-10 flex flex-col md:flex-row justify-between items-center gap-6">
                <a href="{{ route('perfil.coordenador.igreja.agenda.index', [$coordenador, $igreja]) }}"
                   class="text-gray-400 font-black uppercase text-xs tracking-[0.2em] hover:text-gray-600 transition">
                    ← Cancelar Operação
                </a>

                <button type="submit"
                        class="w-full md:w-auto px-10 py-5 bg-gray-900 text-white rounded-2xl font-black uppercase text-sm tracking-widest hover:bg-orange-600 transition-all shadow-xl shadow-gray-200 hover:shadow-orange-200 active:scale-95">
                    Salvar Agendamento
                </button>
            </div>
        </form>
    </div>
</main>

<script>
    // Executa ao carregar para manter o estado caso volte com erro de validação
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