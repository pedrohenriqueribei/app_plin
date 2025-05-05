@extends('layouts.simples')

@section('titulo', 'Classe de Alunos')

@section('conteudo')

<div class="mx-auto bg-grey-400 mt-28">

    <!--Screen-->
    <div class="min-h-screen flex flex-col">
        
        <div class="flex flex-1">
            
            @component('admin._component._menu.barra_lateral')
            @endcomponent
            
            <!--Main-->
            <main class="bg-white-300 flex-1 p-3 overflow-hidden bg-white m-3 rounded shadow ">
                @component('msg_feedback_session')
                @endcomponent

                <h1 class="text-3xl font-bold mb-4 text-center text-cyan-700 font-[Poppins]">Classes de Alunos</h1>

                <div class="mb-4 text-right">
                    <a href="{{ route('admin.classe-aluno.create') }}" 
                        class="inline-block px-4 py-2 bg-yellow-300 text-white text-sm font-medium rounded-md hover:bg-red-500 duration-200">
                            Nova Classe
                    </a>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full bg-white border border-gray-300 shadow rounded-md">
                
                        <thead>
                            <tr>
                                <th class="py-2 px-4 border-b"></th>
                                <th class="py-2 px-4 border-b">Nome</th>
                                <th class="py-2 px-4 border-b">Igreja</th>
                                <th class="py-2 px-4 border-b">Idade Mínima</th>
                                <th class="py-2 px-4 border-b">Idade Máxima</th>
                                <th class="py-2 px-4 border-b">Ações</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($classeAlunos as $classe)
                                <tr class="hover:bg-gray-100">
                                    <td class="py-2 px-4 border-b">
                                        @if($classe->foto)
                                            <div class="w-16 h-16 overflow-hidden rounded-md shadow-sm transition-transform duration-300 ease-in-out hover:scale-105 hover:brightness-110">
                                                <img src="{{ asset('storage/' . $classe->foto) }}" alt="logo da classe" class="w-full h-full object-cover">
                                            </div>
                                        @endif
                                    </td>
                                    <td class="py-2 px-4 border-b">{{ $classe->nome }}</td>
                                    <td class="py-2 px-4 border-b">{{ $classe->igreja->nome ?? '' }}</td>
                                    <td class="py-2 px-4 border-b">{{ $classe->idade_min }}</td>
                                    <td class="py-2 px-4 border-b">{{ $classe->idade_max }}</td>
                                    <td class="py-2 px-4 border-b">
                                        <a href="{{ route('admin.classe-aluno.edit', $classe) }}" class="text-yellow-600">Editar</a>
                                        <form action="{{ route('admin.classe-aluno.destroy', $classe) }}" method="POST" class="d-inline" onsubmit="return confirm('Tem certeza?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="text-red-600">Excluir</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </main>
        </div>
    </div>
</div>

@endsection
