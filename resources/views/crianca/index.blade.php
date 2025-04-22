@extends('layouts.simples')

@section('titulo', 'Crianças Cadastradas')

@section('conteudo')
<div class="max-w-4xl mx-auto p-6 bg-white rounded-xl shadow-md">

    <h1 class="text-2xl font-bold mb-4 text-center">Crianças Cadastradas</h1>

    <div class="mb-4 text-right">
        <a href="{{ route('crianca.create') }}"
        class="inline-block px-4 py-2 bg-yellow-300 text-white text-sm font-medium rounded-md hover:bg-red-500 duration-200">
        <ion-icon name="add-circle-outline"></ion-icon>
            Nova Criança
        </a>
    </div>

    <div class="overflow-x-auto">
    <table class="min-w-full bg-white border border-gray-300 shadow rounded-md">
        <thead>
            <tr class="bg-gray-100 text-left">
                <th class="py-2 px-4 border-b">Nome</th>
                <th class="py-2 px-4 border-b">Data de Nascimento</th>
                <th class="py-2 px-4 border-b">Sexo</th>
                <th class="py-2 px-4 border-b">Idade</th>
                <th class="py-2 px-4 border-b">Membro</th>
                <th class="py-2 px-4 border-b">Alergias</th>
                <th class="py-2 px-4 border-b">PNE</th>
                <th class="py-2 px-4 border-b">Ações</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($criancas as $crianca)
                <tr>
                    <td class="py-2 px-4 border-b">{{ $crianca->nome }}</td>
                    <td class="py-2 px-4 border-b">{{ \Carbon\Carbon::parse($crianca->data_nasc)->format('d/m/Y') }}</td>
                    <td class="py-2 px-4 border-b">{{ ucfirst($crianca->sexo) }}</td>
                    <td class="py-2 px-4 border-b">{{ $crianca->getIdade() }} anos</td>
                    <td class="py-2 px-4 border-b">{{ $crianca->membro ? 'Sim' : 'Não' }}</td>
                    
                    <td class="py-2 px-4 border-b">{{ $crianca->alergias ?? 'Nenhuma' }}</td>
                    <td class="py-2 px-4 border-b">{{ $crianca->pne ? 'Sim' : 'Não' }}</td>
                    <td class="py-2 px-4 border-b">
                        <a href="{{ route('crianca.show', $crianca->id) }}" class="text-blue-600 hover:underline">Ver</a>
                        <a href="{{ route('crianca.edit', $crianca->id) }}" class="ml-2 text-yellow-600 hover:underline">Editar</a>
                        <form action="{{ route('crianca.destroy', $crianca->id) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="ml-2 text-red-600 hover:underline" onclick="return confirm('Tem certeza que deseja excluir?')">Excluir</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="py-4 text-center text-gray-500">Nenhuma criança cadastrada.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
    </div>
</div>
@endsection