

@extends('perfil.layouts.base')

@section('titulo', 'check-ins de Hoje')

@section('conteudo')

<!--Main-->
<main class="max-w-3xl mx-auto mt-24 bg-white p-6 rounded shadow ">

    @component('msg_feedback_session')
    @endcomponent

    <h1 class="titulo-1">>Check-ins de hoje </h1>

    <div class="flex justify-end">
        @if($checkins_culto->isNotEmpty())
        <a href="{{ route('perfil.coordenador.igreja.culto.checkins.index', ['coordenador' => $coordenador, 'igreja' => $igreja, 'culto' => $checkins_culto->first()->culto]) }}" class="botao_azul m-5">Detalhes</a>
        @endif
    </div>

    <!-- CULTO -->
    @if(isset($checkins_culto))
        <div class="overflow-x-auto">
           <h2 class="titulo-2">Culto</h2>
           <h3 class="titulo-3 text-end">{{ $checkins_culto->count() }} Check-ins de crianças</h3>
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

    <br>
    <!-- EVENTO -->
    @if(!empty($checkins_evento))
        <div class="overflow-x-auto">
           <h3 class="titulo-2">Evento</h3>
           <h3 class="titulo-3 text-end">{{ $checkins_evento->count() }} Check-ins de crianças</h3>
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
                            <td class="py-2 px-4 border-b">

                            </td>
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

    <div class="flex justify-end">
        @if($checkins_evento->isNotEmpty())
        <a href="{{ route('perfil.coordenador.igreja.evento.checkins.index', ['coordenador' => $coordenador, 'igreja' => $igreja, 'culto' => $checkins_evento->first()->evento]) }}" class="botao_azul m-5">Detalhes</a>
        @endif
    </div>
    <br>
    <br>
    <!-- Botão voltar -->
    <div class="flex justify-center">
        
        <a href="{{ route('perfil.coordenador.igreja.show', ['coordenador' => $coordenador, 'igreja' => $igreja]) }}" class="botao_verde">Voltar</a>
        
    </div>
</main>

@endsection
