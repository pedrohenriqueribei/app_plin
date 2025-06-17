
@extends('perfil.layouts.base')

@section('titulo', 'Fazer Inscrição')

@section('conteudo')

<!--Main-->
<main class="max-w-3xl mx-auto mt-24 bg-white p-6 rounded shadow bg-white-300 flex-1 overflow-hidden m-3">

    @component('msg_feedback_session') @endcomponent
    
    <h1 class="titulo-1">Inscrição</h1>

    <p class="font-bold">Evento na {{ $igreja->nome }}</p>
    <h2 class="titulo-2">{{ $evento->nome }}</h2>

    <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
        <!-- Banner -->
        @if($evento->banner)
            <div class="mb-4 md:col-span-2 text-center">
                <img src="{{ asset('storage/' . $evento->banner) }}" alt="Banner" class="w-40 h-40 object-cover mx-auto shadow">
            </div>
        @endif
        <div>
            <strong>Descrição:</strong>
            <p>{{ $evento->descricao }}</p>
        </div>

        <div>
            <strong>Tipo do evento:</strong>
            <p>{{ $evento->tipo_evento_enum }}</p>
        </div>

        <div>
            <strong>Data Início:</strong>
            <p>{{ $evento->dt_inicio_formatado }}</p>
        </div>

        <div>
            <strong>Hora disponível para check-in</strong>
            <p>{{ $evento->hora_inicio_formatado }}</p>
        </div>

        <div>
            <strong>Data Término:</strong>
            <p>{{ $evento->dt_fim_formatado }}</p>
        </div>

        <div>
            <strong>Hora fim para check-in</strong>
            <p>{{ $evento->hora_fim_formatado }}</p>
        </div>

        <div>
            <strong>Taxa de Inscrição</strong>
            <p>{{ $evento->taxa_inscricao_formatado }}</p>
        </div>

        <div>
            <strong>Data Início das Inscrições</strong>
            <p>{{ $evento->dt_inicio_inscricoes_formatado }}</p>
        </div>

        <div>
            <strong>Data Limite das Inscrições</strong>
            <p>{{ $evento->dt_limite_inscricoes_formatado }}</p>
        </div>

        <div>
            <strong>Permite Apenas Check-in de Inscrito</strong>
            <p>{{ $evento->checkin_somente_inscritos_label }}</p>
        </div>
    </div>

    <br>

    <form action="{{ route('perfil.pai.inscricao.store', ['pai' => $pai, 'igreja' => $igreja, 'evento' => $evento]) }}" method="POST" enctype="multipart/form-data">
        @csrf

        <!-- Filhos -->
        <fieldset class="w-full col-span-2 md:col-span-3 p-4 border rounded-md mt-6">
            <legend class="text-lg font-semibold mb-2">Selecionar o filho(a)</legend>
            <div class="mt-2">    
                <select name="crianca_id" id="crianca_id" class="w-full p-2 border border-gray-300 rounded" >
                    @error('crianca_id') border-red-500 @else border-gray-300 @enderror">

                    @foreach ($pai->filhos as $filho)
                        <option value="{{ $filho->id }}">{{ $filho->nome }}</option>
                    @endforeach
                </select>

                @error('crianca_id')
                    <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
                @enderror
            </div>
        </fieldset>

        <!-- Comprovante -->
        <div class="mb-4">
            <label for="comprovante" class="block text-sm font-medium text-gray-700">Comprovante de pagamento</label>
            <input type="file" name="comprovante" id="comprovante" accept="image/*"  value="{{ old('comprovante') }}"
                class="mt-1 block w-full text-sm text-gray-700 border border-gray-300 rounded-md shadow-sm focus:ring focus:ring-indigo-500">
            <span class="text-yellow-600">{{ $errors->has('comprovante') ? $errors->first('comprovante') : '' }}</span>
        </div>

        <div class="mt-6 flex justify-center">
            <button type="submit" class="bg-yellow-300 text-white text-sm font-medium font-[Poppins] hover:bg-red-500 duration-200 px-4 py-2 rounded botao_alegre">
                Inscrever
            </button>
        </div>
    </form>
</main>

@endsection