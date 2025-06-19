@extends('perfil.layouts.base')

@section('titulo')
    {{ isset($escala) ? 'Editar Escala' : 'Fazer Escala' }}
@endsection

@section('conteudo')
<main class="max-w-3xl mx-auto mt-24 bg-white p-6 rounded shadow">
    <h2 class="text-2xl font-bold mb-6 text-center text-cyan-700 font-[Poppins]">
        {{ isset($escala) ? 'Atualizar Escala' : 'Nova Escala' }}
    </h2>

    <form action="{{ isset($escala) 
        ? route('perfil.coordenador.igreja.escala.update', ['coordenador' => $coordenador, 'igreja' => $igreja, 'escala' => $escala]) 
        : route('perfil.coordenador.igreja.escala.store', ['coordenador' => $coordenador, 'igreja' => $igreja]) }}" method="POST" class="space-y-6">
        @csrf
        @if(isset($escala))
            @method('PUT')
        @endif

        <!-- Data da escala -->
        @if(empty($dt_escala))
            <div>
                <label for="dt_escala" class="block font-semibold mb-1">Data da Escala</label>
                <input type="date" id="dt_escala" name="dt_escala" value="{{ old('dt_escala', isset($escala) ? $escala->dt_escala->format('Y-m-d') : '') }}" required
                    class="w-full border rounded px-3 py-2">
                @error('data')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
        @else
            <div>
                <label for="dt_escala" class="block font-semibold mb-1">Data da Escala</label>
                <input type="date" id="dt_escala" name="dt_escala" value="{{ \Carbon\Carbon::parse($dt_escala)->format('Y-m-d') }}" required
                    class="w-full border rounded px-3 py-2" readonly>
                    @error('data')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
            </div>

        @endif

        <!-- CULTO -->
        <div>
            <label for="culto_id" class="block font-semibold mb-1">Culto</label>
            <select id="culto_id" name="culto_id" required class="w-full border rounded px-3 py-2">
                <option value="">Selecione um culto</option>
                @foreach($cultos as $culto)
                    <option value="{{ $culto->id }}" data-dia="{{ strtolower($culto->dia_da_semana) }}"
                        {{ old('culto_id', isset($escala) ? $escala->culto_id : '') == $culto->id ? 'selected' : '' }}>
                        {{ $culto->nome }} ({{ $culto->dia_semana_enum }})
                    </option>

                @endforeach
            </select>
            @error('culto_id')
                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Classe -->
        <div>
            <label for="classe_id" class="block font-semibold mb-1">Classe</label>
            <select id="classe_id" name="classe_id" required class="w-full border rounded px-3 py-2">
                <option value="">Selecione uma classe</option>
                @foreach($classes as $c)
                    <option value="{{ $c->id }}"
                        {{ old('classe_id', isset($escala) ? $escala->classe_id : request('classe_id')) == $c->id ? 'selected' : '' }}>
                        {{ $c->nome }}
                    </option>
                @endforeach
            </select>
            @error('classe_id')
                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>


        <!-- Professor -->
        <div>
            <label for="professor_id" class="block font-semibold mb-1">Professor</label>
            <select id="professor_id" name="professor_id" required class="w-full border rounded px-3 py-2">
                <option value="">Selecione um professor</option>
                @foreach($professores as $professor)
                    <option value="{{ $professor->id }}" 
                        {{ old('professor_id', isset($escala) ? $escala->professor_id : '') == $professor->id ? 'selected' : '' }}>
                        {{ $professor->nome_com_classes }}
                    </option>
                @endforeach
            </select>
            @error('professor_id')
                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Botões -->
        <div class="pt-4 flex justify-between">
            <a href="{{ route('perfil.coordenador.igreja.escala.index', ['coordenador' => $coordenador, 'igreja' => $igreja]) }}" class="text-gray-600 hover:underline">Cancelar</a>
            <button type="submit" class="botao_alegre p-2">
                {{ isset($escala) ? 'Atualizar' : 'Salvar' }}
            </button>
        </div>

        <!-- IGREJA -->
        <input type="hidden" name="igreja_id" id="igreja_id" value="{{ $igreja->id }}">

        @if($errors->any())
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
            <ul class="list-disc pl-5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    </form>

    {{-- Script para carregar professores por classe --}}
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
</main>
@endsection
