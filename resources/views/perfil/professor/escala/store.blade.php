@extends('perfil.layouts.base')

@section('titulo', 'Minhas escalas')

@php
    use App\Enums\StatusEscala;
@endphp

@section('conteudo')

<main class="max-w-3xl mx-auto mt-24 bg-white p-6 rounded shadow ">

    @component('msg_feedback_session')
    @endcomponent
    
    <h2 class="titulo-1">Minha escala de {{ $escala->dt_escala_formatado }}</h2>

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

            <div><strong>Culto:</strong> {{ $escala->culto->nome }}</div>
            <div><strong>Data:</strong> {{ $escala->dt_escala_formatado }}</div>
            <div><strong>Dia da semana:</strong> {{ $escala->culto->dia_semana_enum }}</div>
            <div><strong>Hora:</strong> {{ $escala->culto->hr_inicio }}</div>
            <div><strong>Classe:</strong> {{ $escala->classe->nome }}</div>
            <div><strong>Status:</strong> {{ $escala->status_label }}</div>

            @if ($escala->status === StatusEscala::ESCALADO && \Carbon\Carbon::parse($escala->dt_escala)->isToday() || (\Carbon\Carbon::parse($escala->dt_escala)->isFuture() && $escala->status != StatusEscala::CONFIRMADO))
                <div class="flex justify-center p-2">
                    <strong class="p-2 rounded text-white" style='background-color: #FFA832;'>Você precisa confirmar sua escala desta data.</strong>
                </div>
                <div class="flex justify-center p-2">
                    <form action="{{ route('perfil.professor.escala.confirmar', ['professor' => $professor, 'escala' => $escala]) }}" method="POST" class="mt-4">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="botao_azul">Confirmar</button>
                    </form>
                </div>
            @endif
        </fieldset>

        <fieldset class="w-full col-span-2 md:col-span-3 p-4 border rounded-md">
            <legend class="text-lg font-semibold mb-2">Ações</legend>

            {{-- Mostrar botão somente se status for ESCALADO --}}
            @if ($escala->status === StatusEscala::ESCALADO && \Carbon\Carbon::parse($escala->dt_escala)->isToday() || \Carbon\Carbon::parse($escala->dt_escala)->isFuture())
                <form action="{{ route('perfil.professor.escala.confirmar', ['professor' => $professor, 'escala' => $escala]) }}" method="POST" class="mt-4">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="botao_azul">Confirmar escala</button>
                </form>
            @endif

            
            {{-- Mostrar botão somente se status for ESCALADO --}}
            @if ($escala->status === StatusEscala::ESCALADO && \Carbon\Carbon::parse($escala->dt_escala)->isToday() || \Carbon\Carbon::parse($escala->dt_escala)->isFuture())
                <form action="{{ route('perfil.professor.escala.naoconfirmar', ['professor' => $professor, 'escala' => $escala]) }}" method="POST" class="inline">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="botao_amarelo"> Não confirmar escala</button>
                </form>
            @endif

            {{-- Mostrar botão de turma somente se o status for confirmado ou presente --}}
            @if ($escala->status === StatusEscala::CONFIRMADO || $escala->status === StatusEscala::PRESENTE)
                <a href="{{ route('perfil.professor.escala.turma.show', ['professor' => $professor, 'escala' => $escala]) }}" class="botao_vermelho">Minha turma</a>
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
