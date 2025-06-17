@extends('perfil.layouts.base')

@section('titulo', 'Eventos da igreja local')

@section('conteudo')

<!--Main-->
<main class="max-w-3xl mx-auto mt-24 bg-white p-6 rounded shadow bg-white-300 flex-1 overflow-hidden m-3">

    @component('msg_feedback_session')
    @endcomponent
    
    <h2 class="titulo-1">Eventos com inscrições abertas</h2>
    <p class="titulo-4">{{ $igreja->nome }}</p>

    <br><br>

    <!--Eventos-->
    <fieldset class="w-full col-span-2 md:col-span-3 p-4 border rounded-md">
        <legend class="text-lg font-semibold mb-2">Eventos</legend>
        <div class="overflow-x-auto">
            <table class="min-w-full bg-white border border-gray-300 shadow rounded-md">
                <thead>
                    <tr class="bg-gray-100 text-left">
                        <th class="py-2 px-4 border-b"></th>
                        <th class="py-2 px-4 border-b">Evento</th>
                        <th class="py-2 px-4 border-b">Tipo</th>
                        <th class="py-2 px-4 border-b">Data</th>
                        <th class="py-2 px-4 border-b">Valor</th>
                        <th class="py-2 px-4 border-b">Ação</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($eventos as $evento)
                        <tr class="hover:bg-gray-100">
                            <td class="py-2 px-4 border-b">
                                @if($evento->banner)
                                    <div class="w-16 h-16 overflow-hidden rounded-md shadow-sm transition-transform duration-300 ease-in-out hover:scale-105 hover:brightness-110">
                                        <img src="{{ asset('storage/' . $evento->banner) }}" alt="Banner do evento" class="w-full h-full object-cover">
                                    </div>
                                @endif
                            </td>
                            <td class="py-2 px-4 border-b text-center">{{ $evento->nome }}</td>
                            <td class="py-2 px-4 border-b text-center">{{ $evento->tipo_evento_enum }}</td>
                            <td class="py-2 px-4 border-b">
                                <p class="font-semibold text-sky-900">{{ $evento->dt_inicio_formatado }}</p>
                                <p><small>Inscrição até: <span class="text-orange-700">{{ $evento->dt_limite_inscricoes_formatado }}</span></small></p>
                            </td>
                            <td class="py-2 px-4 border-b">{{ $evento->taxa_inscricao_formatado }}</td>
                            <td class="py-2 px-4 border-b">
                                <a href="{{ route('perfil.pai.inscricao.create', ['pai' => $pai, 'igreja' => $igreja, 'evento' => $evento]) }}" class="link">
                                    Inscrever
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-4 text-center text-gray-500">Nenhum evento exibido.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </fieldset>
</main>

@endsection