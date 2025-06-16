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

        <!-- Informações do evento -->
        <fieldset class="w-full col-span-2 md:col-span-3 p-4 border rounded-md">
            <legend class="text-lg font-semibold mb-2">Informações do evento</legend>
        
            <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                <!-- Banner -->
                @if($escala_evento->evento->banner)
                    <div class="mb-4 md:col-span-2 text-center">
                        <img src="{{ asset('storage/' . $escala_evento->evento->banner) }}" alt="Banner" class="w-40 h-40 object-cover mx-auto shadow">
                    </div>
                @endif
                <div>
                    <strong>Descrição:</strong>
                    <p>{{ $escala_evento->evento->descricao }}</p>
                </div>

                <div>
                    <strong>Tipo do evento:</strong>
                    <p>{{ $escala_evento->evento->tipo_evento_enum }}</p>
                </div>

                <div>
                    <strong>Data Início:</strong>
                    <p>{{ $escala_evento->evento->dt_inicio_formatado }}</p>
                </div>

                <div>
                    <strong>Hora disponível para check-in</strong>
                    <p>{{ $escala_evento->evento->hora_inicio_formatado }}</p>
                </div>

                <div>
                    <strong>Data Término:</strong>
                    <p>{{ $escala_evento->evento->dt_fim_formatado }}</p>
                </div>

                <div>
                    <strong>Hora fim para check-in</strong>
                    <p>{{ $escala_evento->evento->hora_fim_formatado }}</p>
                </div>

                <div>
                    <strong>Taxa de Inscrição</strong>
                    <p>{{ $escala_evento->evento->taxa_inscricao_formatado }}</p>
                </div>

                <div>
                    <strong>Data Início das Inscrições</strong>
                    <p>{{ !is_null($escala_evento->evento->dt_inicio_inscricoes) ? $escala_evento->evento->dt_inicio_inscricoes_formatado : 'Não informado' }}</p>
                </div>

                <div>
                    <strong>Data Limite das Inscrições</strong>
                    <p>{{ !is_null($escala_evento->evento->dt_limite_inscricoes) ? $escala_evento->evento->dt_limite_inscricoes_formatado : 'Não informado'}}</p>
                </div>

                <div>
                    <strong>Permite Apenas Check-in de Inscrito</strong>
                    <p>{{ $escala_evento->evento->checkin_somente_inscritos_label }}</p>
                </div>
            </div>
        </fieldset>
        <br>

        <fieldset class="w-full col-span-2 md:col-span-3 p-4 border rounded-md">
            <legend class="text-lg font-semibold mb-2">Detalhes</legend>

            <div><strong>Evento:</strong> {{ $escala_evento->evento->nome }}</div>
            <div><strong>Classe:</strong> {{ $escala_evento->classe->nome }}</div>
            <div><strong>Status:</strong> {{ $escala_evento->status_label }}</div>

            @if ($escala_evento->status === StatusEscala::ESCALADO && \Carbon\Carbon::parse($escala_evento->dt_escala)->isToday() || (\Carbon\Carbon::parse($escala_evento->dt_escala)->isFuture() && $escala_evento->status != StatusEscala::CONFIRMADO))
                <div class="flex justify-center">
                    <strong class="p-2 rounded text-white" style='background-color: #FFA832;'>Você precisa confirmar sua escala desta data.</strong>
                </div>

                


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

        <br>

        <fieldset class="w-full col-span-2 md:col-span-3 p-4 border rounded-md">
            <legend class="text-lg font-semibold mb-2">Ações</legend>

            <a href="{{ route('perfil.professor.escala.turma.evento.show', ['professor' => $professor, 'escala_evento' => $escala_evento]) }}" class="botao_azul">Minha turma</a>
        </fieldset>

        <br>

        <fieldset class="w-full col-span-2 md:col-span-3 p-4 border rounded-md mt-10">
            <legend class="text-lg font-semibold mb-2">Inscrições</legend>
        </fieldset>

        <br>

        <fieldset class="w-full col-span-2 md:col-span-3 p-4 border rounded-md">
            <legend class="text-lg font-semibold mb-2">Crianças</legend>
        </fieldset>
    </div>

    <br><br>
    <!-- Botão voltar -->
    <div class="flex justify-center">
        
        <a href="{{ route('perfil.professor.escala.index', ['professor' => $professor]) }}" class="botao_verde">Voltar</a>
        
    </div>
</main>
@endsection