@extends('perfil.layouts.base')

@section('titulo', 'Perfil Professor')

@section('conteudo')

<div>
    <!-- Smile, breathe, and go slowly. - Thich Nhat Hanh -->
</div>

<div class="max-w-3xl mx-auto mt-24 bg-white p-6 rounded shadow ">
    @component('msg_feedback_session')
    @endcomponent

    <fieldset class="w-full col-span-2 md:col-span-3 p-4 border rounded-md">
        <legend class="text-lg font-semibold mb-2">Professor</legend>
        <div class="mt-8">
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                <!-- Foto -->
                @if($professor->foto)
                    <div class="mb-4 md:col-span-2 text-center">
                        <img src="{{ asset('storage/' . $professor->foto) }}" alt="Foto do professor" class="w-40 h-40 object-cover  mx-auto shadow">
                    </div>
                @endif

                <h3 class="text-xl font-semibold mb-4 text-center">Dados Pessoais</h3><br>

                <div><strong>Nome:</strong> {{ $professor->nome }}</div>
                <div><strong>CPF:</strong> {{ $professor->cpf }}</div>
                <div><strong>Telefone:</strong> {{ $professor->telefone }}</div>
                <div><strong>Email:</strong> {{ $professor->email }}</div>
                <div><strong>Data de Nascimento:</strong> {{ $professor->dt_nascimento_formatado }}</div>
                <div><strong>Estado Civil:</strong> {{ $professor->estado_civil_enum }}</div>
                <div><strong>Data de entrada:</strong> {{ $professor->dt_entrada ? $professor->dt_entrada_formatado : 'Não informado' }}</div>
                <div><strong>Data de saída:</strong> {{ $professor->dt_saida ? $professor->dt_saida_formatado : 'Não informado' }}</div>
                <div><strong>Escalas: </strong>{{ $professor->total_escalas_positivas }}</div>
                <div><strong>Faltas: </strong>{{ $professor->total_faltas }}</div>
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
        </div>
    </fieldset>

    <br><br>

    <!-- Igreja-->
    <fieldset class="w-full col-span-2 md:col-span-3 p-4 border rounded-md">
        <legend class="text-lg font-semibold mb-2">Igreja</legend>
        <div class="mt-8">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @if(isset($professor->igreja->logo))
                    <div class="w-16 h-16 overflow-hidden rounded-md shadow-sm transition-transform duration-300 ease-in-out hover:scale-105 hover:brightness-110">
                        <img src="{{ asset('storage/' . $professor->igreja->logo) }}" alt="logo da igreja" class="w-full h-full object-cover">
                    </div>
                @endif
                <div class="flex justify-start"> 
                    <a href="{{ route('perfil.coordenador.igreja.show', [ 'coordenador' => $coordenador, 'igreja' => $professor->igreja]) }}" class="hover:font-bold">
                        {{ $professor->igreja->nome }}
                    </a>
                </div>
            </div>
        </div>
    </fieldset>
    <br><br>

    <!-- Turmas que o professor está vinculado -->
    <fieldset class="w-full col-span-2 md:col-span-3 p-4 border rounded-md">
        <legend class="text-lg font-semibold mb-2">Turmas</legend>
        <div class="overflow-x-auto">
            <table class="min-w-full text-gray-800">
                <thead class="bg-gray-200">
                    <tr>
                        <th></th>
                        <th>Turma</th>
                        <th>Incluído em</th>
                        <th>Atualizado em</th>
                    </tr>
                </thead>
                <tbody>
                    @if($professor->classeAlunos->isNotEmpty())
                        @foreach ($professor->classeAlunos as $classe)
                            <tr class="hover:bg-gray-100">
                                <td class="py-2 px-4 border-b">
                                    @if($classe->foto)
                                        <div class="w-16 h-16 overflow-hidden rounded-md shadow-sm transition-transform duration-300 ease-in-out hover:scale-105 hover:brightness-110">
                                            <img src="{{ asset('storage/' . $classe->foto) }}" alt="logo da classe" class="w-full h-full object-cover">
                                        </div>
                                    @endif
                                </td>
                                <td class="py-2 px-4 border-b">{{ $classe->nome }}</td>
                                <td class="py-2 px-4 border-b">{{ $classe->pivot->created_at->format('d/m/Y') ?? '' }}</td>
                                <td class="py-2 px-4 border-b">{{ $classe->pivot->updated_at->format('d/m/Y') ?? '' }}</td>
                            </tr>
                        @endforeach
                    @else
                        <tr>
                            <td colspan="4" class="py-2 px-4 border-b text-center text-gray-500">
                                Este professor ainda não está vinculado a nenhuma classe.
                            </td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>
    </fieldset>


    <br>
    <br>
    <!-- Botão voltar -->
    <div class="flex justify-center">
        
        <a href="{{ route('perfil.coordenador.show', ['coordenador' => $coordenador]) }}" class="botao_verde">Voltar</a>
    
        <a href="{{ route('perfil.coordenador.professor.edit', ['coordenador' => $coordenador, 'professor' => $professor]) }}" class="botao_amarelo">Editar</a>
        
    </div>
</div>
