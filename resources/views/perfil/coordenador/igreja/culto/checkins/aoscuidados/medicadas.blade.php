<div>
    <!-- Knowing is not enough; we must apply. Being willing is not enough; we must do. - Leonardo da Vinci -->
</div>


@extends('perfil.layouts.base')

@section('titulo', 'Medicadas - Crianças aos cuidados')

@section('conteudo')


<!--Main-->
<main class="max-w-3xl mx-auto mt-24 bg-white p-6 rounded shadow ">

    @component('msg_feedback_session')
    @endcomponent

    <h2 class="text-3xl font-bold mb-4 text-center text-cyan-700 font-[Poppins]">Crianças sob atenção especial </h2>

    <fieldset class="w-full col-span-2 md:col-span-3 p-4 border rounded-md">
        <legend class="text-lg font-semibold mb-2">Crianças medicadas</legend>

        <h3 class="titulo-3 text-end">{{ $culto->checkins->count() }} Check-ins de crianças no total</h3>

        <table class="min-w-full bg-white border border-gray-300 shadow rounded-md">
            <thead>
                <tr class="bg-gray-100 text-left">
                    <th class="py-2 px-4 border-b"></th>
                    <th class="py-2 px-4 border-b">Criança</th>
                    <th class="py-2 px-4 border-b">Idade</th>
                    <th class="py-2 px-4 border-b">Sexo</th>
                    <th class="py-2 px-4 border-b">Responsável</th>
                    <th class="py-2 px-4 border-b">Culto</th>
                </tr>
            </thead>
            <tbody>
            </tbody>
        </table>
    </fieldset>

    <br>

    @forelse ($classes as $classe)
        <h4 class="text-2xl font-medium text-red-700 mt-6 mb-2">{{ $classe->nome }} - Crianças sob Medicamentos</h4>

        @php
            $checkinsClasse = $criancas_medicadas->filter(function ($checkin) use ($classe) {
                $idade = $checkin->crianca->idade;
                return $idade >= $classe->idade_min && $idade <= $classe->idade_max;
            });
        @endphp

        @if ($checkinsClasse->isNotEmpty())
            <table class="w-full border mb-4">
                <thead class="bg-red-100 text-left">
                    <tr>
                        <th class="py-2 px-4"></th>
                        <th class="py-2 px-4">Nome</th>
                        <th class="py-2 px-4">Idade</th>
                        <th class="py-2 px-4">Sexo</th>
                        <th class="py-2 px-4">Medicamento</th>
                        <th class="py-2 px-4">Responsável</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($checkinsClasse as $checkin)
                        <tr class="hover:bg-red-50">
                            <td class="py-2 px-4 border-b">
                                @if($checkin->crianca->foto)
                                    <div class="w-24 h-24 overflow-hidden rounded-md shadow-sm transition-transform duration-300 ease-in-out hover:scale-105 hover:brightness-110">
                                        <img src="{{ asset('storage/' . $checkin->crianca->foto) }}" alt="Foto da criança" class="w-full h-full object-cover">
                                    </div>
                                @endif
                            </td>
                            <td class="py-2 px-4 border-b">{{ $checkin->crianca->nome }}</td>
                            <td class="py-2 px-4 border-b">{{ $checkin->crianca->idade }}</td>
                            <td class="py-2 px-4 border-b">{{ $checkin->crianca->sexo_enum }}</td>
                            <td class="py-2 px-4 border-b text-red-600 font-semibold">{{ $checkin->crianca->medicamentos }}</td>
                            <td class="py-2 px-4 border-b">{{ $checkin->mae->nome ?? $checkin->pai->nome }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <p class="text-gray-500 italic">Nenhuma criança com alergia nesta classe.</p>
        @endif
    @empty
        <p class="text-gray-600">Não há classes cadastradas nesta igreja.</p>
    @endforelse


    <br>
    <!-- Botão voltar -->
    <div class="flex justify-center">
        <a href="{{ route('perfil.coordenador.igreja.culto.checkins.index', ['coordenador' => $coordenador, 'igreja' => $igreja, 'culto' => $culto]) }}" class="botao_verde">Voltar</a>
    </div>
</main>

@endsection