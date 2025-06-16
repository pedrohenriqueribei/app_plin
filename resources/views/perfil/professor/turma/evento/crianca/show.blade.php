
@extends('perfil.layouts.base')

@section('titulo', 'Check-in da criança')

@section('conteudo')

<main class="max-w-3xl mx-auto mt-24 bg-white p-6 rounded shadow ">

    @component('msg_feedback_session')
    @endcomponent

    

    <h1 class="text-2xl font-bold mb-6 text-gray-800 titulo-1">📋 Check-in da Criança</h1>

    @if(!$escala_evento->esta_no_horario_do_evento)
        <div class="bg-orange-400 rounded-md m-1 p-1">
            <p class="text-white font-semibold text-center">Não está dentro do horário do evento</p>
        </div>
    @endif

    <div class="grid md:grid-cols-3 gap-6 mb-8 items-start">
        {{-- Foto da criança --}}
        <div class="text-center md:col-span-1">
            @if($check_in->crianca->foto)
                <img src="{{ asset('storage/' . $check_in->crianca->foto) }}"
                    alt="Foto de {{ $check_in->crianca->nome }}"
                    class="w-40 h-40 object-cover mx-auto shadow">
            @else
                <div class="w-40 h-40 bg-gray-200 flex items-center justify-center text-gray-500 mx-auto">
                    Sem foto
                </div>
            @endif
            <p class="mt-4 font-semibold text-lg text-gray-700">{{ $check_in->crianca->nome }}</p>
        </div>

        {{-- Informações principais --}}
        <div class="md:col-span-2 grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm text-gray-700">
            <div><strong>Idade:</strong> {{ $check_in->crianca->idade }} anos</div>
            <div><strong>Sexo:</strong> {{ $check_in->crianca->sexo_enum }}</div>
            <div><strong>Alergia:</strong> {{ $check_in->crianca->alergia }}</div>
            <div><strong>Restrição Alimentar:</strong> {{ $check_in->crianca->restricao_alimentar }}</div>
            <div><strong>Medicamentos:</strong> {{ $check_in->crianca->medicamentos }}</div>
            <div><strong>PNE:</strong> {{ $check_in->crianca->pne ? 'Sim' : 'Não' }}</div>
            <div><strong>Classe:</strong> {{ $check_in->classe->nome ?? '-' }}</div>
            <div><strong>Presença:</strong> {{ $check_in->presenca==null ? 'Não registrado' : $check_in->presenca }}</div>
            
            @if(!empty($check_in->culto))
                <div><strong>Culto:</strong> {{ $check_in->culto->nome ?? '-' }}</div>
            @endif
            
            @if(!empty($check_in->evento))
                <div><strong>Evento:</strong> {{ $check_in->evento->nome ?? '-' }}</div>
            @endif
            <div><strong>Check-in feito por:</strong>
                {{ $check_in->mae->nome ?? $check_in->pai->nome ?? '-' }}
            </div>

            <div><strong>Data do check-in:</strong> {{ $check_in->created_at_formatado }}</div>
        </div>
    </div>

    <fieldset class="w-full col-span-2 md:col-span-3 p-4 border rounded-md mt-10">
        <legend class="text-lg font-semibold mb-2">Responsável</legend>

        <div><strong>Nome: </strong>{{ $check_in->mae->nome ?? $check_in->pai->nome }}</div>
        <div><strong>Telefone: </strong>{{ $check_in->mae->telefone ?? $check_in->pai->telefone }}</div>
    </fieldset>
    <br>

    {{-- Observações --}}
    <div class="space-y-6 text-sm text-gray-800">
        <div>
            <h2 class="font-semibold text-gray-900">📝 Observação do Responsável</h2>
            <p class="mt-1 bg-gray-50 p-3 rounded-md border">{{ $check_in->observacao_responsavel ?: 'Nenhuma observação.' }}</p>
        </div>

        <form action="{{ route('perfil.professor.escala.turma.checkin.observacao', ['professor' => $professor, 'escala' => $escala_evento, 'check_in' => $check_in]) }}" method="post">
            @csrf
            @method('PATCH')
            <div>
                <h2 class="font-semibold text-gray-900">📚 Observação do Professor</h2>
                <input type="text" name="observacao_professor" id="observacao_professor" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500" value="{{ $check_in->observacao_professor ?: 'Nenhuma observação.' }}"></input>
            </div>

            @if($escala_evento->esta_no_horario_do_evento)
                <button type="submit" class="botao_amarelo">Atualizar observação</button>
            @endif
        </form>
    </div>

    <fieldset class="w-full col-span-2 md:col-span-3 p-4 border rounded-md mt-10">
        <legend class="text-lg font-semibold mb-2">Responsável acionado</legend>
        
        @if($check_in->acionamentos->isEmpty())
            <p class="text-gray-600">Ainda não foi acionado.</p>
        @else
            <table class="min-w-full bg-white border border-gray-300 shadow rounded-md">
                <thead>
                    <tr class="bg-gray-100 text-left">
                        
                        <th class="py-2 px-4 border-b">Nome</th>
                        <th class="py-2 px-4 border-b">Motivo</th>
                        <th class="py-2 px-4 border-b">Data</th>
                        <th class="py-2 px-4 border-b">Avisado</th>
                        <th class="py-2 px-4 border-b">Pais presente</th>
                        <th class="py-2 px-4 border-b">Ação</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-200">
                    @foreach($check_in->acionamentos as $acionamento)
                        <tr class="hover:bg-gray-100">
                            <td class="py-2 px-4 border-b">{{ $acionamento->checkin->mae->nome ?? $acionamento->checkin->pai->nome }}</td>
                            <td class="py-2 px-4 border-b text-sm">{{ $acionamento->motivo }}</td>
                            <td class="py-2 px-4 border-b text-center">{{ $acionamento->created_at->format('d/m/Y \à\s\ H:i') }}</td>
                            <td class="py-2 px-4 border-b text-center">{{ $acionamento->propagada === null ? 'Não' : 'Sim' }}</td>
                            <td class="py-2 px-4 border-b text-center">{{ $acionamento->atendida === null ? 'Não' : 'Sim' }}</td>
                            <td class="py-2 px-4 border-b">
                                @if($escala_evento->esta_no_horario_do_evento)
                                <form action="{{ route('perfil.professor.escala.turma.evento.chamar.responsavel.confirmar', ['professor' => $professor, 'escala_evento' => $escala_evento, 'check_in' => $acionamento->checkin, 'chamada' => $acionamento]) }}" method="post">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="link-blue text-sm">Confirmar presença do responsável</button>
                                </form>
                                @endif
                            </td>
                        </tr>
                    @endforeach
            </table>
        @endif
    </fieldset>

    <br>
    <br>
    <!-- Botão voltar -->
    <div class="flex justify-center">
        
        <a href="{{ route('perfil.professor.escala.turma.evento.show', ['professor' => $professor, 'escala_evento' => $escala_evento]) }}" class="botao_verde">Voltar</a>
        
    </div>

</main>


@endsection

