@extends('perfil.layouts.base')

@section('titulo', 'Criança')

@section('conteudo')





<div class="max-w-4xl mx-auto p-6 bg-white rounded-xl shadow-md mt-24 mb-3">
    @component('msg_feedback_session')
    @endcomponent
    
    <h1 class="text-2xl font-bold mb-4 text-center">{{ $crianca->nome }}</h1>

    @component('admin.crianca._component.grid_show', ['crianca' => $crianca])
    @endcomponent

    <!--Check-ins-->
    <fieldset class="w-full col-span-2 md:col-span-3 p-4 border rounded-md">
        <legend class="text-lg font-semibold mb-2">Últimos check-ins</legend>

        <div class="overflow-x-auto">
            <table class="min-w-full bg-white border border-gray-300 shadow rounded-md">
                <thead>
                    <tr class="bg-gray-100 text-left">
                        <th class="py-2 px-4 border-b"></th>
                        <th class="py-2 px-4 border-b">Evento</th>
                        <th class="py-2 px-4 border-b">Igreja</th>
                        <th class="py-2 px-4 border-b">Data do evento</th>
                        <th class="py-2 px-4 border-b">Data e hora do check-in</th>
                        <th class="py-2 px-4 border-b">Nome do responsável</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($crianca->checkIns as $checkin)
                        <tr class="hover:bg-gray-100">
                            <td class="py-2 px-4 border-b">
                                @if(isset($checkin->culto->banner))
                                    <div class="w-24 h-24 overflow-hidden rounded-md shadow-sm transition-transform duration-300 ease-in-out hover:scale-105 hover:brightness-110">
                                        <img src="{{ asset('storage/' . $checkin->culto->banner) }}" alt="Banner" class="w-full h-full object-cover">
                                    </div>
                                @elseif(isset($checkin->evento->banner))
                                    <div class="w-24 h-24 overflow-hidden rounded-md shadow-sm transition-transform duration-300 ease-in-out hover:scale-105 hover:brightness-110">
                                        <img src="{{ asset('storage/' . $checkin->evento->banner) }}" alt="Banner" class="w-full h-full object-cover">
                                    </div>
                                @endif
                            </td>
                            <td class="py-2 px-4 border-b">
                                @if ($checkin->culto)
                                    {{ $checkin->culto->nome }}
                                @elseif ($checkin->evento)
                                    {{ $checkin->evento->nome }}
                                @endif
                            </td>
                            
                            <td class="py-2 px-4 border-b">
                                {{ $checkin->culto ? $checkin->culto->igreja->nome : $checkin->evento->igreja->nome}}
                            </td>

                            <td class="py-2 px-4 border-b">
                                {{ $checkin->culto ? $checkin->culto->dt_inicio :$checkin->evento->dt_inicio }}
                            </td>

                            <td class="py-2 px-4 border-b">
                                {{ $checkin->culto ? $checkin->created_at->format('d/M/Y') : $checkin->created_at->format('d/M/Y') }}
                            </td>

                            <td class="py-2 px-4 border-b">
                                {{ $checkin->mae ? $checkin->mae->nome : $checkin->pai->nome }}
                            </td>
                        </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="py-4 text-center text-gray-500">Nenhum check-in encontrado.</td>
                            </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </fieldset>
    
    <br>
    <a href="{{ route('perfil.pai.show', ['pai' => $crianca->pai]) }}" class="px-4 py-2 bg-red-600 text-white rounded hover:bg-yellow-400">Voltar</a>
</div>


@endsection