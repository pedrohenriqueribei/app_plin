@extends('perfil.layouts.base')

@section('titulo', 'Perfil Professor')

@section('conteudo')

<div class="max-w-3xl mx-auto mt-24 bg-white p-6 rounded shadow ">

    @component('msg_feedback_session')
    @endcomponent
    
    <h2 class="titulo-1 font-[Poppins]">Perfil de {{ $professor->nome }} </h2>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

        <!-- Foto -->
        @if($professor->foto)
            <div class="mb-4 md:col-span-2 text-center">
                <img src="{{ asset('storage/' . $professor->foto) }}" alt="Foto do professor" class="w-40 h-40 object-cover  mx-auto shadow">
            </div>
        @endif

        <div><strong>Nome:</strong> {{ $professor->nome }}</div>
        <div><strong>CPF:</strong> {{ $professor->cpf }}</div>
        <div><strong>Telefone:</strong> {{ $professor->telefone }}</div>
        <div><strong>Email:</strong> {{ $professor->email }}</div>
        <div><strong>Data de Nascimento:</strong> {{ $professor->dt_nascimento_formatado }}</div>
        <div><strong>Estado Civil:</strong> {{ $professor->estado_civil_enum }}</div>
        <div><strong>Data de entrada:</strong> {{ $professor->dt_entrada ? $professor->dt_entrada_formatado : 'Não informado' }}</div>
        @if($professor->dt_saida)
        <div><strong>Data da saída:</strong> {{ $professor->dt_saida ? $professor->dt_saida_formatado : 'Não informado' }}</div>
        @endif
        <div><strong>Vinculado a: </strong>{{ $professor->igreja->nome }}</div>
        <div class="titulo-3"><strong>Percentual de presença: </strong> <span class="text-4xl text-gray-800">{{ $professor->percentual_presenca }}%</span></div>
    </div>
    <br>

    <a href="{{ route('perfil.professor.escala.index', ['professor' => $professor]) }}" class="botao_alegre p-2 m-5">Minhas escalas</a>
    <br>
    <br>
    <fieldset class="w-full col-span-2 md:col-span-3 p-4 border rounded-md">
        <legend class="text-lg font-semibold mb-2">Minhas Classes</legend>

        <div class="overflow-x-auto">
            <table class="min-w-full bg-white border border-gray-300 shadow rounded-md">
                <thead>
                    <tr class="bg-gray-100 text-left">
                        <th class="py-2 px-4 border-b"></th>
                        <th class="py-2 px-4 border-b">Turma</th>
                        <th class="py-2 px-4 border-b">Faixa etária</th>
                        
                        <th class="py-2 px-4 border-b">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($professor->classeAlunos as $classe)
                        <tr class="hover:bg-gray-100">
                            <td class="py-2 px-4 border-b">
                                @if($classe->foto)
                                    <div class="w-24 h-24 overflow-hidden rounded-md shadow-sm transition-transform duration-300 ease-in-out hover:scale-105 hover:brightness-110">
                                        <img src="{{ asset('storage/' . $classe->foto) }}" alt="Foto da criança" class="w-full h-full object-cover">
                                    </div>
                                @endif
                            </td>
                            <td class="py-2 px-4 border-b">{{ $classe->nome }}</td>
                            <td class="py-2 px-4 border-b">{{ $classe->idade_min }} a {{ $classe->idade_max }} anos</td>
                            <td class="py-2 px-4 border-b"></td>
                        </tr>
                        @empty
                        <tr class="hover-gray-100">
                            <td class="py-2 border-b">Não está cadastrado em nenhuma classe.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </fieldset>
    <br>

    <div class="mt-6 flex justify-center  gap-4">
        <a href="{{ route('perfil.professor.edit', ['professor' => $professor]) }}" class="px-4 py-2 bg-red-600 text-white rounded hover:bg-yellow-400">Editar</a>

        <form action="{{ route('perfil.professor.destroy', ['professor' => $professor]) }}" method="POST" class="inline content-center">
            @csrf
            @method('DELETE')
            <button type="submit" class="ml-2 text-red-600 hover:bg-red-600 hover:text-white" onclick="return confirm('Tem certeza que deseja excluir?')">Excluir minha conta</button>
        </form>
    </div>
</div>


@endsection