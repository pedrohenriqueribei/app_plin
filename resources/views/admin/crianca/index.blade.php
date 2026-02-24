@extends('layouts.simples')

@section('titulo', 'Crianças')

@section('conteudo')

<div class="mx-auto bg-grey-400 mt-24">

    <!--Screen-->
    <div class="min-h-screen flex flex-col">
        
        <div class="flex flex-1">
            
            @component('admin._component._menu.barra_lateral')
            @endcomponent
            
            <!--Main-->
            <main class="bg-white-300 flex-1 p-3 overflow-hidden bg-white m-3 rounded shadow ">
                @component('msg_feedback_session')
                @endcomponent
    
                <h1 class="titulo-1">Crianças Cadastradas ( <span class="text-orange-500 font-bold text-7xl"> {{ $criancas->count() }}</span> ) </h1>

                <div class="mb-4 text-right">
                    <a href="{{ route('admin.crianca.create') }}"
                    class="inline-block px-4 py-2 botao_alegre">
                    <ion-icon name="add-circle-outline"></ion-icon>
                        Nova Criança
                    </a>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full bg-white border border-gray-300 shadow rounded-md">
                        <thead>
                            <tr class="bg-gray-100 text-left">
                                <th class="py-2 px-4 border-b"></th>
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
                                <tr class="hover:bg-gray-100">
                                    <td class="py-2 px-4 border-b">
                                        @if($crianca->foto)
                                            <div class="w-24 h-24 overflow-hidden rounded-md shadow-sm transition-transform duration-300 ease-in-out hover:scale-105 hover:brightness-110">
                                                <img src="{{ asset('storage/' . $crianca->foto) }}" alt="Foto da criança" class="w-full h-full object-cover">
                                            </div>
                                        @endif
                                    </td>
                                    <td class="py-2 px-4 border-b">{{ $crianca->nome }}</td>
                                    <td class="py-2 px-4 border-b">{{ $crianca->dt_nascimento_formatado }}</td>
                                    <td class="py-2 px-4 border-b">{{ $crianca->sexo_enum }}</td>
                                    <td class="py-2 px-4 border-b">{{ $crianca->idade }} anos</td>
                                    <td class="py-2 px-4 border-b">{{ $crianca->membro ? 'Sim' : 'Não' }}</td>
                                    
                                    <td class="py-2 px-4 border-b">{{ $crianca->alergias ?? 'Nenhuma' }}</td>
                                    <td class="py-2 px-4 border-b">{{ $crianca->pne ? 'Sim' : 'Não' }}</td>
                                    <td class="py-2 px-4 border-b">
                                        <a href="{{ route('admin.crianca.show', ['crianca' => $crianca]) }}" class="text-blue-600 hover:underline">Ver</a>
                                        <a href="{{ route('admin.crianca.edit', ['crianca' => $crianca]) }}" class="ml-2 text-yellow-600 hover:underline">Editar</a>
                                        <form action="{{ route('admin.crianca.destroy', ['crianca' => $crianca]) }}" method="POST" class="inline">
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
            </main>
        </div>
    </div>
</div>
@endsection