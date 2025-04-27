@extends('layouts.simples')

@section('titulo', 'Coordenadores')

@section('conteudo')

@if(session()->has('success'))
    <div class="bg-green-100 text-green-800 border border-green-400 p-4 rounded-md">
        {{ session('success') }}
    </div>
@endif

<div class="max-w-4xl mx-auto p-6 bg-white rounded-xl shadow-md">

    <h1 class="text-3xl font-bold mb-4 text-center text-cyan-700 font-[Poppins]">Coordenadores</h1>

    <div class="mb-4 text-right">
        <a href="{{ route('coordenador.create') }}"
        class="inline-block px-4 py-2 bg-yellow-300 text-white text-sm font-medium rounded-md hover:bg-red-500 duration-200">
        <ion-icon name="add-circle-outline"></ion-icon>
            Cadastrar coordenador
        </a>
    </div>

    <div class="overflow-x-auto">
    <table class="min-w-full bg-white border border-gray-300 shadow rounded-md">
        <thead>
            <tr class="bg-gray-100 text-left">
                <th class="py-2 px-4 border-b"></th>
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
            @forelse ($coordenadores as $coordenador)
                <tr>
                    <td class="py-2 px-4 border-b">
                        @if($coordenador->foto)
                            <div class="w-16 h-16 overflow-hidden rounded-md shadow-sm transition-transform duration-300 ease-in-out hover:scale-105 hover:brightness-110">
                                <img src="{{ asset('storage/' . $coordenador->foto) }}" alt="Foto da Mãe" class="w-full h-full object-cover">
                            </div>
                        @endif
                    </td>
                    <td class="py-2 px-4 border-b">{{ $coordenador->nome }}</td>
                    <td class="py-2 px-4 border-b">{{ \Carbon\Carbon::parse($coordenador->data_nasc)->format('d/m/Y') }}</td>
                    <td class="py-2 px-4 border-b">{{ $coordenador->telefone }}</td>
                    <td class="py-2 px-4 border-b">{{ $coordenador->estado_civil }}</td>
                    
                    
                    <td class="py-2 px-4 border-b">
                        <a href="{{ route('coordenador.show', $coordenador->id) }}" class="text-blue-600 hover:underline">Ver</a>
                        <a href="{{ route('coordenador.edit', $coordenador->id) }}" class="ml-2 text-yellow-600 hover:underline">Editar</a>
                        <form action="{{ route('coordenador.destroy', $coordenador->id) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="ml-2 text-red-600 hover:underline" onclick="return confirm('Tem certeza que deseja excluir?')">Excluir</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="py-4 text-center text-gray-500">Nenhum coordenador cadastrado.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
    </div>
</div>
@endsection