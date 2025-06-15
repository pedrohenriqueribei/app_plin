@extends('perfil.layouts.base')

@section('titulo', 'Escala de professores')

@section('conteudo')

<main class="max-w-3xl mx-auto mt-24 bg-white p-6 rounded shadow">

    @component('msg_feedback_session')
    @endcomponent

    <h1 class="titulo-1">Escala de professores do dia {{ \Carbon\Carbon::parse($data)->format('d/m/Y') }}</h1>

    <div class="bg-white shadow rounded p-4 mb-6">
        <p><strong>Data:</strong> {{ \Carbon\Carbon::parse($data)->format('d/m/Y') }}</p>
        <p><strong>Culto:</strong> {{ $culto->nome }} ({{ ucfirst($culto->dia_da_semana) }})</p>
    </div>

    <div class="flex justify-end">
        <a href="{{ route('perfil.coordenador.igreja.escala.create', ['coordenador' => $coordenador, 'igreja' => $igreja, 'culto' => $culto, 'dt_escala' => $data]) }}" class="botao_verde mb-2 ">Escalar professores</a>
    </div>

    <h2 class="titulo-2 mt-2">Escala de professores</h2>

    @if($escalas->count())
        <table class="w-full bg-white shadow rounded overflow-hidden">
            <thead class="bg-gray-100">
                <tr>
                    <th></th>
                    <th class="px-4 py-2 text-left">Classe</th>
                    <th class="px-4 py-2 text-left">Professor</th>
                    <th class="px-4 py-2 text-left">Presença</th>
                    <th class="px-4 py-2 text-left">Ação</th>
                </tr>
            </thead>
            <tbody>
                @foreach($escalas as $escala)
                    <tr class="border-t">
                        <td class="py-2 px-4 border-b">
                            @if($escala->classe->foto)
                                <div class="w-16 h-16 overflow-hidden rounded-md shadow-sm transition-transform duration-300 ease-in-out hover:scale-105 hover:brightness-110">
                                    <img src="{{ asset('storage/' . $escala->classe->foto) }}" alt="logo da classe" class="w-full h-full object-cover">
                                </div>
                            @endif
                        </td>
                        <td class="px-4 py-2">{{ $escala->classe->nome }}</td>
                        <td class="px-4 py-2">{{ $escala->professor->nome }}</td>
                        <td class="px-4 py-2 font-bold text-center text-blue-800">
                            {{ $escala->status_label }}
                        </td>
                        <td class="px-4 py-2">
                            <form action="{{ route('perfil.coordenador.igreja.escala.lancar.presenca', ['escala' => $escala ,'coordenador' => $coordenador, 'igreja' => $igreja, 'professor' => $escala->professor]) }}" method="post" class="flex items-center">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="text-blue-600 hover:font-semibold">
                                    Professor Presente
                                </button>
                            </form>
                            <form action="{{ route('perfil.coordenador.igreja.escala.lancar.falta', ['escala' => $escala ,'coordenador' => $coordenador, 'igreja' => $igreja, 'professor' => $escala->professor]) }}" method="post" class="flex items-center">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="text-red-600 hover:font-semibold">
                                    Professor faltou
                                </button>
                            </form>
                            <a href="{{ route('perfil.coordenador.igreja.escala.evento.edit', [
                                    'coordenador' => $coordenador, 
                                    'igreja' => $igreja, 
                                    'evento' => $evento, 
                                    'escala_evento' => $escala_evento, 
                                    'professor' => $escala_evento->professor
                                    ]) }}" class="link-yellow">
                                Editar
                            </a>
                            
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <p class="text-gray-600">Nenhuma escala cadastrada para esta data e culto.</p>
    @endif

    <br>
    

    <!-- CULTO -->
    @if(isset($culto->checkins))
        <div class="overflow-x-auto">
           <h2 class="titulo-2">Classes (turmas) </h2>

           @forelse ($culto->igreja->classeAlunos as $classe)
                <fieldset class="w-full col-span-2 md:col-span-3 p-4 border rounded-md">
                    <legend class="text-lg font-semibold mb-2">{{ $classe->nome }} (Idades de: {{$classe->idade_min}} a {{$classe->idade_max}} anos)</legend>
                
                    
                    @php
                        // Filtrar os check-ins da idade correspondente à classe
                        $checkinsClasse = $culto->checkins->filter(function ($checkin) use ($classe) {
                            $idade = $checkin->crianca->idade;
                            return $idade >= $classe->idade_min && $idade <= $classe->idade_max;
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
                                        <td class="py-2 px-4 border-b">{{ $checkin->crianca->nome }}</td>
                                        <td class="py-2 px-4 border-b">{{ $checkin->crianca->idade }}</td>
                                        <td class="py-2 px-4 border-b">{{ $checkin->crianca->sexo_enum }}</td>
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
    <br>
    <!-- Botão voltar -->
    <div class="flex justify-center">
        
        <a href="{{ route('perfil.coordenador.igreja.calendario.index', ['coordenador' => $coordenador, 'igreja' => $igreja]) }}" class="botao_verde">← Voltar</a>
    </div>
</main>


@endsection
