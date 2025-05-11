@extends('perfil.layouts.base')

@section('titulo', 'Perfil Professor')

@section('conteudo')

<div>
    <!-- Smile, breathe, and go slowly. - Thich Nhat Hanh -->
</div>

<div class="max-w-3xl mx-auto mt-24 bg-white p-6 rounded shadow ">
    @component('msg_feedback_session')
    @endcomponent

    <h2 class="text-3xl font-bold mb-6 text-center text-cyan-700 font-[Poppins]">Detalhes do professor</h2>

    <fieldset class="w-full col-span-2 md:col-span-3 p-4 border rounded-md">
        <div class="mt-8">
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                <!-- Foto -->
                @if($professor->foto)
                    <div class="mb-4 md:col-span-2 text-center">
                        <img src="{{ asset('storage/' . $professor->foto) }}" alt="Foto do professor" class="w-40 h-40 object-cover rounded-full mx-auto shadow">
                    </div>
                @endif

                <h3 class="text-xl font-semibold mb-4 text-center">Dados Pessoais</h3><br>

                <div><strong>Nome:</strong> {{ $professor->nome }}</div>
                <div><strong>CPF:</strong> {{ $professor->cpf }}</div>
                <div><strong>Telefone:</strong> {{ $professor->telefone }}</div>
                <div><strong>Email:</strong> {{ $professor->email }}</div>
                <div><strong>Data de Nascimento:</strong> {{ \Carbon\Carbon::parse($professor->data_nasc)->format('d/m/Y') }}</div>
                <div><strong>Estado Civil:</strong> {{ $professor->estado_civil_enum }}</div>
                <div><strong>É Membro?</strong> {{ $professor->membro ? 'Sim' : 'Não' }}</div>
                <div><strong>Batizado?</strong> {{ $professor->batizado ? 'Sim' : 'Não' }}</div>
                <div><strong>Obreiro?</strong> {{ $professor->obreira ? 'Sim' : 'Não' }}</div>
                <div><strong>Líder?</strong> {{ $professor->lider ? 'Sim' : 'Não' }}</div>
                <div><strong>Data de entrada:</strong> {{ $professor->dt_entrada ? \Carbon\Carbon::parse($professor->dt_entrada)->format('d/m/Y') : 'Não informado' }}</div>
                <div><strong>Data de saída:</strong> {{ $professor->dt_saida ? \Carbon\Carbon::parse($professor->dt_saida)->format('d/m/Y') : 'Não informado' }}</div>
            </div>
        </div>
    </fieldset>

    <br><br>

    <!-- Igreja-->
    <fieldset class="w-full col-span-2 md:col-span-3 p-4 border rounded-md">
        <div class="mt-8">
            <h3 class="text-xl font-semibold mb-4">Igreja</h3>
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
        <h3 class="text-xl font-semibold mb-4">Turmas</h3>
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
    
        <a href="{{ route('perfil.coordenador.professor.edit', ['coordenador' => $coordenador->id, 'professor' => $professor->id]) }}" class="botao_amarelo">Editar</a>
        
    </div>
</div>
