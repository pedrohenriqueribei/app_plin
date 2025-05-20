
@extends('perfil.layouts.base')

@section('titulo')
    {{ isset($escala) ? 'Editar Escala' : 'Fazer Escala' }}
@endsection

@section('conteudo')
<main class="max-w-3xl mx-auto mt-24 bg-white p-6 rounded shadow">
    <h2 class="text-2xl font-bold mb-6 text-center text-cyan-700 font-[Poppins]">
        {{ isset($escala) ? 'Editar Escala' : 'Criar Escala' }}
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
                <p class="text-2xl"> {{ \Carbon\Carbon::parse($dt_escala)->format('d/m/Y') }} </p>
                <input type="hidden" id="dt_escala" name="dt_escala" value="{{ $dt_escala }}">
            </div>
        @endif

        <!-- Culto -->
        @if(empty($culto))
            <div>
                <label for="culto_id" class="block font-semibold mb-1">Culto</label>
                <select id="culto_id" name="culto_id" required class="w-full border rounded px-3 py-2">
                    <option value="">Selecione um culto</option>
                    @foreach($cultos as $culto)
                        <option value="{{ $culto->id }}" 
                            {{ old('culto_id', isset($escala) ? $escala->culto_id : '') == $culto->id ? 'selected' : '' }}>
                            {{ $culto->nome }} ({{ $culto->dia_da_semana }})
                        </option>
                    @endforeach
                </select>
                @error('culto_id')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
        @else
            <div>
                <label for="culto_id" class="block font-semibold mb-1">Culto</label>
                <p class="text-2xl"> {{ $culto->nome }} </p>
                <input type="hidden" id="culto_id" name="culto_id" value="{{ $culto->id }}">
            </div>
        @endif

        <!-- Classe -->
        <div>
            <label for="classe_id" class="block font-semibold mb-1">Classe</label>
            <select id="classe_id" name="classe_id" required class="w-full border rounded px-3 py-2">
                <option value="">Selecione uma classe</option>
                @foreach($classes as $classe)
                    <option value="{{ $classe->id }}" 
                        {{ old('classe_id', isset($escala) ? $escala->classe_id : '') == $classe->id ? 'selected' : '' }}>
                        {{ $classe->nome }}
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
                        {{ $professor->nome }}
                    </option>
                @endforeach
            </select>
            @error('professor_id')
                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Presença 
        <div class="flex items-center space-x-2">
            <input type="checkbox" id="presente" name="presente" value="1" 
            {{ old('presente', isset($escala) ? $escala->presente : false) ? 'checked' : '' }}>
            <label for="presente" class="font-semibold">Presente</label>
        </div>
        -->

        <!-- Botões -->
        <div class="pt-4 flex justify-between">
            <a href="{{ route('perfil.coordenador.igreja.escala.index', ['coordenador' => $coordenador, 'igreja' => $igreja]) }}" class="text-gray-600 hover:underline">Cancelar</a>
            <button type="submit" 
                class="botao_alegre p-2">
                {{ isset($escala) ? 'Atualizar' : 'Salvar' }}
            </button>
        </div>

        <!-- IGREJA -->
        <input type="hidden" name="igreja_id" id="igreja_id" value="{{ $igreja->id }}">
    </form>

   <script>
        document.getElementById('classe_id').addEventListener('change', function () {
            const classeId = this.value;
            const professorSelect = document.getElementById('professor_id');
            console.log('Classe selecionada:', classeId);

            professorSelect.innerHTML = '<option value="">Carregando...</option>';

            // Gera a rota com coordenador e igreja
            const url = `{{ route('perfil.coordenador.ajax.professores.por.classe', ['coordenador' => $coordenador, 'igreja' => $igreja, 'classeId' => 'CLASSE_ID']) }}`.replace('CLASSE_ID', classeId);
            console.log('URL da requisição:', url);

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


</main>
@endsection
