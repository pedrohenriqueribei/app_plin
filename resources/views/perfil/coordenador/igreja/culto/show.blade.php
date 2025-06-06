@extends('perfil.layouts.base')

@section('titulo', 'Culto')

@section('conteudo')

<!--Main-->
<main class="max-w-3xl mx-auto mt-24 bg-white p-6 rounded shadow ">

    @component('msg_feedback_session')
    @endcomponent

    <h1 class="titulo-1">{{ $culto->nome }} </h1>

    <fieldset class="w-full col-span-2 md:col-span-3 p-4 border rounded-md">
        <legend class="text-lg font-semibold mb-2">Informações</legend>
    
        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
            <!-- Banner -->
            @if($culto->banner)
                <div class="mb-4 md:col-span-2 text-center">
                    <img src="{{ asset('storage/' . $culto->banner) }}" alt="Banner" class="w-40 h-40 object-cover mx-auto shadow">
                </div>
            @endif
            <div>
                <strong>Descrição:</strong>
                <p>{{ $culto->descricao }}</p>
            </div>

            <div>
                <strong>Dia da semana:</strong>
                <p>{{ $culto->dia_semana_enum }}</p>
            </div>

            <div>
                <strong>Dia da semana:</strong>
                <p>{{ $culto->dia_semana_enum }}</p>
            </div>

            <div>
                <strong>Hora disponível para check-in</strong>
                <p>{{ $culto->hr_inicio }}</p>
            </div>

            <div>
                <strong>Hora fim para check-in</strong>
                <p>{{ $culto->hr_fim }}</p>
            </div>
        </div>
    </fieldset>

    

    <fieldset class="w-full col-span-2 md:col-span-3 p-4 mt-4 border rounded-md">
        <legend class="text-lg font-semibold mb-2">Check-ins</legend>

        <div class="overflow-x-auto">
            <table class="min-w-full bg-white border border-gray-300 shadow rounded-md">
                <thead>
                    <tr>
                        <th class="py-2 px-4 border-b"></th>
                        <th class="py-2 px-4 border-b">Criança</th>
                        <th class="py-2 px-4 border-b">Idade</th>
                        <th class="py-2 px-4 border-b">Sexo</th>
                        <th class="py-2 px-4 border-b">Responsável</th>
                        <th class="py-2 px-4 border-b">Data do check-in</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($culto->checkins as $checkin)
                        <tr class="hover:bg-gray-100">
                            <td class="py-2 px-4 border-b"></td>
                            <td class="py-2 px-4 border-b">{{ $checkin->crianca->nome }}</td>
                            <td class="py-2 px-4 border-b">{{ $checkin->crianca->idade }}</td>
                            <td class="py-2 px-4 border-b">{{ $checkin->crianca->sexo_enum}}</td>
                            <td class="py-2 px-4 border-b">{{ $checkin->mae_id ? $checkin->mae->nome : $checkin->pai->nome }}</td>
                            <td class="py-2 px-4 border-b">{{ $checkin->created_at->format('d/M/Y H:i') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="py-4 text-center text-gray-500">Não há checki-ins para este culto</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </fieldset>

    <div class="flex justify-center">
        <a href="{{ route('perfil.coordenador.igreja.show', ['coordenador' => $coordenador, 'igreja' => $igreja]) }}" class="botao_verde">Voltar</a>
        <a href="{{ route('perfil.coordenador.igreja.culto.edit', ['coordenador' => $coordenador, 'igreja' => $igreja, 'culto' => $culto]) }}" class="botao_amarelo">Editar</a>

        <form action="{{ route('perfil.coordenador.igreja.culto.destroy', ['coordenador' => $coordenador, 'igreja' => $igreja, 'culto' => $culto ]) }}" method="post">
            @csrf
            @method('DELETE')

            <button type="submit" class="botao_vermelho">Excluir culto</button>
        </form>
    </div>
</main>

@endsection
