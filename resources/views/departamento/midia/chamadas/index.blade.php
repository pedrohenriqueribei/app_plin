
@extends('perfil.layouts.base')

@vite(['resources/css/inicial/styles.css', 'resources/css/inicial/all.css', 'resources/js/main.js'])

@section('titulo', 'Departamento de Mídia')

@section('conteudo')


<main class="bg-white-300 flex-1 p-3 overflow-hidden mt-20">

    @component('msg_feedback_session')
    @endcomponent

    <h1 class="titulo-1">Painel do Departamento de Mídia</h1>

    <fieldset class="w-full col-span-2 md:col-span-3 p-4 border rounded-md mt-10">
        <legend class="text-lg font-semibold mb-2">Pedidos de acionamento de responsáveis</legend>

        @if($chamadas->isEmpty())
            <p class="text-gray-600">Nenhum pedido de acionamento de responsáveis solicitada.</p>
        @else
            <table class="min-w-full bg-white border border-gray-300 shadow rounded-md">
                <thead>
                    <tr class="bg-gray-100 text-left">
                        <th class="py-2 px-4 border-b"></th>
                        <th class="py-2 px-4 border-b">Nome</th>
                        <th class="py-2 px-4 border-b">Responsável</th>
                        <th class="py-2 px-4 border-b">Exibido</th>
                        <th class="py-2 px-4 border-b">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($chamadas as $chamada)
                        <tr class="hover:bg-gray-100">
                            <td class="py-2 px-4 border-b">
                                @if($chamada->checkin->crianca->foto)
                                    <div class="w-24 h-24 overflow-hidden rounded-md shadow-sm transition-transform duration-300 ease-in-out hover:scale-105 hover:brightness-110">
                                        <img src="{{ asset('storage/' . $chamada->checkin->crianca->foto) }}" alt="Foto da criança" class="w-full h-full object-cover">
                                    </div>
                                @endif
                            </td>
                            <td class="px-4 py-2">{{ $chamada->checkin->crianca->nome }}</td>
                            <td class="px-4 py-2">{{ $chamada->checkin->mae->nome ?? $chamada->checkin->pai->nome }}</td>
                            <td class="px-4 py-2 {{ $chamada->checkin->propagado != true ? 'text-red-500 font-semibold'  : ''  }}">{{ $chamada->checkin->propagado === true ? 'Exibido' : "Não exibido" }}</td>
                            <td class="px-4 py-2 text-blue-500">
                                <a href="{{ route('departamento.midia.chamadas.show', ['igreja' => $chamada->igreja, 'check_in' => $chamada->checkin, 'chamada' => $chamada]) }}" class="link-blue">
                                    Exibir no painel
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </fieldset>
</main>


@endsection