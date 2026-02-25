@extends('perfil.layouts.base')

@section('titulo', 'Evento')

@section('conteudo')

<!--Main-->
<main class="max-w-3xl mx-auto mt-24 bg-white p-6 rounded shadow bg-white-300 flex-1 overflow-hidden m-3">

    @component('msg_feedback_session')
    @endcomponent
    
    <h1 class="titulo-1">{{ $evento->nome }}</h1>

    <!-- Informações do evento -->
    <fieldset class="w-full col-span-2 md:col-span-3 p-4 border rounded-md">
        <legend class="text-lg font-semibold mb-2">Informações</legend>
    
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
    </fieldset>

    <br><br>
    <!-- Inscrição em eventos-->
    <fieldset class="w-full col-span-2 md:col-span-3 p-4 border rounded-md">
        <legend class="text-lg font-semibold mb-2">Inscrições dos meus filhos </legend>
        <div class="overflow-x-auto">
            <table class="min-w-full bg-white border border-gray-300 shadow rounded-md">
                <thead>
                    <tr class="bg-gray-100 text-left">
                        <th class="py-2 px-4 border-b">Filho(a)</th>

                        <th class="py-2 px-4 border-b">Classe</th>
                        <th class="py-2 px-4 border-b">Data</th>
                        <th class="py-2 px-4 border-b">Valor</th>
                        <th class="py-2 px-4 border-b">Status</th>
                        <th class="py-2 px-4 border-b">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($inscricoes as $inscricao)
                        <tr>

                            <td class="py-2 px-4 border-b">{{ $inscricao->crianca->nome }}</td>
                            
                            <td class="py-2 px-4 border-b">{{ $inscricao->classe->nome }}</td>
                            <td class="py-2 px-4 border-b">{{ $inscricao->evento->dtInicioFormatado }}</td>
                            <td class="py-2 px-4 border-b">{{ $inscricao->evento->taxa_inscricao_formatado }}</td>
                            <td class="py-2 px-4 border-b">{{ $inscricao->status_pagamento_label }}</td>
                            <td class="py-2 px-4 border-b">
                                <a href="{{ route('perfil.pai.inscricao.show', ['pai' => $pai, 'igreja' => $inscricao->igreja, 'evento' => $inscricao->evento]) }}" class="link">Ver inscrição</a>
                                <a href="{{ route('perfil.pai.inscricao.anexar.comprovante.form', ['pai' => $pai, 'igreja' => $inscricao->igreja, 'evento' => $inscricao->evento, 'inscricao' => $inscricao ]) }}" class="link-yellow">Enviar Comprovante</a>
                                
                                <form action="{{ route('perfil.pai.inscricao.cancelar', ['pai' => $pai, 'igreja' => $inscricao->igreja, 'evento' => $inscricao->evento, 'inscricao' => $inscricao]) }}" method="post" >
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="link-red">Cancelar</button>
                                </form>
                                
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-4 text-center text-gray-500">Nenhuma inscrição exibida.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </fieldset>

    <div class="mt-6 flex justify-center  gap-4">
        <a href="{{ url()->previous() }}" class="bg-gray-300 text-gray-800 font-medium px-4 py-2 rounded hover:bg-gray-400 duration-200">Voltar</a>
    </div>
</main>

@endsection
