@extends('perfil.layouts.base')

@section('titulo', 'Escala de professores')

@section('conteudo')

@php
    use App\Enums\StatusEscala;
@endphp

<main class="max-w-3xl mx-auto mt-24 bg-white p-6 rounded shadow">

    @component('msg_feedback_session')
    @endcomponent

    <h1 class="titulo-1"><small class="text-sky-300">Escala de professores</small> {{ $evento->nome }}</h1>

    <!-- Informações do evento -->
    <fieldset class="w-full col-span-2 md:col-span-3 p-4 border rounded-md">
        <legend class="text-lg font-semibold mb-2">Informações do evento</legend>
    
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
                <p>{{ !is_null($evento->dt_inicio_inscricoes) ? $evento->dt_inicio_inscricoes_formatado : 'Não informado' }}</p>
            </div>

            <div>
                <strong>Data Limite das Inscrições</strong>
                <p>{{ !is_null($evento->dt_limite_inscricoes) ? $evento->dt_limite_inscricoes_formatado : 'Não informado'}}</p>
            </div>

            <div>
                <strong>Permite Apenas Check-in de Inscrito</strong>
                <p>{{ $evento->checkin_somente_inscritos_label }}</p>
            </div>
        </div>
    </fieldset>
    <br>

    <div class="flex justify-end">
        <a href="{{ route('perfil.coordenador.igreja.escala.evento.create', ['coordenador' => $coordenador, 'igreja' => $igreja, 'evento' => $evento]) }}" class="botao_verde mb-2 ">Escalar professores</a>
    </div>

    <h2 class="titulo-2 mt-2">Escala de professores</h2>

    @if($escalas_evento->count())
        <table class="w-full bg-white shadow rounded overflow-hidden">
            <thead class="bg-gray-100">
                <tr>
                    <th></th>
                    <th class="px-4 py-2 text-left">Classe</th>
                    <th class="px-4 py-2 text-left">Professor</th>
                    <th class="px-4 py-2 text-left">Presença</th>
                    <th class="px-4 py-2 text-left">Ação</th>
                </tr>
            </thead>
            <tbody>
                @foreach($escalas_evento as $escala_evento)
                    <tr class="border-t">
                        <td class="py-2 px-4 border-b">
                            @if($escala_evento->classe->foto)
                                <div class="w-16 h-16 overflow-hidden rounded-md shadow-sm transition-transform duration-300 ease-in-out hover:scale-105 hover:brightness-110">
                                    <img src="{{ asset('storage/' . $escala_evento->classe->foto) }}" alt="logo da classe" class="w-full h-full object-cover">
                                </div>
                            @endif
                        </td>
                        <td class="px-4 py-2">{{ $escala_evento->classe->nome }}</td>
                        <td class="px-4 py-2">{{ $escala_evento->professor->nome }}</td>
                        <td class="px-4 py-2 font-bold text-center text-blue-800">
                            {{ $escala_evento->status_label }}
                        </td>
                        <td class="px-4 py-2">
                            <form action="{{ route('perfil.coordenador.igreja.escala.evento.lancar.presenca', ['coordenador' => $coordenador, 'igreja' => $igreja, 'evento' => $evento, 'escala_evento' => $escala_evento, 'professor' => $escala_evento->professor->id]) }}" method="post" class="flex items-center">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="text-blue-600 hover:font-semibold">
                                    Presente
                                </button>
                            </form>
                            
                            <form action="{{ route('perfil.coordenador.igreja.escala.evento.lancar.falta', ['coordenador' => $coordenador, 'igreja' => $igreja, 'evento' => $evento, 'escala_evento' => $escala_evento, 'professor' => $escala_evento->professor->id]) }}" method="post" class="flex items-center">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="text-red-600 hover:font-semibold">
                                    Falta
                                </button>
                            </form>

                            <form action="{{ route('perfil.coordenador.igreja.escala.evento.cancelar', ['coordenador' => $coordenador, 'igreja' => $igreja, 'evento' => $evento, 'escala_evento' => $escala_evento, 'professor' => $escala_evento->professor->id]) }}" method="post" class="flex items-center">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-orange-500 hover:font-semibold">
                                    Cancelar
                                </button>
                            </form>

                            @if($escala_evento->status != StatusEscala::AUSENTE)
                                <a href="{{ route('perfil.coordenador.igreja.escala.evento.edit', [
                                        'coordenador' => $coordenador, 
                                        'igreja' => $igreja, 
                                        'evento' => $evento, 
                                        'escala_evento' => $escala_evento, 
                                        'professor' => $escala_evento->professor
                                        ]) }}" class="link-yellow">
                                    Editar
                                </a>
                            @else
                                <a href="{{ route('perfil.coordenador.igreja.escala.evento.form.substituir', ['coordenador' => $coordenador, 'igreja' => $igreja, 'evento' => $evento, 'escala_evento' => $escala_evento]) }}" class="link-yellow">Substituir</a>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <p class="text-gray-600">Nenhuma escala cadastrada para esta data e culto.</p>
    @endif

    <br>
    <br>
    <!-- Botão voltar -->
    <div class="flex justify-center">
        
        <a href="{{ route('perfil.coordenador.igreja.calendario.index', ['coordenador' => $coordenador, 'igreja' => $igreja]) }}" class="botao_verde">← Voltar</a>
    </div>
</main>

@endsection
