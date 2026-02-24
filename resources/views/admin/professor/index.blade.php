@extends('layouts.simples')

@section('titulo', 'Profesores')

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

                <h1 class="text-3xl font-bold mb-4 text-center text-cyan-700 font-[Poppins]">Professores
                    ( <span class="text-orange-500 font-bold text-7xl"> {{ $professores->count() }}</span> )
                </h1>

                <div class="mb-4 text-right">
                    <a href="{{ route('admin.professor.create') }}"
                    class="inline-block px-4 py-2 bg-yellow-300 text-white text-sm font-medium rounded-md hover:bg-red-500 duration-200">
                    <ion-icon name="add-circle-outline"></ion-icon>
                        Cadastrar professor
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
                                <th class="py-2 px-4 border-b">Ações</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($professores as $professor)
                                <tr class="hover:bg-gray-100">
                                    <td class="py-2 px-4 border-b">
                                        @if($professor->foto)
                                            <div class="w-16 h-16 overflow-hidden rounded-md shadow-sm transition-transform duration-300 ease-in-out hover:scale-105 hover:brightness-110">
                                                <img src="{{ asset('storage/' . $professor->foto) }}" alt="Foto do Professor" class="w-full h-full object-cover">
                                            </div>
                                        @endif
                                    </td>
                                    <td class="py-2 px-4 border-b">{{ $professor->nome }}</td>
                                    <td class="py-2 px-4 border-b">{{ $professor->dt_nascimento_formatado }}</td>
                                    <td class="py-2 px-4 border-b">{{ $professor->telefone }}</td>
                                    <td class="py-2 px-4 border-b">{{ $professor->estado_civil_enum }}</td>
                                    
                                    
                                    <td class="py-2 px-4 border-b">
                                        <a href="{{ route('admin.professor.show', ['professor' => $professor]) }}" class="text-blue-600 hover:underline">Ver</a>
                                        <a href="{{ route('admin.professor.edit', ['professor' => $professor]) }}" class="ml-2 text-yellow-600 hover:underline">Editar</a>
                                        <form action="{{ route('admin.professor.destroy', ['professor' => $professor]) }}" method="POST" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="ml-2 text-red-600 hover:underline" onclick="return confirm('Tem certeza que deseja excluir?')">Excluir</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="py-4 text-center text-gray-500">Nenhum professor cadastrado.</td>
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