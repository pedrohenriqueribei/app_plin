@extends('perfil.layouts.base')

@section('titulo', 'Escala em evento')

@php
    use App\Enums\StatusEscala;
@endphp

@section('conteudo')

<main class="max-w-3xl mx-auto mt-24 bg-white p-6 rounded shadow ">

    @component('msg_feedback_session')
    @endcomponent

    <h1 class="titulo-1">Minha Turma no Evento {{ $escala_evento->evento->nome}}</h1>

    <h2 class="titulo-2">Evento: {{ $escala_evento->evento->nome}}</h2>

    <h3 class="titulo-3">Classe: {{ $escala_evento->classe->nome }}</h3>

    <h4 class="titulo-4">Professor: {{ $escala_evento->professor->nome }}</h4>
    
    <br>
    <fieldset class="w-full col-span-2 md:col-span-3 p-4 border rounded-md mt-10">
        <legend class="text-lg font-semibold mb-2">Crianças</legend>

        @if($checkinCriancas->isEmpty())
            <p class="text-gray-600">Nenhuma criança realizou o check-in ainda.</p>
        @else
            <table class="min-w-full bg-white border border-gray-300 shadow rounded-md">
                <thead>
                    <tr class="bg-gray-100 text-left">
                        <th class="py-2 px-4 border-b"></th>
                        <th class="py-2 px-4 border-b">Nome</th>
                        <th class="py-2 px-4 border-b">Sexo</th>
                        <th class="py-2 px-4 border-b">Idade</th>
                        <th class="py-2 px-4 border-b">Responsável</th>
                        <th class="py-2 px-4 border-b">Presença</th>
                        <!--<th class="px-4 py-2 text-left text-sm font-semibold text-gray-700">Horário do Check-in</th>-->
                        <th class="py-2 px-4 border-b">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($checkinCriancas as $checkin)
                        <tr class="hover:bg-gray-100">
                            <td class="py-2 px-4 border-b">
                                @if($checkin->crianca->foto)
                                    <div class="w-24 h-24 overflow-hidden rounded-md shadow-sm transition-transform duration-300 ease-in-out hover:scale-105 hover:brightness-110">
                                        <img src="{{ asset('storage/' . $checkin->crianca->foto) }}" alt="Foto da criança" class="w-full h-full object-cover">
                                    </div>
                                @endif
                            </td>
                            <td class="px-4 py-2 text-sm">
                                <a href="{{ route('perfil.professor.escala.turma.evento.checkin.crianca', ['professor' => $professor, 'escala_evento' => $escala_evento, 'check_in' => $checkin]) }}" class="link">
                                    {{ $checkin->crianca->nome }}
                                </a>
                            </td>
                            <td class="px-4 py-2 text-sm">{{ $checkin->crianca->sexo_enum }}</td>
                            <td class="px-4 py-2 text-sm text-center">{{ $checkin->crianca->idade }}</td>
                            <td class="px-4 py-2 text-sm">{{ $checkin->mae->nome ?? $checkin->pai->nome ?? '-' }}</td>
                            <td class="px-4 py-2 text-sm">{{ $checkin->presenca_formatada  }}</td>
                            <!--<td class="px-4 py-2">{{ \Carbon\Carbon::parse($checkin->created_at)->format('H:i') }}</td>-->
                            <td class="px-4 py-2">
                                @if($escala_evento->esta_no_horario_do_evento)
                                    <form action="{{ route('perfil.professor.escala.turma.evento.chamada.presenca', ['professor' => $professor, 'escala_evento' => $escala_evento, 'check_in' => $checkin]) }}" method="POST" class="mt-4">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="link text-sm">Marcar presença</button>
                                    </form>

                                    <form action="{{ route('perfil.professor.escala.turma.evento.chamada.falta', ['professor' => $professor, 'escala_evento' => $escala_evento, 'check_in' => $checkin]) }}" method="POST" class="mt-4">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="link-red text-sm">Marcar falta</button>
                                    </form>
                                    
                                    @if($checkin->temChamadaEmAberto())
                                        <div class="text-center">
                                            <a href="{{ route('perfil.professor.escala.turma.checkin.crianca', ['professor' => $professor, 'escala_evento' => $escala_evento, 'check_in' => $checkin]) }}" class="link">
                                                Ver acionamento do responsável
                                            </a>
                                        </div>
                                    @else
                                        <div class="text-center">
                                            <a href="{{ route('perfil.professor.escala.turma.evento.chamar.responsavel.create', ['professor' => $professor, 'escala_evento' => $escala_evento, 'check_in' => $checkin]) }}" class="text-sm text-blue-600 font-semibold hover:text-yellow-400">
                                                Chamar responsável
                                            </a>
                                        </div>
                                    @endif
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </fieldset>

     <br>
    <br>
    <!-- Botão voltar -->
    <div class="flex justify-center">
        
        <a href="{{ route('perfil.professor.escala.evento.show', ['professor' => $professor, 'escala_evento' => $escala_evento ]) }}" class="botao_verde">Voltar</a>
        
    </div>
</main>

@endsection