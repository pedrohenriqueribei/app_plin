@extends('perfil.layouts.base')

@section('titulo', 'Enviar comprovante')

@section('conteudo')

<!--Main-->
<main class="max-w-3xl mx-auto mt-24 bg-white p-6 rounded shadow bg-white-300 flex-1 overflow-hidden m-3">

    @component('msg_feedback_session')
    @endcomponent
    
    <h1 class="titulo-1">{{ $evento->nome }}</h1>

    <form action="{{ route('perfil.pai.inscricao.anexar.comprovante.store', ['pai' => $pai, 'igreja' => $igreja, 'evento' => $evento, 'inscricao' => $inscricao ]) }}" method="post" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <!-- Comprovante -->
        <div class="mb-4">
            <label for="comprovante" class="block text-sm font-medium text-gray-700">Comprovante de pagamento</label>
            <input type="file" name="comprovante" id="comprovante" accept="image/*"  value="{{ old('comprovante') }}"
                class="mt-1 block w-full text-sm text-gray-700 border border-gray-300 rounded-md shadow-sm focus:ring focus:ring-indigo-500">
            <span class="text-yellow-600">{{ $errors->has('comprovante') ? $errors->first('comprovante') : '' }}</span>
        </div>

        <div class="mt-6 flex justify-center">
            <button type="submit" class="bg-yellow-300 text-white text-sm font-medium font-[Poppins] hover:bg-red-500 duration-200 px-4 py-2 rounded botao_alegre">
                Enviar comprovante de pagamento
            </button>
        </div>
    </form>

    <div class="mt-6 flex justify-center  gap-4">
        <a href="{{ route('perfil.pai.inscricao.show', ['pai' => $pai, 'igreja' => $inscricao->igreja, 'evento' => $inscricao->evento]) }}" class="bg-gray-300 text-gray-800 font-medium px-4 py-2 rounded hover:bg-gray-400 duration-200">Voltar</a>
    </div>
</main>



@endsection
