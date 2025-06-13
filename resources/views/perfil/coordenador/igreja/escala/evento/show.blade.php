@extends('perfil.layouts.base')

@section('titulo', 'Escala de professores')

@section('conteudo')

<main class="max-w-3xl mx-auto mt-24 bg-white p-6 rounded shadow">

    @component('msg_feedback_session')
    @endcomponent

    <h1 class="titulo-1"><small>Escala de professores</small> {{ $evento->nome }}</h1>

    <div class="bg-white shadow rounded p-4 mb-6">
        <p><strong>Data:</strong> {{ $evento->dt_inicio_formatado }}</p>
        <p><strong>Termina em:</strong>{{ $evento->dt_fim_formatado }}</p>
    </div>

    <div class="flex justify-end">
        <a href="{{ route('perfil.coordenador.igreja.escala.evento.create', ['coordenador' => $coordenador, 'igreja' => $igreja, 'evento' => $evento]) }}" class="botao_verde mb-2 ">Escalar professores</a>
    </div>

    <h2 class="titulo-2 mt-2">Escala de professores</h2>

    @if($escalas->count())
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
                @foreach($escalas as $escala)
                    <tr class="border-t">
                        <td class="py-2 px-4 border-b">
                            @if($escala->classe->foto)
                                <div class="w-16 h-16 overflow-hidden rounded-md shadow-sm transition-transform duration-300 ease-in-out hover:scale-105 hover:brightness-110">
                                    <img src="{{ asset('storage/' . $escala->classe->foto) }}" alt="logo da classe" class="w-full h-full object-cover">
                                </div>
                            @endif
                        </td>
                        <td class="px-4 py-2">{{ $escala->classe->nome }}</td>
                        <td class="px-4 py-2">{{ $escala->professor->nome }}</td>
                        <td class="px-4 py-2 font-bold text-center text-blue-800">
                            {{ $escala->status_label }}
                        </td>
                        <td class="px-4 py-2">
                            <form action="{{ route('perfil.coordenador.igreja.escala.evento.lancar.presenca', ['escala' => $escala ,'coordenador' => $coordenador, 'igreja' => $igreja, 'professor' => $escala->professor]) }}" method="post" class="flex items-center">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="text-blue-600 hover:font-semibold">
                                    Professor Presente
                                </button>
                            </form>
                            <form action="{{ route('perfil.coordenador.igreja.escala.evento.lancar.falta', ['escala' => $escala ,'coordenador' => $coordenador, 'igreja' => $igreja, 'professor' => $escala->professor]) }}" method="post" class="flex items-center">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="text-red-600 hover:font-semibold">
                                    Professor faltou
                                </button>
                            </form>
                            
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
