@extends('perfil.layouts.base')

@section('titulo', 'Minhas escalas')

@section('conteudo')

<main class="max-w-3xl mx-auto mt-24 bg-white p-6 rounded shadow ">

    @component('msg_feedback_session')
    @endcomponent
    
    <h1 class="titulo-1">Minha turma de hoje, {{ $escala->dt_escala_formatado }}</h1>

    <h2 class="titulo-2">Culto: {{ $escala->culto->nome}}</h2>

    <h3 class="titulo-3">Classe: {{ $escala->classe->nome }}</h3>

    <h4 class="titulo-4">Professor: {{ $escala->professor->nome }}</h4>

    <fieldset class="w-full col-span-2 md:col-span-3 p-4 border rounded-md mt-10">
        <legend class="text-lg font-semibold mb-2">Crianças</legend>

        @if($checkinCriancas->isEmpty())
            <p class="text-gray-600">Nenhuma criança realizou o check-in ainda.</p>
        @else
            <table class="min-w-full divide-y divide-gray-200 mt-4">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="px-4 py-2 text-left text-sm font-semibold text-gray-700">Nome</th>
                        <th class="px-4 py-2 text-left text-sm font-semibold text-gray-700">Responsável</th>
                        <th class="px-4 py-2 text-left text-sm font-semibold text-gray-700">Horário do Check-in</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @foreach($checkinCriancas as $checkin)
                        <tr>
                            <td class="px-4 py-2">{{ $checkin->crianca->nome }}</td>
                            <td class="px-4 py-2">{{ $checkin->crianca->responsavel->nome ?? '-' }}</td>
                            <td class="px-4 py-2">{{ \Carbon\Carbon::parse($checkin->created_at)->format('H:i') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif

    </fieldset>
</main>


@endsection