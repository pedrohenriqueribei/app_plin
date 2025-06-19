
@extends('perfil.layouts.base')

@section('titulo', 'Escalas Sem Confirmação')

@section('conteudo')


<main class="max-w-3xl mx-auto mt-24 bg-white p-6 rounded shadow">

    @component('msg_feedback_session')
    @endcomponent

    <h1 class="titulo-1">Escalas pendentes de Confirmação pelos professores</h1>

    <br>
    <h2 class="titulo-2">De cultos</h2>
    <br>

    <table class="min-w-full bg-white border border-gray-300 text-sm">
        <thead class="bg-gray-100 text-left">
            <tr>
                <th class="px-4 py-2 border-b"></th>
                <th class="px-4 py-2 border-b">Data</th>
                <th class="px-4 py-2 border-b">Culto</th>
                <th class="px-4 py-2 border-b">Classe</th>
                <th class="px-4 py-2 border-b">Professor</th>
                <th class="px-4 py-2 border-b">Status</th>
                <th class="px-4 py-2 border-b">Ação</th>
            </tr>
        </thead>
        <tbody>
            @forelse($escalas_culto as $escala)
                <tr class="hover:bg-gray-100">
                    <td class="py-2 px-4 border-b">
                        @if($escala->culto->banner)
                            <div class="w-16 h-16 overflow-hidden rounded-md shadow-sm transition-transform duration-300 ease-in-out hover:scale-105 hover:brightness-110">
                                <img src="{{ asset('storage/' . $escala->culto->banner) }}" alt="banner" class="w-full h-full object-cover">
                            </div>
                        @endif
                    </td>
                    <td class="py-2 px-4 border-b font-semibold">{{ $escala->dt_escala_formatado }}
                        <p class="text-center"><small>{{$escala->culto->dia_semana_enum}}</small></p>
                    </td>
                    <td class="py-2 px-4 border-b">{{ $escala->culto->nome }}</td>
                    <td class="py-2 px-4 border-b">{{ $escala->classe->nome }}</td>
                    <td class="py-2 px-4 border-b font-semibold">{{ $escala->professor->nome }}</td>
                    <td class="py-2 px-4 border-b">{{ $escala->status_label }}</td>
                    <td class="py-2 px-4 border-b">
                        <a href="{{ route('perfil.coordenador.igreja.escala.substituir', [
                            'coordenador' => $coordenador, 
                            'igreja' => $igreja, 
                            'escala' => $escala
                        ]) }}" class="botao_amarelo">Substituir</a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="py-4 text-center text-gray-500">Nenhuma escala não confirmada.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <br>
    <h2 class="titulo-2">De eventos</h2>
    <br>

    <table class="min-w-full bg-white border border-gray-300 text-sm">
        <thead class="bg-gray-100 text-left">
            <tr>
                <th class="px-4 py-2 border-b"></th>
                <th class="px-4 py-2 border-b">Data</th>
                <th class="px-4 py-2 border-b">Evento</th>
                <th class="px-4 py-2 border-b">Classe</th>
                <th class="px-4 py-2 border-b">Professor</th>
                <th class="px-4 py-2 border-b">Status</th>
                <th class="px-4 py-2 border-b">Ação</th>
            </tr>
        </thead>
        <tbody>
            @forelse($escalas_evento as $escala)
                <tr class="hover:bg-gray-100">
                    <td class="py-2 px-4 border-b">
                        @if($escala->evento->banner)
                            <div class="w-16 h-16 overflow-hidden rounded-md shadow-sm transition-transform duration-300 ease-in-out hover:scale-105 hover:brightness-110">
                                <img src="{{ asset('storage/' . $escala->evento->banner) }}" alt="banner" class="w-full h-full object-cover">
                            </div>
                        @endif
                    </td>
                    <td class="py-2 px-4 border-b font-semibold">{{ $escala->dt_evento_formatado }}</td>
                    <td class="py-2 px-4 border-b">{{ $escala->evento->nome }}</td>
                    <td class="py-2 px-4 border-b">{{ $escala->classe->nome }}</td>
                    <td class="py-2 px-4 border-b font-semibold">{{ $escala->professor->nome }}</td>
                    <td class="py-2 px-4 border-b">{{ $escala->status_label }}</td>
                    <td class="py-2 px-4 border-b">

                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="py-4 text-center text-gray-500">Nenhuma escala não confirmada.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <br>
    <br>
    <!-- Botão voltar -->
    <div class="flex justify-center">
        <a href="{{ route('perfil.coordenador.igreja.escala.index', ['coordenador' => $coordenador, 'igreja' => $igreja]) }}" class="botao_verde">Voltar</a>
    </div>
</main>

@endsection