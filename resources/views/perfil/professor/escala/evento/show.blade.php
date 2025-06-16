@extends('perfil.layouts.base')

@section('titulo', 'Escala em evento')

@php
    use App\Enums\StatusEscala;
@endphp

@section('conteudo')

<main class="max-w-3xl mx-auto mt-24 bg-white p-6 rounded shadow ">

    @component('msg_feedback_session')
    @endcomponent

    <h1 class="titulo-1">Escala no Evento {{ $escala_evento->evento->nome}}</h1>


    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

        <!-- Foto -->
        @if($professor->foto)
            <div class="mb-4 md:col-span-2 text-center">
                <img src="{{ asset('storage/' . $professor->foto) }}" alt="Foto do professor" class="w-20 h-20 object-cover  mx-auto shadow">
            </div>
        @endif
        <div><strong>Nome:</strong> {{ $professor->nome }}</div>

        <fieldset class="w-full col-span-2 md:col-span-3 p-4 border rounded-md">
            <legend class="text-lg font-semibold mb-2">Detalhes</legend>

            <div><strong>Evento:</strong> {{ $escala_evento->evento->nome }}</div>
            <div><strong>Data:</strong> {{ $escala_evento->dt_evento_formatado }}</div>
            
            <div><strong>Hora:</strong> {{ $escala_evento->evento->hora_inicio_formatado }}</div>
            <div><strong>Classe:</strong> {{ $escala_evento->classe->nome }}</div>
            <div><strong>Status:</strong> {{ $escala_evento->status_label }}</div>

            @if ($escala_evento->status === StatusEscala::ESCALADO && \Carbon\Carbon::parse($escala_evento->dt_escala)->isToday() || (\Carbon\Carbon::parse($escala_evento->dt_escala)->isFuture() && $escala_evento->status != StatusEscala::CONFIRMADO))
                <div class="flex justify-center">
                    <strong class="p-2 rounded text-white" style='background-color: #FFA832;'>Você precisa confirmar sua escala desta data.</strong>
                </div>

                <!-- TESTE -->
                <a href="{{ route('perfil.professor.escala.positivo', ['professor' => $professor, 'escala_evento' => $escala_evento]) }}">CONFIRMAR</a>


                <div class="flex justify-center">
                    <form action="{{ route('perfil.professor.escala.positivo', ['professor' => $professor, 'escala_evento' => $escala_evento]) }}" method="POST" class="mt-4">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="botao_azul">Confirmar</button>
                    </form>

                    <div class="flex justify-center">
                    <form action="{{ route('perfil.professor.escala.negativo', ['professor' => $professor, 'escala_evento' => $escala_evento]) }}" method="POST" class="mt-4">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="botao_vermelho">Não Confirmar</button>
                    </form>
                </div>
            @endif
        </fieldset>
    </div>

    <br><br>
    <!-- Botão voltar -->
    <div class="flex justify-center">
        
        <a href="{{ route('perfil.professor.escala.index', ['professor' => $professor]) }}" class="botao_verde">Voltar</a>
        
    </div>
</main>
@endsection