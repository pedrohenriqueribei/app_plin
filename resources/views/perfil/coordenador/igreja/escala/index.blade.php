@extends('perfil.layouts.base')

@section('titulo', 'Escala de professores')

@section('conteudo')

<main class="max-w-3xl mx-auto mt-24 bg-white p-6 rounded shadow">

    @component('msg_feedback_session')
    @endcomponent

    <h1 class="titulo-1">Escala de professores</h1>

    <div class="flex justify-end">
        <a href="{{ route('perfil.coordenador.igreja.escala.create', ['coordenador' => $coordenador, 'igreja' => $igreja]) }}" class="botao_verde">Novo registro</a>
    </div>

    <div class="overflow-x-auto mt-5">
        <table class="min-w-full bg-white border border-gray-300 shadow rounded-md">
            <thead>
                <tr>
                    <th class="py-2 px-4 border-b">Data</th>
                    <th class="py-2 px-4 border-b">Culto</th>
                    <th class="py-2 px-4 border-b">Classe</th>
                    <th class="py-2 px-4 border-b">Professor</th>
                    <th class="py-2 px-4 border-b">Ações</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($escalas as $escala)
                    <tr class="hover:bg-gray-100">
                        <td class="py-2 px-4 border-b">
                            {{ $escala->dt_escala->format('d/m/Y') }}
                        </td>

                        <td class="py-2 px-4 border-b">{{ $escala->culto->nome }}</td>
                        <td class="py-2 px-4 border-b">{{ $escala->classe->nome }}</td>
                        <td class="py-2 px-4 border-b">{{ $escala->professor->nome }}</td>
                        <td class="py-2 px-4 border-b"></td>
                    </tr>
                @empty
                    <tr class="hover:bg-gray-100">
                        <td colspan="7" class="py-4 text-center text-gray-500">Não há escalas cadastradas para esta igreja.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <br>
    <br>
    <!-- Botão voltar -->
    <div class="flex justify-center">
        
        <a href="{{ route('perfil.coordenador.igreja.show', ['coordenador' => $coordenador, 'igreja' => $igreja]) }}" class="botao_verde">Voltar</a>
        
    </div>
</main>


@endsection