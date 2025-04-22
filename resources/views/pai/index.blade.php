@extends('layouts.simples')

@section('titulo', 'Pais Cadastradas')

@section('conteudo')
<div class="max-w-4xl mx-auto p-6 bg-white rounded-xl shadow-md">

    <h1 class="text-2xl font-bold mb-4 text-center">Pais Cadastradas</h1>

    <div class="mb-4 text-right">
        <a href="{{ route('mae.create') }}"
        class="inline-block px-4 py-2 bg-yellow-300 text-white text-sm font-medium rounded-md hover:bg-red-500 duration-200">
        <ion-icon name="add-circle-outline"></ion-icon>
            Cadastrar Pai
        </a>
    </div>

    <div class="overflow-x-auto">
    <table class="min-w-full bg-white border border-gray-300 shadow rounded-md">
        <thead>
            <tr class="bg-gray-100 text-left">
                <th class="py-2 px-4 border-b">Nome</th>
                <th class="py-2 px-4 border-b">Data de Nascimento</th>
                <th class="py-2 px-4 border-b">Telefone</th>
                <th class="py-2 px-4 border-b">Estado Civil</th>
                <th class="py-2 px-4 border-b">Membro</th>
                <th class="py-2 px-4 border-b">Líder</th>
                <th class="py-2 px-4 border-b">Obreiro</th>
                <th class="py-2 px-4 border-b">Ações</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($pais as $pai)
                <tr>
                    <td class="py-2 px-4 border-b">{{ $pai->nome }}</td>
                    <td class="py-2 px-4 border-b">{{ \Carbon\Carbon::parse($pai->data_nasc)->format('d/m/Y') }}</td>
                    <td class="py-2 px-4 border-b">{{ $pai->telefone }}</td>
                    <td class="py-2 px-4 border-b">{{ $pai->estado_civil }}</td>
                    <td class="py-2 px-4 border-b">{{ $pai->membro ? 'Sim' : 'Não' }}</td>
                    <td class="py-2 px-4 border-b">{{ $pai->lider }}</td>
                    <td class="py-2 px-4 border-b">{{ $pai->obreiro }} </td>
                    
                    <td class="py-2 px-4 border-b">
                        <a href="{{ route('pai.show', $pai->id) }}" class="text-blue-600 hover:underline">Ver</a>
                        <a href="{{ route('pai.edit', $pai->id) }}" class="ml-2 text-yellow-600 hover:underline">Editar</a>
                        <form action="{{ route('pai.destroy', $pai->id) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="ml-2 text-red-600 hover:underline" onclick="return confirm('Tem certeza que deseja excluir?')">Excluir</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="py-4 text-center text-gray-500">Nenhum pai cadastrado.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
    </div>
</div>
@endsection