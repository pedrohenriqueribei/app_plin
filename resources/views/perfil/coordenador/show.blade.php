<div>
    <!-- An unexamined life is not worth living. - Socrates -->
</div>

@extends('perfil.layouts.base')

@section('titulo', 'Coordenador')

@section('conteudo')

<div class="max-w-3xl mx-auto mt-24 bg-white p-6 rounded shadow ">

    @component('msg_feedback_session')
    @endcomponent
    
    <h2 class="text-3xl font-bold mb-6 text-center text-cyan-700 font-[Poppins]">Perfil de {{ $coordenador->nome }} </h2>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

        <!-- Foto -->
        @if($coordenador->foto)
            <div class="mb-4 md:col-span-2 text-center">
                <img src="{{ asset('storage/' . $coordenador->foto) }}" alt="Foto da Mãe" class="w-40 h-40 object-cover rounded-full mx-auto shadow">
            </div>
        @endif

        <!-- Dados pessoais -->
        <div><strong>Nome:</strong> {{ $coordenador->nome }}</div>
        <div><strong>CPF:</strong> {{ $coordenador->cpf }}</div>
        <div><strong>Telefone:</strong> {{ $coordenador->telefone }}</div>
        <div><strong>Email:</strong> {{ $coordenador->email }}</div>
        <div><strong>Data de Nascimento:</strong> {{ \Carbon\Carbon::parse($coordenador->data_nasc)->format('d/m/Y') }}</div>
        <div><strong>Estado Civil:</strong> {{ $coordenador->estado_civil_enum }}</div>
        <div><strong>Data de Entrada:</strong> {{ $coordenador->dt_entrada ? \Carbon\Carbon::parse($coordenador->dt_entrada)->format('d/m/Y') : 'Não informado' }}</div>
        <div><strong>Data de Saída:</strong> {{ $coordenador->dt_saida ? \Carbon\Carbon::parse($coordenador->dt_saida)->format('d/m/Y') : 'Não informado' }}</div>
    
        <br>

        <!-- Igreja -->
        <fieldset class="w-full col-span-2 md:col-span-3 p-4 border rounded-md">
            <legend class="text-lg font-semibold mb-2">Igreja</legend>
            <div class="mt-2">
                @if($coordenador->igreja)
                    <div class="overflow-x-auto">
                        <table class="min-w-full bg-white border border-gray-300 shadow rounded-md">
                            <thead>
                                <tr class="bg-gray-100 text-left">
                                    <th class="py-2 px-4 border-b"></th>
                                    <th class="py-2 px-4 border-b">Coordenador de Ensino em:</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if($coordenador->igreja)
                                    <tr class="hover:bg-gray-100">
                                        <td class="py-2 px-4 border-b">
                                            @if(isset($igreja->logo))
                                                <div class="w-16 h-16 overflow-hidden rounded-md shadow-sm transition-transform duration-300 ease-in-out hover:scale-105 hover:brightness-110">
                                                    <img src="{{ asset('storage/' . $igreja->logo) }}" alt="Logo da igreja" class="w-full h-full object-cover">
                                                </div>
                                            @endif
                                        </td>
                                        <td class="py-2 px-4 border-b">
                                            <a href="{{ route('perfil.coordenador.igreja.show', ['coordenador' => $coordenador, 'igreja' => $igreja->id]) }}" class="hover:font-bold">
                                                {{ $igreja->nome }}
                                            </a>
                                        </td>
                                    </tr>
                                @else
                                    <tr>
                                        <td colspan="7" class="py-4 text-center text-gray-500">Cadastrado em nenhuma igreja</td>
                                    </tr>
                                @endif
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </fieldset>
        <br>

        <!-- Professores -->
        <fieldset class="w-full col-span-2 md:col-span-3 p-4 border rounded-md">
            <legend class="text-lg font-semibold mb-2">Professores sob supervisão</legend>
            <div class="mt-2">
                <div class="overflow-x-auto">
                    <table class="min-w-full bg-white border border-gray-300 shadow rounded-md">
                        <thead>
                            <tr class="bg-gray-100 text-left">
                                <th class="py-2 px-4 border-b"></th>
                                <th class="py-2 px-4 border-b">Nome do professor</th>
                                <th class="py-2 px-4 border-b">Turmas</th>
                                <th class="py-2 px-4 border-b">Ações</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($igreja->professores as $professor)
                                <tr class="hover:bg-gray-100">
                                    <td class="py-2 px-4 border-b">
                                        @if(isset($professor->foto))
                                            <div class="w-16 h-16 overflow-hidden rounded-md shadow-sm transition-transform duration-300 ease-in-out hover:scale-105 hover:brightness-110">
                                                <img src="{{ asset('storage/' . $professor->foto) }}" alt="foto do professor" class="w-full h-full object-cover">
                                            </div>
                                        @endif
                                    </td>
                                    <td class="py-2 px-4 border-b">
                                        <a href="{{ route('perfil.coordenador.professor.show', ['coordenador' => $coordenador, 'professor' => $professor]) }}" class="text-green-500">
                                            {{ $professor->nome }}
                                        </a>
                                    </td>
                                    <td class="py-2 px-4 border-b">
                                        @forelse($professor->classeAlunos as $classe)
                                            <p>{{ $classe->nome }}</p>
                                            @empty
                                            <small>Este professor não está cadastrado em nenhuma turma para dar aula</small>
                                        @endforelse
                                    </td>
                                    <td class="py-2 px-4 border-b">
                                        <a href="{{ route('perfil.coordenador.professor.edit', ['coordenador' => $coordenador, 'professor' => $professor]) }}" class="text-orange-500">Editar</a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="py-4 text-center text-gray-500">Nenhuma professor cadastrado</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            <br>
            <div class="flex justify-end">
                <a href="{{ route('perfil.coordenador.professor.create', ['coordenador' => $coordenador]) }}" class="p-3 bg-green-400 hover:bg-green-500 duration-200 rounded-md">Cadastrar professor</a>
            </div>
        </fieldset>

    </div>

    <br>
    
    <div class="mt-6 flex justify-center  gap-4">
        
        <a href="{{ route('perfil.coordenador.edit', ['coordenador' => $coordenador]) }}" class="botao_alegre p-3">Editar</a>

        <form action="{{ route('perfil.coordenador.destroy', ['coordenador' => $coordenador->id]) }}" method="POST" class="inline content-center">
            @csrf
            @method('DELETE')
            <button type="submit" class="ml-2 text-red-600 hover:bg-red-600 hover:text-white" onclick="return confirm('Tem certeza que deseja excluir?')">Excluir minha conta</button>
        </form>
    </div>
</div>

@endsection

