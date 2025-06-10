@extends('perfil.layouts.base')

@section('titulo', 'Evento')

@section('conteudo')

<!--Main-->
<main class="max-w-3xl mx-auto mt-24 bg-white p-6 rounded shadow ">

    @component('msg_feedback_session')
    @endcomponent

    <h1 class="titulo-1">{{ $inscricao->evento->nome }} </h1>

    <h2 class="titulo-4">Inscrição de: {{ $inscricao->crianca->nome }}</h2>
    <h2 class="titulo-4">Status de pagamento: {{ $inscricao->status_pagamento_label }}</h2>
    <h2 class="titulo-4">Responsável: {{ $inscricao->mae->nome ?? $inscricao->pai->nome }}</h2>
    <br><br><br>

    <!-- Comprovante -->
    @if($inscricao->comprovante)
        <div class="mb-4 md:col-span-2 text-center">
            <img src="{{ asset('storage/' . $inscricao->comprovante) }}" alt="Comprovante de pagamento" class="w-auto h-auto object-cover  mx-auto shadow">
        </div>
        @else
        <div class="mb-4 md:col-span-2 text-center">
            Não há comprovante de pagamento anexo.
        </div>
    @endif

    @if($inscricao->comprovante && $inscricao->status_pagamento_label == 'PENDENTE')
    <form action="{{ route('perfil.coordenador.igreja.inscricao.confirmar.pagamento', ['coordenador' => $coordenador, 'igreja' => $igreja, 'inscricao' => $inscricao]) }}" method="POST">
        @csrf
        @method('PUT')

        <button type="submit" class="link">Confirmar pagamento</button>
    </form>
    @endif

    <div class="mt-6 flex justify-center  gap-4">
        <a href="{{ url()->previous() }}" class="bg-gray-300 text-gray-800 font-medium px-4 py-2 rounded hover:bg-gray-400 duration-200">Voltar</a>
    </div>
</main>


@endsection
