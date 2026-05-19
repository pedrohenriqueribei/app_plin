@extends('perfil.layouts.base')

@section('titulo')
    {{ isset($escala) ? 'Editar Escala' : 'Fazer Escala' }}
@endsection

@section('conteudo')
<main class="max-w-3xl mx-auto mt-12 mb-12 px-4">

    @error('escala')
        <div class="flex items-center gap-2 mt-3 p-3 rounded-lg bg-red-100 border border-red-400 text-red-700">
            <x-heroicon-s-exclamation-circle class="w-8"/>
            <span class="font-semibold">{{ $message }}</span>
        </div>
    @enderror


    <div class="bg-white rounded-3xl shadow-xl shadow-gray-200/50 border border-gray-100 overflow-hidden">
        <div class="px-8 py-6 border-b border-gray-50 bg-gray-50/30">
            <h2 class="text-2xl font-black text-gray-800 tracking-tight">
                {{ isset($escala) ? 'Atualizar' : 'Nova' }} <span class="text-green-600">Escala</span>
            </h2>
            <p class="text-xs font-bold text-gray-400 uppercase tracking-widest mt-1">Defina os professores para os próximos cultos</p>
        </div>

        <form action="{{ isset($escala) 
            ? route('perfil.coordenador.igreja.escala.update', ['coordenador' => $coordenador, 'igreja' => $igreja, 'escala' => $escala]) 
            : route('perfil.coordenador.igreja.escala.store', ['coordenador' => $coordenador, 'igreja' => $igreja]) }}" 
            method="POST" class="p-8 space-y-6">
            
            @csrf
            @if(isset($escala))
                @method('PUT')
            @endif

            <!-- DATA ESCALA -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6" >
                <div class="space-y-2">
                    <label for="dt_escala" class="text-[11px] font-black text-gray-500 uppercase tracking-wider ml-1">Data da Escala</label>
                    <input type="date" id="dt_escala" name="dt_escala" 
                        value="{{ old('dt_escala', isset($escala) ? $escala->dt_escala->format('Y-m-d') : (isset($dt_escala) ? \Carbon\Carbon::parse($dt_escala)->format('Y-m-d') : '')) }}" 
                        required {{ isset($dt_escala) ? 'readonly' : '' }}
                        class="w-full bg-gray-50 border-none rounded-2xl px-4 py-3 text-gray-700 font-medium focus:ring-2 focus:ring-green-500/20 transition-all {{ isset($dt_escala) ? 'opacity-60 cursor-not-allowed' : '' }}">
                        
                    @error('dt_escala')
                        <p class="text-red-500 text-[10px] font-bold uppercase mt-1 ml-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- CULTO -->
                <div id="culto_container" class="space-y-2 hidden">
                    <label for="culto_id" class="text-[11px] font-black text-gray-500 uppercase tracking-wider ml-1">
                        Culto Correspondente a data
                    </label>
                    <select id="culto_id" name="culto_id" 
                        class="w-full bg-gray-50 border-none rounded-2xl px-4 py-3 text-gray-700 font-medium focus:ring-2 focus:ring-green-500/20 transition-all appearance-none">
                        <option value="">Selecione um culto</option>
                        @foreach($cultos as $culto)
                            <option value="{{ $culto->id }}" 
                                data-dia="{{ strtolower($culto->dia_da_semana->value) }}"
                                {{ old('culto_id', $escala->culto_id ?? '') == $culto->id ? 'selected' : '' }}>
                                {{ $culto->nome }} ({{ $culto->dia_semana_enum }})
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <!-- CLASSE -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="space-y-2">
                    <label for="classe_id" class="text-[11px] font-black text-gray-500 uppercase tracking-wider ml-1">Classe</label>
                    <select id="classe_id" name="classe_id" required 
                        class="w-full bg-gray-50 border-none rounded-2xl px-4 py-3 text-gray-700 font-medium focus:ring-2 focus:ring-green-500/20 transition-all">
                        <option value="">Selecione uma classe</option>
                        @foreach($classes as $c)
                            <option value="{{ $c->id }}"
                                {{ old('classe_id', isset($escala) ? $escala->classe_id : request('classe_id')) == $c->id ? 'selected' : '' }}>
                                {{ $c->nome }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- PROFESSOR TITULAR -->
                <div class="space-y-2">
                    <label for="professor_id" class="text-[11px] font-black text-gray-500 uppercase tracking-wider ml-1">Professor Principal</label>
                    <select id="professor_id" name="professor_id"  
                        class="w-full bg-gray-50 border-none rounded-2xl px-4 py-3 text-gray-700 font-medium focus:ring-2 focus:ring-green-500/20 transition-all border-2 border-transparent focus:border-green-100">
                        <option value="">Selecione um(a) professor(a)</option>
                        @foreach($professores as $professor)
                            <option value="{{ $professor->id }}" 
                                {{ old('professor_id', isset($escala) ? $escala->professor_id : '') == $professor->id ? 'selected' : '' }}>
                                {{ $professor->nome_com_classes }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- PROFESSOR DE APOIO -->
                <div class="mb-4">
                    <label for="professor_apoio" class="text-[11px] font-black text-gray-500 uppercase tracking-wider ml-1">Professor de Apoio</label>
                    <select name="professor_apoio" id="professor_apoio" class="w-full bg-gray-50 border-none rounded-2xl px-4 py-3 text-gray-700 font-medium focus:ring-2 focus:ring-green-500/20 transition-all border-2 border-transparent focus:border-green-100">
                        <option value="">Selecione um professor de apoio</option>
                        @foreach($professores as $professor)
                            <option value="{{ $professor->id }}" 
                                {{ old('professor_apoio', $escala->professor_apoio ?? '') == $professor->id ? 'selected' : '' }}>
                                {{ $professor->nome_com_apoio }}
                            </option>
                        @endforeach
                    </select>
                    @error('professor_apoio')
                        <p class="text-red-500 text-sm">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            @if($errors->any())
            <div class="bg-red-50 border border-red-100 p-4 rounded-2xl">
                <div class="flex">
                    <svg class="h-5 w-5 text-red-400 mr-2" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/></svg>
                    <ul class="text-xs font-bold text-red-600 uppercase tracking-tighter">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
            @endif

            <div class="pt-6 border-t border-gray-50 flex items-center justify-between">
                <a href="{{ route('perfil.coordenador.igreja.escala.index', ['coordenador' => $coordenador, 'igreja' => $igreja]) }}" 
                   class="text-xs font-black text-gray-400 uppercase tracking-widest hover:text-gray-600 transition-colors">
                    Cancelar
                </a>
                
                <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-10 py-4 rounded-2xl font-black uppercase tracking-widest text-xs shadow-lg shadow-green-200 transition-all active:scale-95">
                    {{ isset($escala) ? 'Atualizar Escala' : 'Salvar Escala' }}
                </button>
            </div>

            <input type="hidden" name="igreja_id" value="{{ $igreja->id }}">
        </form>
    </div>
</main>
@endsection

{{-- Script: Carregar professores por classe --}}
@section('scripts')
<script>
    document.getElementById('classe_id')?.addEventListener('change', function () {
        const classeId = this.value;
        const professorSelect = document.getElementById('professor_id');

        professorSelect.innerHTML = '<option value="">Buscando professores...</option>';

        const url = `{{ route('perfil.coordenador.ajax.professores.por.classe', ['coordenador' => $coordenador, 'igreja' => $igreja, 'classeId' => 'CLASSE_ID']) }}`.replace('CLASSE_ID', classeId);

        fetch(url)
            .then(response => response.json())
            .then(data => {
                professorSelect.innerHTML = '<option value="">Selecione um professor</option>';
                data.forEach(professor => {
                    const option = document.createElement('option');
                    option.value = professor.id;
                    option.textContent = professor.nome;
                    professorSelect.appendChild(option);
                });
            })
            .catch(() => {
                professorSelect.innerHTML = '<option value="">Erro ao carregar dados</option>';
            });
    });

    
    document.getElementById('dt_escala').addEventListener('change', function () {
        const cultoSelect = document.getElementById('culto_id');
        const partes = this.value.split('-');
        const dataSelecionada = new Date(partes[0], partes[1] - 1, partes[2]);

        if (!this.value || isNaN(dataSelecionada.getTime())) return;

        const diasEnum = ['domingo', 'segunda-feira', 'terca-feira', 'quarta-feira', 'quinta-feira', 'sexta-feira', 'sabado'];
        const diaSemana = diasEnum[dataSelecionada.getDay()];

        let encontrou = false;
        for (let option of cultoSelect.options) {
            if (option.dataset.dia === diaSemana) {
                option.selected = true;
                encontrou = true;
                break;
            }
        }

        if (!encontrou) cultoSelect.selectedIndex = 0;
    });

    const dtEscala = document.getElementById('dt_escala');
    const cultoContainer = document.getElementById('culto_container');
    const cultoSelect = document.getElementById('culto_id');

    function atualizarCultoPorData() {
        if (!dtEscala.value) {
            cultoContainer.classList.add('hidden');
            cultoSelect.removeAttribute('required');
            return;
        }

        // Mostra o campo
        cultoContainer.classList.remove('hidden');
        cultoSelect.setAttribute('required', 'required');

        // Lógica do dia da semana (apenas se não houver um culto já selecionado pelo Blade/Old)
        // Se você quiser que a data SEMPRE mande no culto, remova o "if" abaixo
        if (cultoSelect.selectedIndex <= 0) { 
            const partes = dtEscala.value.split('-');
            const dataSelecionada = new Date(partes[0], partes[1] - 1, partes[2]);
            
            if (isNaN(dataSelecionada.getTime())) return;

            const diasEnum = ['domingo', 'segunda-feira', 'terca-feira', 'quarta-feira', 'quinta-feira', 'sexta-feira', 'sabado'];
            const diaSemana = diasEnum[dataSelecionada.getDay()];

            for (let option of cultoSelect.options) {
                if (option.dataset.dia === diaSemana) {
                    option.selected = true;
                    break;
                }
            }
        }
    }

    // Executa ao carregar a página
    atualizarCultoPorData();

    // Executa ao mudar a data
    dtEscala.addEventListener('change', atualizarCultoPorData);

</script>
@endsection