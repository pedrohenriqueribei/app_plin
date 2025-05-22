@extends('perfil.layouts.base')

@section('titulo', 'Minhas escalas')

@section('conteudo')

<div class="max-w-3xl mx-auto mt-24 bg-white p-6 rounded shadow ">

    @component('msg_feedback_session')
    @endcomponent
    
    <h2 class="titulo-1">Minhas escalas</h2>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

        <!-- Foto -->
        @if($professor->foto)
            <div class="mb-4 md:col-span-2 text-center">
                <img src="{{ asset('storage/' . $professor->foto) }}" alt="Foto do professor" class="w-20 h-20 object-cover  mx-auto shadow">
            </div>
        @endif
        <div><strong>Nome:</strong> {{ $professor->nome }}</div>
    </div>

    <div class="overflow-x-auto">
        <table class="min-w-full bg-white border border-gray-300 shadow rounded-md">
            <thead>
                <tr class="bg-gray-100 text-left">
                    <th class="py-2 px-4 border-b">Data</th>
                    <th class="py-2 px-4 border-b">Culto</th>
                    <th class="py-2 px-4 border-b">Turma</th>
                    <th class="py-2 px-4 border-b">Presença</th>
                    <th class="py-2 px-4 border-b">Ações</th>
                </tr>
            </thead>
            <tbody>
                @forelse($escalas as $escala)
                    <tr class="hover:bg-gray-100">
                        <td class="py-2 px-4 border-b">
                            {{ $escala->dt_escala_formatado }}
                        </td>
                        <td class="py-2 px-4 border-b">{{ $escala->culto->nome }}</td>
                        <td class="py-2 px-4 border-b">{{ $escala->classe->nome }}</td>
                        <td class="py-2 px-4 border-b">{{ $escala->presenca_formatado }}</td>
                        <td class="py-2 px-4 border-b">Confirmar</td>
                    </tr>
                @empty
                    <tr class="hover-gray-100">
                        <td class="py-2 border-b">Não está escalado.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <br><br>
    <!-- Botão voltar -->
    <div class="flex justify-center">
        
        <a href="{{ route('perfil.professor.show', ['professor' => $professor]) }}" class="botao_verde">Voltar</a>
        
    </div>
</div>


@endsection