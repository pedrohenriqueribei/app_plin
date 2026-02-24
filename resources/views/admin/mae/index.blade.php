@extends('layouts.simples')

@section('titulo', 'Mães')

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

                <h1 class="text-3xl font-bold mb-4 text-center text-cyan-700 font-[Poppins]">
                    Mães Cadastradas
                    ( <span class="text-orange-500 font-bold text-7xl"> {{ $maes->count() }}</span> )
                </h1>

                <div class="mb-4 text-right">
                    <a href="{{ route('admin.mae.create') }}"
                    class="inline-block px-4 py-2 bg-yellow-300 text-white text-sm font-medium rounded-md hover:bg-red-500 duration-200">
                    <ion-icon name="add-circle-outline"></ion-icon>
                        Cadastrar Mãe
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
                                <th class="py-2 px-4 border-b">Obreira</th>
                                <th class="py-2 px-4 border-b">Ações</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($maes as $mae)
                                <tr class="hover:bg-gray-100">
                                    <td class="py-2 px-4 border-b">
                                        @if($mae->foto)
                                            <div class="w-16 h-16 overflow-hidden rounded-md shadow-sm transition-transform duration-300 ease-in-out hover:scale-105 hover:brightness-110">
                                                <img src="{{ asset('storage/' . $mae->foto) }}" alt="Foto da Mãe" class="w-full h-full object-cover">
                                            </div>
                                        @endif
                                    </td>
                                    <td class="py-2 px-4 border-b">{{ $mae->nome }}</td>
                                    <td class="py-2 px-4 border-b">{{ $mae->dt_nascimento_formatado }}</td>
                                    <td class="py-2 px-4 border-b">{{ $mae->telefone }}</td>
                                    <td class="py-2 px-4 border-b">{{ $mae->estado_civil_enum
                                        }}</td>
                                    <td class="py-2 px-4 border-b">{{ $mae->membro ? 'Sim' : 'Não' }}</td>
                                    <td class="py-2 px-4 border-b">{{ $mae->lider ? 'Sim' : 'Não' }}</td>
                                    <td class="py-2 px-4 border-b">{{ $mae->obreira ? 'Sim' : 'Não' }} </td>
                                    
                                    <td class="py-2 px-4 border-b">
                                        <a href="{{ route('admin.mae.show', ['mae' => $mae]) }}" class="text-blue-600 hover:underline">Ver</a>
                                        <a href="{{ route('admin.mae.edit', ['mae' => $mae]) }}" class="ml-2 text-yellow-600 hover:underline">Editar</a>
                                        <form action="{{ route('admin.mae.destroy', ['mae' => $mae]) }}" method="POST" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="ml-2 text-red-600 hover:underline" onclick="return confirm('Tem certeza que deseja excluir?')">Excluir</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="py-4 text-center text-gray-500">Nenhuma mãe cadastrada.</td>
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