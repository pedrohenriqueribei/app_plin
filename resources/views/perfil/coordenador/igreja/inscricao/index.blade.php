@extends('perfil.layouts.base')

@section('titulo', 'Inscrições')

@section('conteudo')

<main class="max-w-6xl mx-auto px-4 pb-16 mt-2">
    <div class="bg-white rounded-3xl shadow-sm border border-slate-200 overflow-hidden mb-8">
        <h2 class="text-xl font-semibold leading-tight text-gray-800">
            Lista de Inscrições
        </h2>
    </div>

    <div class="py-6">
        

            <div class="bg-white shadow-md rounded p-4">
                <table class="w-full table-auto">
                    <thead>
                        <tr class="bg-gray-100 text-left">
                            <th class="px-4 py-2">#</th>
                            <th class="px-4 py-2">Criança</th>
                            <th class="px-4 py-2">Evento</th>
                            <th class="px-4 py-2">Status</th>
                            <th class="px-4 py-2">Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($inscricoes as $inscricao)
                            <tr class="border-t">
                                <td class="px-4 py-2">{{ $inscricao->id }}</td>
                                <td class="px-4 py-2">
                                    <a href="{{ route('perfil.coordenador.igreja.inscricao.show', ['coordenador' => $coordenador, 'igreja' => $coordenador->igreja, 'inscricao' => $inscricao ]) }}">
                                        {{ $inscricao->crianca->nome ?? '-' }}
                                    </a>
                                </td>
                                <td class="px-4 py-2">{{ $inscricao->evento->nome ?? '-' }}</td>
                                <td class="px-4 py-2">
                                    <span class="inline-flex items-center px-2 py-1 text-sm font-medium rounded {{ match($inscricao->status_pagamento) {
                                        \App\Enums\StatusPagamento::CONCLUIDO => 'bg-green-100 text-green-800',
                                        \App\Enums\StatusPagamento::PENDENTE => 'bg-yellow-100 text-yellow-800',
                                        \App\Enums\StatusPagamento::CANCELADO => 'bg-red-100 text-red-800',
                                        \App\Enums\StatusPagamento::ISENTO => 'bg-blue-100 text-blue-800',
                                        \App\Enums\StatusPagamento::GRATUITO => 'bg-purple-100 text-purple-800',
                                    } }}">
                                        {{ $inscricao->status_pagamento->label() }}
                                    </span>
                                </td>
                                <td class="px-4 py-2 space-x-2">
                                    <a href="{{ route('perfil.coordenador.igreja.inscricao.edit', ['coordenador' => $coordenador, 'igreja' => $inscricao->igreja, 'inscricao' => $inscricao]) }}" class="text-blue-600 hover:underline">Editar</a>
                                    <form action="{{ route('perfil.coordenador.igreja.inscricao.destroy', ['coordenador' => $coordenador, 'igreja' => $inscricao->igreja, 'inscricao' => $inscricao]) }}" method="POST" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:underline" onclick="return confirm('Tem certeza?')">Excluir</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-4 py-4 text-center text-gray-500">Nenhuma inscrição encontrada.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</main>

@endsection