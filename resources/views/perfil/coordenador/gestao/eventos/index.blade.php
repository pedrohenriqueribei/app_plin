@extends('perfil.layouts.base')

@section('titulo', 'Gestão de Eventos')

@section('conteudo')

<main class="max-w-3xl mx-auto mt-24 bg-white p-6 rounded shadow ">

    @component('msg_feedback_session') @endcomponent

    
    <h1 class="titulo-1">Gestão de Eventos</h1>

    <h2 class="titulo-2"><small>Evento:</small> {{ $evento->nome }}</h2>

    <fieldset class="w-full col-span-2 md:col-span-3 p-4 border rounded-md">
        <legend class="text-lg font-semibold mb-2">Inscrições Realizadas</legend>

        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
            <div>
                <strong>Pagas:</strong>
                <p>{{ $dadosGrafico['pago'] }}</p>
            </div>

            <div>
                <strong>Pendentes:</strong>
                <p>{{ $dadosGrafico['pendente'] }}</p>
            </div>

            <div>
                <strong>Canceladas:</strong>
                <p>{{ $dadosGrafico['cancelado'] }}</p>
            </div>

            <div>
                <strong>Insetas:</strong>
                <p>{{ $dadosGrafico['isento'] }}</p>
            </div>
        </div>
    </fieldset>

    <br>

    <fieldset class="w-full col-span-2 md:col-span-3 p-4 border rounded-md">
        <legend class="text-lg font-semibold mb-2">Valores</legend>

        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
            <div><strong>Recebido: R$</strong> {{ $dadosGrafico['pago'] * $evento->taxa_inscricao }}</div>
            <div><strong>Pendentes: R$</strong> {{ $dadosGrafico['pendente'] * $evento->taxa_inscricao }}</div>
        </div>
    </fieldset>

    <br>

    <div class="flex justify-center">
        <a href="{{ route('perfil.coordenador.igreja.evento.show', ['coordenador' => $coordenador, 'igreja' => $igreja, 'evento' => $evento]) }}" class="botao_verde">Voltar</a>
    </div>
</main>





@endsection