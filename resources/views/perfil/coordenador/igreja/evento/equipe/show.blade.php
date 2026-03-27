@extends('perfil.layouts.base')

@section('titulo', 'Equipe')

@section('conteudo')
<div class="max-w-3xl mx-auto mt-10">

    <h1 class="text-2xl font-bold">{{ $equipe->nome }}</h1>

    <p class="mt-4 text-gray-600">
        {{ $equipe->descricao }}
    </p>

    <a href="{{ route('perfil.coordenador.igreja.evento.equipe.edit', [
        'coordenador' => $coordenador,
        'igreja' => $igreja,
        'evento' => $evento,
        'equipe' => $equipe
    ]) }}">
        <button class="bg-blue-600 text-white px-4 py-2 rounded">
            Atualizar
        </button>
    </a>

    {{-- Lista de integrantes --}}
    <div class="mt-8">
        <h2 class="text-xl font-semibold">Integrantes</h2>

        @if($equipe->integrantes->isEmpty())
            <p class="text-gray-500 mt-2">Nenhum integrante cadastrado ainda.</p>
        @else
            <ul class="mt-4 space-y-2">
                @foreach($equipe->integrantes as $integrante)
                    <li class="border p-2 rounded">
                        {{-- Exibe o nome do integrante polimórfico --}}
                        {{ $integrante->integrante?->nome ?? 'Integrante sem nome' }}
                        <span class="text-sm text-gray-500">
                            ({{ class_basename($integrante->integrante_type) }})
                        </span>
                    </li>
                @endforeach
            </ul>
        @endif
    </div>

    {{-- Formulário para adicionar integrante --}}
    <div class="mt-8">
        <h2 class="text-xl font-semibold">Adicionar Integrante</h2>

        <form action="{{ route('perfil.coordenador.igreja.evento.equipe.integrantes.store', [
            'coordenador' => $coordenador,
            'igreja' => $igreja,
            'evento' => $evento,
            'equipe' => $equipe
        ]) }}" method="POST" class="mt-4 space-y-4">
            @csrf

            {{-- Exemplo: selecionar um professor ou aluno --}}
            <label for="integrante_id" class="block text-sm font-medium">Selecione o integrante</label>
            <select name="integrante_id" id="integrante_id" class="border rounded w-full p-2">
                @foreach($professores as $professor)
                    <option value="{{ $professor->id }}" data-type="App\Models\Professor">
                        Professor: {{ $professor->nome }}
                    </option>
                @endforeach

                @foreach($alunos as $aluno)
                    <option value="{{ $aluno->id }}" data-type="App\Models\Aluno">
                        Aluno: {{ $aluno->nome }}
                    </option>
                @endforeach
            </select>

            {{-- Campo hidden para o tipo do integrante --}}
            <input type="hidden" name="integrante_type" id="integrante_type" value="">

            <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded">
                Adicionar
            </button>
        </form>
    </div>
</div>
@endsection

@section('stripts')
{{-- Script para pegar o type do option selecionado --}}
<script>
    document.getElementById('integrante_id').addEventListener('change', function() {
        const type = this.options[this.selectedIndex].dataset.type;
        document.getElementById('integrante_type').value = type;
    });
</script>
@endsection