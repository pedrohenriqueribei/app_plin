@extends('perfil.layouts.base')

@section('titulo', 'Quero me escalar')

@section('conteudo')


<main class="max-w-4xl mx-auto mt-12 mb-12 px-4">
    @component('msg_feedback_session')
    @endcomponent

    @if($professor->apoio)
        <div class="mb-6 p-4 bg-yellow-50 border border-yellow-100 rounded-xl">
            <p class="text-xs font-bold text-yellow-700">
                Modo Apoio Ativo
            </p>
        </div>
    @endif

    <div class="bg-white rounded-3xl shadow-xl shadow-purple-100 border border-purple-50 overflow-hidden mb-8">
        <div class="p-8 flex flex-col md:flex-row justify-between items-center gap-4 bg-gradient-to-r from-purple-50/50 to-transparent">
            <div>
                <span class="text-[10px] font-black uppercase tracking-widest text-purple-500 italic">Disponibilidade</span>
                <h1 class="text-3xl font-black text-gray-900 leading-none mt-1">Minha <span class="text-purple-600">Escala</span></h1>
                <p class="text-xs font-bold text-gray-400 uppercase mt-2 tracking-tighter">Escolha o melhor dia para servir</p>
            </div>
            <div class="hidden md:block">
                <svg class="w-12 h-12 text-purple-100" fill="currentColor" viewBox="0 0 20 20"><path d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z"/></svg>
            </div>
        </div>
    </div>

    <form action="{{ route('perfil.professor.escala.store', ['professor' => $professor]) }}" method="POST" class="space-y-6">
        @csrf
        
        
        <input type="hidden" name="igreja_id" value="{{ $professor->igreja_id }}">

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            
            <div class="bg-white p-6 rounded-3xl shadow-sm border border-gray-100 group focus-within:border-purple-300 transition-all">
                <label for="dt_escala" class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2 ml-1">Data da Escala</label>
                <input type="date" name="dt_escala" id="dt_escala" required
                    class="w-full bg-transparent border-none focus:ring-0 text-gray-700 font-bold placeholder-gray-300">
            </div>

            <div id="culto_container" class="hidden bg-white p-6 rounded-3xl shadow-sm border border-gray-100 group focus-within:border-purple-300 transition-all">
                <label for="culto_id" class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2 ml-1">Culto Disponível</label>
                <select name="culto_id" id="culto_id" required
                    class="w-full bg-transparent border-none focus:ring-0 text-gray-700 font-bold appearance-none cursor-pointer">
                    <option value="" disabled selected>Selecione a data primeiro...</option>
                    @foreach($cultos as $culto)
                        {{-- O segredo está na linha abaixo: enviando o dia_semana do banco para o JS --}}
                        <option value="{{ $culto->id }}" data-dia="{{ strtolower($culto->dia_da_semana->value) }}">
                            {{ $culto->nome }} - {{ $culto->hr_inicio }}
                        </option>
                    @endforeach
                </select>
            </div>

            @php
                $classesDisponiveis = $professor->apoio 
                    ? $classes // todas as classes (vindo do controller)
                    : $professor->classeAlunos;
            @endphp

            
            <div class="bg-white p-6 rounded-3xl shadow-sm border border-gray-100 md:col-span-2 group focus-within:border-purple-300 transition-all">
                @if($professor->apoio)
                    <p class="text-xs text-purple-500 font-bold mb-2">
                        Você pode escolher qualquer classe para apoiar
                    </p>
                @endif
                
                <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2 ml-1">
                    {{ $professor->apoio ? 'Escolha a Classe que deseja apoiar' : 'Minha Classe / Ministério' }}
                </label>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mt-4">
                    @foreach($classesDisponiveis as $classe)
                        <label class="relative flex flex-col p-4 bg-gray-50 rounded-2xl cursor-pointer hover:bg-purple-50 transition-colors border-2 border-transparent has-[:checked]:border-purple-500 has-[:checked]:bg-purple-50/50">
                            
                            <input type="radio" name="classe_id" value="{{ $classe->id }}" class="sr-only" required>

                            <span class="text-sm font-black text-gray-800 uppercase tracking-tight">
                                {{ $classe->nome }}
                            </span>

                            <span class="text-[9px] font-bold text-gray-400 uppercase tracking-tighter">
                                {{ $classe->idade_min }} a {{ $classe->idade_max }} anos
                            </span>

                            <div class="absolute top-3 right-3 text-purple-600 opacity-0 transition-opacity">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                </svg>
                            </div>
                        </label>
                    @endforeach
                </div>
            </div>

        </div>

        <div class="mt-12 flex flex-col md:flex-row items-center justify-center gap-4">
            <button type="submit" 
                class="w-full md:w-auto px-16 py-4 bg-purple-900 text-white rounded-2xl font-black uppercase tracking-widest text-[10px] hover:bg-purple-600 transition-all duration-300 shadow-xl shadow-purple-100">
                Confirmar Minha Escala
            </button>
            
            <a href="{{ route('perfil.professor.escala.index', ['professor' => $professor]) }}" 
                class="w-full md:w-auto px-10 py-4 bg-white text-gray-400 border border-gray-100 rounded-2xl font-black uppercase tracking-widest text-[10px] hover:text-gray-600 hover:bg-gray-50 transition-all text-center">
                Cancelar
            </a>
        </div>
    </form>
</main>
@endsection

{{-- SELECIONAR O CULTO ATRAVÉS DA DATA ESCOLHIDA --}}
@section('scripts')
<script>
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

    function toggleCulto() {
        if (dtEscala.value) {
            cultoContainer.classList.remove('hidden');
            cultoSelect.setAttribute('required', 'required');
        } else {
            cultoContainer.classList.add('hidden');
            cultoSelect.removeAttribute('required');
            cultoSelect.selectedIndex = 0;
        }
    }

    // executa ao carregar (caso venha preenchido)
    toggleCulto();

    // executa ao mudar data
    dtEscala.addEventListener('change', function () {
        toggleCulto();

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

    flatpickr("#data_escala", {
        dateFormat: "Y-m-d"
    });
</script>

<style>
    /* Estilo para esconder a bolinha do radio mas manter a funcionalidade */
    input[type="radio"]:checked + span + span + div {
        opacity: 1;
    }
</style>

@endsection