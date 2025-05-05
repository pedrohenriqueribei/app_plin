@extends('layouts.simples')

@section('titulo', 'Vincular Filhos')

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

                <h1 class="text-2xl font-bold bg-white p-4 rounded-xl border-gray-50 mb-4 text-center">Crianças sem mãe ou pai vinculados</h1>


                <div class="overflow-x-auto">
                    <table class="min-w-full bg-white border border-gray-300 shadow rounded-md">
                        <thead>
                            <tr class="bg-gray-100 text-left">
                                <th class="py-2 px-4 border-b"></th>
                                <th class="py-2 px-4 border-b">Nome</th>
                                <th class="py-2 px-4 border-b">Sexo</th>
                                <th class="py-2 px-4 border-b">Idade</th>
                                <th class="py-2 px-4 border-b">Mãe</th>
                                <th class="py-2 px-4 border-b">Pai</th>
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
                    
                                    <td class="py-2 px-4 border-b">{{ $crianca->sexo_enum }}</td>
                                    <td class="py-2 px-4 border-b">{{ $crianca->getIdade() }} anos</td>
                                    <td class="py-2 px-4 border-b font-bold">{{ $crianca->mae->nome ?? 'Sem mãe cadastrada'}} </td>
                                    <td class="py-2 px-4 border-b">{{ $crianca->pai->nome ?? 'Sem pai cadastrado'}} </td>
                                    <td class="py-2 px-4 border-b">
                                        <a href="{{ route('admin.vincular-filhos.showVincularForm', $crianca->id) }}" class="text-green-600 hover:underline">Vincular</a>
                                        <a href="{{ route('admin.crianca.show', $crianca->id) }}" class="text-blue-600 hover:underline">Ver</a>
                                        <a href="{{ route('admin.crianca.edit', $crianca->id) }}" class="ml-2 text-yellow-600 hover:underline">Editar</a>
                                        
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