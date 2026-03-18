@extends('perfil.layouts.base')

@section('titulo')
    {{ isset($escalas) ? 'Editar Escala' : 'Fazer Escala' }}
@endsection

@section('conteudo')

<main class="max-w-3xl mx-auto mt-24 bg-white p-6 rounded shadow">
    @component('msg_feedback_session') @endcomponent
    
    <h1 class="titulo-1">
        {{ isset($escala_evento) ? 'Atualizar Escala' : 'Nova Escala' }} Evento: {{ $evento->nome }}
    </h1>

    <form action="{{ isset($escala_evento) 
        ? route('perfil.coordenador.igreja.escala.evento.update', ['coordenador' => $coordenador, 'igreja' => $igreja, 'evento' => $evento, 'escala_evento' => $escala_evento, 'professor' => $professor]) 
        : route('perfil.coordenador.igreja.escala.evento.store', ['coordenador' => $coordenador, 'igreja' => $igreja, 'evento' => $evento]) }}" method="POST">

        @csrf
        @if(isset($escala_evento))
            @method('PUT')
        @endif

        <!-- CLASSE -->
        <div class="mb-4">
            <label for="classe_id" class="block font-medium">Classe</label>
            <select name="classe_id" id="classe_id" class="w-full border rounded p-2">
                <option value="">Selecione uma classe</option>
                @foreach($classes as $classe)
                    <option value="{{ $classe->id }}" {{ old('classe_id', $escala_evento->classe_id ?? '') == $classe->id ? 'selected' : '' }}>
                        {{ $classe->nome }}
                    </option>
                @endforeach
            </select>
            @error('classe_id')
                <p class="text-red-500 text-sm">{{ $message }}</p>
            @enderror
        </div>

        <!-- PROFESSOR -->
        <div class="mb-4">
            <label for="professor_id" class="block font-medium">Professor Titular</label>
            <select name="professor_id" id="professor_id" class="w-full border rounded p-2">
                <option value="">Selecione um professor</option>
                @foreach($professores as $professor)
                    <option value="{{ $professor->id }}" {{ old('professor_id', $escala_evento->professor_id ?? '') == $professor->id ? 'selected' : '' }}>
                        {{ $professor->nome_com_classes }}
                    </option>
                @endforeach
            </select>
            @error('professor_id')
                <p class="text-red-500 text-sm">{{ $message }}</p>
            @enderror
        </div>

        <!-- PROFESSOR DE APOIO -->
        <div class="mb-4">
            <label for="professor_apoio" class="block font-medium">Apoio</label>
            <select name="professor_apoio" id="professor_apoio" class="w-full border rounded p-2">
                <option value="">Selecione um professor de apoio</option>
                @foreach($professores as $professor)
                    <option value="{{ $professor->id }}" 
                        {{ old('professor_apoio', $escala_evento->professor_apoio ?? '') == $professor->id ? 'selected' : '' }}>
                        {{ $professor->nome_com_classes }}
                    </option>
                @endforeach
            </select>
            @error('professor_apoio')
                <p class="text-red-500 text-sm">{{ $message }}</p>
            @enderror
        </div>

        <!-- IGREJA -->
        <input type="hidden" name="igreja_id" id="igreja_id" value="{{ $igreja->id }}">

        <!-- DATA DA ESCALA -->
        <input type="hidden" name="dt_escala" id="dt_escala" value="{{ $evento->dt_inicio }}">

        <!-- EVENTO -->
        <input type="hidden" name="evento_id" id="evento_id" value="{{ $evento->id }}">
        
        <div class="text-right">
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                {{ isset($escala_evento) ? 'Atualizar' : 'Salvar' }} Escala
            </button>
        </div>
    </form>

    <a href="{{ route('perfil.coordenador.igreja.escala.evento.show', ['coordenador' => $coordenador, 'igreja' => $igreja, 'evento' => $evento]) }}" class="text-gray-600 hover:text-gray-800">Cancelar</a>

    @if($errors->any())
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
            <ul class="list-disc pl-5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

</main>
@endsection

{{-- Script para carregar professores por classe --}}
@section('scripts')
    <script>
        document.getElementById('classe_id')?.addEventListener('change', function () {
            const classeId = this.value;
            const professorSelect = document.getElementById('professor_id');

            professorSelect.innerHTML = '<option value="">Carregando...</option>';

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
                    professorSelect.innerHTML = '<option value="">Erro ao carregar</option>';
                });
        });
    </script>

    {{-- Script para sugerir culto com base na data --}}
    <script>
        document.getElementById('dt_escala').addEventListener('change', function () {
        //const dataSelecionada = new Date(this.value);
        const cultoSelect = document.getElementById('culto_id');
        const partes = this.value.split('-');
        const dataSelecionada = new Date(partes[0], partes[1] - 1, partes[2]); // ano, mês (0-based), dia

        if (!this.value || isNaN(dataSelecionada.getTime())) {
            return;
        }



        // Obter o dia da semana no formato do ENUM
        const diasEnum = [
            'domingo', 'segunda-feira', 'terca-feira',
            'quarta-feira', 'quinta-feira', 'sexta-feira', 'sabado'
        ];
        const diaSemana = diasEnum[dataSelecionada.getDay()]; // 0=domingo, 1=segunda...

        // Seleciona o culto correspondente
        let encontrou = false;
        for (let option of cultoSelect.options) {
            if (option.dataset.dia === diaSemana) {
                option.selected = true;
                encontrou = true;
                break;
            }
        }

        if (!encontrou) {
            cultoSelect.selectedIndex = 0; // volta pro "Selecione um culto"
        }
    });

    </script>
@endsection

