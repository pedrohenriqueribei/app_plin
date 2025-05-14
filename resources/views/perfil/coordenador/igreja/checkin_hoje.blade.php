<div>
    <!-- You must be the change you wish to see in the world. - Mahatma Gandhi -->
</div>

@extends('perfil.layouts.base')

@section('titulo', 'check-ins de Hoje')

@section('conteudo')

<!--Main-->
<main class="max-w-3xl mx-auto mt-24 bg-white p-6 rounded shadow ">

    @component('msg_feedback_session')
    @endcomponent

    <h2 class="text-3xl font-bold mb-4 text-center text-cyan-700 font-[Poppins]">Check-ins de hoje </h2>

    <!-- CULTO -->
    @if(isset($checkins_culto))
        <div class="overflow-x-auto">
           <h3>Culto</h3>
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
                    @forelse($checkins_culto as $checkin)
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
        </div>
    @endif

    <!-- EVENTO -->
    @if(!empty($checkins_evento))
        <div class="overflow-x-auto">
           <h3>Evento</h3>
            <table class="min-w-full bg-white border border-gray-300 shadow rounded-md">
                <thead>
                    <tr class="bg-gray-100 text-left">
                        <th class="py-2 px-4 border-b"></th>
                        <th class="py-2 px-4 border-b">Criança</th>
                        <th class="py-2 px-4 border-b">Idade</th>
                        <th class="py-2 px-4 border-b">Sexo</th>
                        <th class="py-2 px-4 border-b">Responsável</th>
                        <th class="py-2 px-4 border-b">Evento</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($checkins_evento as $checkin_ev)
                        <tr class="hover:bg-gray-100">
                            <td class="py-2 px-4 border-b"></td>
                            <td class="py-2 px-4 border-b">{{ $checkin_ev->crianca->nome }}</td>
                            <td class="py-2 px-4 border-b">{{ $checkin_ev->crianca->idade }}</td>
                            <td class="py-2 px-4 border-b">{{ $checkin_ev->crianca->sexo_enum }}</td>
                            <td class="py-2 px-4 border-b">{{ $checkin_ev->mae->nome ?? $checkin->pai->nome }}</td>
                            <td class="py-2 px-4 border-b">{{ $checkin_ev->evento->nome }}</td>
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
        </div>
    @endif
    <br>
    <br>
    <!-- Botão voltar -->
    <div class="flex justify-center">
        
        <a href="{{ route('perfil.coordenador.igreja.show', ['coordenador' => $coordenador, 'igreja' => $igreja]) }}" class="botao_verde">Voltar</a>
        
    </div>
</main>
