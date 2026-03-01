@extends('perfil.layouts.base')

@section('titulo', 'Perfil Professor')

@section('conteudo')

<div class="max-w-3xl mx-auto bg-white p-6 rounded shadow ">

    @component('msg_feedback_session')
    @endcomponent
    
    <h2 class="titulo-1 font-[Poppins]">{{ $professor->nome }} </h2>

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
        <br>
        @php
            $percentual = $professor->percentual_presenca;

            [$corTexto, $corFundo] = match (true) {
                $percentual >= 70 => ['text-green-700', 'bg-green-100'],
                $percentual >= 50 => ['text-yellow-700', 'bg-yellow-100'],
                $percentual >= 25 => ['text-orange-700', 'bg-orange-100'],
                default => ['text-red-700', 'bg-red-100'],
            };
        @endphp

        <div class="titulo-3 flex flex-col gap-2">
            <strong class="text-gray-500">Percentual de presença:</strong>
            <span class="inline-block text-4xl font-bold px-6 py-3 rounded-md {{ $corTexto }} {{ $corFundo }} text-center">
                {{ $percentual }}%
            </span>
        </div>

    </div>
    <br>

    <a href="{{ route('perfil.professor.escala.index', ['professor' => $professor]) }}" class="botao_alegre p-2 m-5">Minhas escalas</a>
    <br>
    <br>
    <fieldset class="w-full col-span-2 md:col-span-3 p-4 border rounded-md">
        <legend class="text-lg font-semibold mb-2">Minhas Classes</legend>

        <div class="bg-white shadow-md rounded-xl overflow-hidden border border-gray-200">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">
                                Foto
                            </th>
                            <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">
                                Turma
                            </th>
                            <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">
                                Faixa Etária
                            </th>
                            <th scope="col" class="px-6 py-4 text-right text-xs font-semibold text-gray-500 uppercase tracking-wider">
                                Ações
                            </th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($professor->classeAlunos as $classe)
                            <tr class="hover:bg-blue-50/50 transition-colors duration-200">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if($classe->foto)
                                        <div class="relative w-16 h-16 sm:w-20 sm:h-20 group">
                                            <img src="{{ asset('storage/' . $classe->foto) }}" 
                                                alt="Foto da classe" 
                                                class="w-full h-full object-cover rounded-lg shadow-sm ring-1 ring-gray-200 group-hover:ring-blue-400 transition-all">
                                        </div>
                                    @else
                                        <div class="w-16 h-16 sm:w-20 sm:h-20 bg-gray-100 rounded-lg flex items-center justify-center text-gray-400">
                                            <ion-icon name="images-outline" class="text-2xl"></ion-icon>
                                        </div>
                                    @endif
                                </td>

                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm font-bold text-gray-900">{{ $classe->nome }}</div>
                                    <div class="text-xs text-gray-500 md:hidden">Faixa: {{ $classe->idade_min }} a {{ $classe->idade_max }} anos</div>
                                </td>

                                <td class="px-6 py-4 whitespace-nowrap hidden md:table-cell">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                        {{ $classe->idade_min }} a {{ $classe->idade_max }} anos
                                    </span>
                                </td>

                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                    <div class="flex justify-end gap-2">
                                        <a href="#" class="p-2 text-blue-600 hover:bg-blue-100 rounded-full transition-colors" title="Ver Turma">
                                            <ion-icon name="eye" class="text-xl"></ion-icon>
                                        </a>
                                        <a href="#" class="p-2 text-gray-600 hover:bg-gray-100 rounded-full transition-colors" title="Editar">
                                            <ion-icon name="create" class="text-xl"></ion-icon>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-6 py-10 text-center text-gray-500 italic">
                                    <div class="flex flex-col items-center gap-2">
                                        <ion-icon name="search-outline" class="text-4xl text-gray-300"></ion-icon>
                                        <span>Não está cadastrado em nenhuma classe no momento.</span>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </fieldset>
    <br>

    <div class="mt-6 flex justify-center  gap-4">
        <a href="{{ route('perfil.professor.form.password', ['professor' => $professor]) }}" class="link-orange">Alterar senha</a>

        <a href="{{ route('perfil.professor.edit', ['professor' => $professor]) }}" class="px-4 py-2 bg-red-600 text-white rounded hover:bg-yellow-400">Editar</a>

        <form action="{{ route('perfil.professor.destroy', ['professor' => $professor]) }}" method="POST" class="inline content-center">
            @csrf
            @method('DELETE')
            <button type="submit" class="ml-2 text-red-600 hover:bg-red-600 hover:text-white" onclick="return confirm('Tem certeza que deseja excluir?')">Desativar minha conta</button>
        </form>
    </div>
</div>


@endsection