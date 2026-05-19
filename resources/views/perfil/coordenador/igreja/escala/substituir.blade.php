@extends('perfil.layouts.base')

@section('titulo', 'Substituir Professor') 

@section('conteudo')
<main class="max-w-4xl mx-auto mt-12 mb-12 px-4">
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
        
        <div class="bg-slate-50 border-b border-slate-200 p-8">
            <div class="flex items-center gap-4">
                <div class="p-3 bg-cyan-100 rounded-lg text-cyan-700">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4" />
                    </svg>
                </div>
                <div>
                    <h2 class="text-2xl font-bold text-slate-800 font-[Poppins]">Substituir Professor</h2>
                    <p class="text-slate-500 text-sm">Altere a regência de uma escala específica com rapidez.</p>
                </div>
            </div>
        </div>

        <form action="{{ route('perfil.coordenador.igreja.escala.update.substituir', ['coordenador' => $coordenador, 'igreja' => $igreja, 'escala' => $escala]) }}" 
              method="POST" class="p-8 space-y-8">
            @csrf
            @method('PATCH')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                
                <div class="space-y-1">
                    <label for="dt_escala" class="block text-sm font-semibold text-slate-700">Data da Escala</label>
                    <div class="relative">
                        <input type="date" id="dt_escala" name="dt_escala" 
                               value="{{ empty($dt_escala) ? old('dt_escala', $escala->dt_escala->format('Y-m-d')) : \Carbon\Carbon::parse($dt_escala)->format('Y-m-d') }}" 
                               {{ !empty($dt_escala) ? 'readonly' : '' }}
                               required
                               class="w-full rounded-xl border-slate-300 shadow-sm focus:border-cyan-500 focus:ring focus:ring-cyan-200 transition-all {{ !empty($dt_escala) ? 'bg-slate-50 text-slate-500 cursor-not-allowed' : '' }}">
                    </div>
                    @error('dt_escala') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="space-y-1">
                    <label for="culto_id" class="block text-sm font-semibold text-slate-700">Culto Correspondente</label>
                    <select id="culto_id" name="culto_id" required 
                            class="w-full rounded-xl border-slate-300 shadow-sm focus:border-cyan-500 focus:ring focus:ring-cyan-200 transition-all">
                        <option value="">Selecione o culto</option>
                        @foreach($cultos as $culto)
                            <option value="{{ $culto->id }}" data-dia="{{ strtolower($culto->dia_da_semana->value) }}"
                                {{ old('culto_id', $escala->culto_id ?? '') == $culto->id ? 'selected' : '' }}>
                                {{ $culto->nome }} ({{ $culto->dia_semana_enum }})
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <hr class="border-slate-100">

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                
                <div class="space-y-1">
                    <label for="classe_id" class="block text-sm font-semibold text-slate-700">Classe</label>
                    <select id="classe_id" name="classe_id" required 
                            class="w-full rounded-xl border-slate-300 shadow-sm focus:border-cyan-500 focus:ring focus:ring-cyan-200 transition-all">
                        <option value="">Selecione uma classe</option>
                        @foreach($classes as $c)
                            <option value="{{ $c->id }}"
                                {{ old('classe_id', $escala->classe_id ?? request('classe_id')) == $c->id ? 'selected' : '' }}>
                                {{ $c->nome }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Professor titular -->
                <div class="space-y-1">
                    <label for="professor_id" class="block text-sm font-semibold text-slate-700">Novo Professor</label>
                    <div class="relative">
                        <select id="professor_id" name="professor_id" required 
                                class="w-full rounded-xl border-slate-300 shadow-sm focus:border-cyan-500 focus:ring focus:ring-cyan-200 transition-all appearance-none">
                            <option value="">Selecione um professor</option>
                            @foreach($professores as $professor)
                                <option value="{{ $professor->id }}" 
                                    {{ old('professor_id', $escala->professor_id ?? '') == $professor->id ? 'selected' : '' }}>
                                    {{ $professor->nome_com_classes }}
                                </option>
                            @endforeach
                        </select>
                        <div id="loader_professor" class="hidden absolute right-8 top-2.5">
                            <div class="animate-spin h-5 w-5 border-2 border-cyan-500 border-t-transparent rounded-full"></div>
                        </div>
                    </div>
                </div>

                <!-- PROFESSOR DE APOIO -->
                <div class="space-y-1">
                    <label for="professor_apoio" class="block text-sm font-semibold text-slate-700">Professor de Apoio (Opcional)</label>
                    <select id="professor_apoio" name="professor_apoio" 
                            class="w-full rounded-xl border-slate-300 shadow-sm focus:border-cyan-500 focus:ring focus:ring-cyan-200 transition-all">
                        <option value="">Sem apoio</option>
                        @foreach($professores as $professor)
                            <option value="{{ $professor->id }}" 
                                {{ old('professor_apoio', $escala->professor_apoio) == $professor->id ? 'selected' : '' }}>
                                {{ $professor->nome_com_classes }}
                            </option>
                        @endforeach
                    </select>
                    @error('professor_apoio')
                        <p class="text-red-500 text-sm">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            @if($errors->any())
                <div class="bg-red-50 border-l-4 border-red-500 p-4 rounded-md">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <svg class="h-5 w-5 text-red-400" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                            </svg>
                        </div>
                        <div class="ml-3">
                            <ul class="text-sm text-red-700 list-disc pl-5">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
            @endif

            <div class="flex items-center justify-between pt-6 border-t border-slate-100">
                <a href="{{ route('perfil.coordenador.igreja.escala.index', ['coordenador' => $coordenador, 'igreja' => $igreja]) }}" 
                   class="text-sm font-medium text-slate-500 hover:text-slate-700 transition-colors">
                    ← Voltar para escala
                </a>
                
                <button type="submit" class="bg-cyan-600 hover:bg-cyan-700 text-white font-bold py-3 px-8 rounded-xl shadow-lg shadow-cyan-200 transition-all transform hover:-translate-y-0.5 active:scale-95">
                    Confirmar Substituição
                </button>
            </div>

            <input type="hidden" name="igreja_id" value="{{ $igreja->id }}">
        </form>
    </div>
</main>
@endsection

@section('scripts')
<script>
    const elClasse = document.getElementById('classe_id');
    const elProfessor = document.getElementById('professor_id');
    const elData = document.getElementById('dt_escala');
    const elCulto = document.getElementById('culto_id');
    const loader = document.getElementById('loader_professor');

    // 1. AJAX Professores por Classe
    elClasse?.addEventListener('change', async function () {
        const classeId = this.value;
        if (!classeId) return;

        // Feedback visual
        elProfessor.classList.add('opacity-50');
        loader.classList.remove('hidden');
        elProfessor.innerHTML = '<option value="">Buscando professores...</option>';

        const url = `{{ route('perfil.coordenador.ajax.professores.por.classe', ['coordenador' => $coordenador, 'igreja' => $igreja, 'classeId' => 'CLASSE_ID']) }}`.replace('CLASSE_ID', classeId);

        try {
            const response = await fetch(url);
            const data = await response.json();

            elProfessor.innerHTML = '<option value="">Selecione um professor</option>';
            data.forEach(p => {
                const opt = new Option(p.nome, p.id);
                elProfessor.add(opt);
            });
        } catch (error) {
            elProfessor.innerHTML = '<option value="">Erro ao carregar dados</option>';
        } finally {
            elProfessor.classList.remove('opacity-50');
            loader.classList.add('hidden');
        }
    });

    // 2. Sugestão Automática de Culto
    elData?.addEventListener('change', function () {
        if (!this.value) return;

        const partes = this.value.split('-');
        const dataSelecionada = new Date(partes[0], partes[1] - 1, partes[2]);
        
        const diasEnum = ['domingo', 'segunda-feira', 'terca-feira', 'quarta-feira', 'quinta-feira', 'sexta-feira', 'sabado'];
        const diaSemana = diasEnum[dataSelecionada.getDay()];

        let encontrou = false;
        Array.from(elCulto.options).forEach(opt => {
            if (opt.dataset.dia === diaSemana) {
                opt.selected = true;
                encontrou = true;
            }
        });

        if (!encontrou) elCulto.selectedIndex = 0;
    });
</script>
@endsection