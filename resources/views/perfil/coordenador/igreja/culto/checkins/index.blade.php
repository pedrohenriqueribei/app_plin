@extends('perfil.layouts.base')

@section('titulo', 'Check-ins do Culto de Hoje')

@section('conteudo')


<!--Main-->
<main class="max-w-3xl mx-auto mt-24 bg-white p-6 rounded shadow ">

    @component('msg_feedback_session')
    @endcomponent

    <h1 class="titulo-1">Check-ins do Culto de hoje </h1>
    <h2 class="titulo-2 font-[Poppins]">{{ $culto->nome }} </h2>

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

            <div>
                <strong>Data do culto</strong>
                <p class='titulo-3 text-3xl'>{{ $culto->checkins->first()->created_at->format('d/m/Y') }}</p>
            </div>
        </div>
    </fieldset>
    <br>

    <fieldset class="w-full col-span-2 md:col-span-3 p-4 border rounded-md">
        <legend class="text-lg font-semibold mb-2">Cuidados especiais</legend>
        
        <div class="grid grid-cols-2 gap-4 max-w-md mx-auto mt-4">
            <a href="{{ route('perfil.coordenador.igreja.culto.cuidados.alergicas', compact('coordenador', 'igreja', 'culto')) }}" class="botao_azul text-center">Crianças com alergia</a>

            <a href="{{ route('perfil.coordenador.igreja.culto.cuidados.restricao.alimentar', compact('coordenador', 'igreja', 'culto')) }}" class="botao_amarelo text-center">Restrição alimentar</a>

            <a href="{{ route('perfil.coordenador.igreja.culto.cuidados.medicadas', compact('coordenador', 'igreja', 'culto')) }}" class="botao_vermelho text-center">Medicadas</a>

            <a href="{{ route('perfil.coordenador.igreja.culto.cuidados.pne', compact('coordenador', 'igreja', 'culto')) }}" class="botao_verde text-center">Crianças PNE</a>
        </div>

    </fieldset>
    <br>

    <!-- CULTO -->
    @if(isset($culto->checkins))
        <div class="overflow-x-auto">
           <h2 class="titulo-2">Classes (turmas) </h2>

           @forelse ($culto->igreja->classeAlunos as $classe)
                <fieldset class="w-full col-span-2 md:col-span-3 p-4 border rounded-md">
                    <legend class="text-lg font-semibold mb-2">{{ $classe->nome }} (Idades de: {{$classe->idade_min}} a {{$classe->idade_max}} anos)</legend>
                    
                    @php
                        $escalaDaClasse = $culto->escalas->firstWhere('classe_id', $classe->id);
                    @endphp

                    <h3 class="titulo-4">
                        Professor:
                        <strong class="text-blue-800">{{ optional($escalaDaClasse?->professor)->nome ?? 'Não escalado' }}</strong>
                    </h3>

                    
                    @php
                        // Filtrar os check-ins da idade correspondente à classe
                        $checkinsClasse = $culto->checkins->filter(function ($checkin) use ($classe) {
                            return $checkin->classe_id === $classe->id;
                        });

                    @endphp
                    
                    @if ($checkinsClasse->isNotEmpty())

                        <h5 class="text-1xl font-medium text-gray-500 text-right">Total de {{ $checkinsClasse->count() }} crianças</h5>
                        <table class="w-full border">
                            <thead class="bg-gray-200 text-left">
                                <tr>
                                    <th></th>
                                    <th class="py-2 px-4">Nome</th>
                                    <th class="py-2 px-4">Idade</th>
                                    <th class="py-2 px-4">Sexo</th>
                                    <th class="py-2 px-4">Data</th>
                                    <th class="py-2 px-4">Responsável</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($checkinsClasse as $checkin)
                                    <tr class="hover:bg-gray-100">
                                        <td class="py-2 px-4 border-b">
                                            @if($checkin->crianca->foto)
                                                <div class="w-24 h-24 overflow-hidden rounded-md shadow-sm transition-transform duration-300 ease-in-out hover:scale-105 hover:brightness-110">
                                                    <img src="{{ asset('storage/' . $checkin->crianca->foto) }}" alt="Foto da criança" class="w-full h-full object-cover">
                                                </div>
                                            @endif
                                        </td>
                                        <td class="py-2 px-4 border-b">
                                            <a href="{{ route('perfil.coordenador.checkin.crianca.store', ['coordenador' => $coordenador, 'checkin' => $checkin]) }}" class="link">
                                                {{ $checkin->crianca->nome }}
                                            </a>
                                        </td>
                                        <td class="py-2 px-4 border-b">{{ $checkin->crianca->idade }}</td>
                                        <td class="py-2 px-4 border-b">{{ $checkin->crianca->sexo_enum }}</td>
                                        <td class="py-2 px-4 border-b">{{ $checkin->created_at_formatado }}</td>
                                        <td class="py-2 px-4 border-b">{{ $checkin->mae->nome ?? $checkin->pai->nome }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @else
                        <p class="text-gray-500 italic text-center">Nenhum check-in para esta faixa etária.</p>
                    @endif
                </fieldset>
                <br><br>
           @empty
                <h4>Não há classes cadastradas para a igreja $igreja->nome </h4>
           @endforelse

           <fieldset class="w-full col-span-2 md:col-span-3 p-4 border rounded-md">
                <legend class="text-lg font-semibold mb-2">Total</legend>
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
                        @forelse($culto->checkins as $checkin)
                            <tr class="hover:bg-gray-100">
                                <td class="py-2 px-4 border-b"></td>
                                <td class="py-2 px-4 border-b">{{ $checkin->crianca->nome }}</td>
                                <td class="py-2 px-4 border-b">{{ $checkin->crianca->idade }}</td>
                                <td class="py-2 px-4 border-b">{{ $checkin->crianca->sexo_enum }}</td>
                                <td class="py-2 px-4 border-b">{{ $checkin->mae->nome ?? $checkin->pai->nome }}</td>
                                <td class="py-2 px-4 border-b">{{ $checkin->culto->nome }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-4 text-center text-gray-500">
                                    Nenhum check-in para hoje
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
           </fieldset>
        </div>
    @endif

    <br>
    <!-- Botão voltar -->
    <div class="flex justify-center">
        <a href="{{ route('perfil.coordenador.igreja.show', ['coordenador' => $coordenador, 'igreja' => $igreja]) }}" class="botao_verde">Voltar</a>
    </div>
</main>

@endsection
