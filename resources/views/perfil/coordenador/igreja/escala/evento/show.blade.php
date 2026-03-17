@extends('perfil.layouts.base')

@section('titulo', 'Escala de Professores')

@section('conteudo')

@php
    use App\Enums\StatusEscala;
@endphp

<main class="max-w-5xl mx-auto mt-12 pb-12 px-4">
    
    @component('msg_feedback_session')
    @endcomponent

    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
        <div>
            <nav class="flex mb-2" aria-label="Breadcrumb">
                <ol class="inline-flex items-center space-x-1 md:space-x-3 text-sm font-medium text-gray-500">
                    <li>Eventos</li>
                    <li><svg class="w-3 h-3 text-gray-400 mx-1" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 6 10"><path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 9 4-4-4-4"/></svg></li>
                    <li class="text-sky-600">Escala</li>
                </ol>
            </nav>
            <h1 class="text-3xl font-extrabold text-gray-900 tracking-tight">
                {{ $evento->nome }} <span class="text-sky-500 text-lg font-normal block md:inline">| Escala de Professores</span>
            </h1>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('perfil.coordenador.igreja.agenda.index', ['coordenador' => $coordenador, 'igreja' => $igreja]) }}" class="px-4 py-2 text-sm font-medium text-gray-600 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition">
                ← Voltar
            </a>
            <a href="{{ route('perfil.coordenador.igreja.escala.evento.create', ['coordenador' => $coordenador, 'igreja' => $igreja, 'evento' => $evento]) }}" class="px-4 py-2 text-sm font-medium text-white bg-emerald-600 rounded-lg hover:bg-emerald-700 shadow-sm transition">
                + Escalar Professores
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        
        <aside class="lg:col-span-1 space-y-6">
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                @if($evento->banner)
                    <img src="{{ asset('storage/' . $evento->banner) }}" alt="Banner" class="w-full h-48 object-cover">
                @else
                    <div class="w-full h-32 bg-gray-100 flex items-center justify-center text-gray-400">
                        <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.587-1.587a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                    </div>
                @endif

                <div class="p-5 space-y-4">
                    <div>
                        <label class="text-xs font-bold text-gray-400 uppercase tracking-wider">Descrição</label>
                        <p class="text-sm text-gray-600 leading-relaxed">{{ $evento->descricao }}</p>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="text-xs font-bold text-gray-400 uppercase tracking-wider">Início</label>
                            <p class="text-sm font-semibold text-gray-700">{{ $evento->dt_inicio_formatado }}</p>
                            <p class="text-xs text-gray-500">Check-in: {{ $evento->hora_inicio_formatado }}</p>
                        </div>
                        <div>
                            <label class="text-xs font-bold text-gray-400 uppercase tracking-wider">Término</label>
                            <p class="text-sm font-semibold text-gray-700">{{ $evento->dt_fim_formatado }}</p>
                            <p class="text-xs text-gray-500">Fim: {{ $evento->hora_fim_formatado }}</p>
                        </div>
                    </div>

                    <div class="pt-4 border-t border-gray-50">
                        <div class="flex justify-between text-sm mb-1">
                            <span class="text-gray-500">Taxa:</span>
                            <span class="font-bold text-emerald-600">{{ $evento->taxa_inscricao_formatado }}</span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-500">Check-in:</span>
                            <span class="font-medium text-gray-700">{{ $evento->checkin_somente_inscritos_label }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </aside>

        <section class="lg:col-span-2">
            <div class="bg-white rounded-xl shadow-sm border border-gray-100">
                <div class="p-5 border-b border-gray-50">
                    <h2 class="text-lg font-bold text-gray-800">Professores Escalados</h2>
                </div>

                @if($escalas_evento->count())
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-gray-50/50">
                                    <th class="px-6 py-3 text-xs font-bold text-gray-500 uppercase">Classe</th>
                                    <th class="px-6 py-3 text-xs font-bold text-gray-500 uppercase">Professor</th>
                                    <th class="px-6 py-3 text-xs font-bold text-gray-500 uppercase text-center">Status</th>
                                    <th class="px-6 py-3 text-xs font-bold text-gray-500 uppercase text-right">Ações</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @foreach($escalas_evento as $escala_evento)
                                    <tr class="hover:bg-gray-50/80 transition-colors">
                                        <td class="px-6 py-4">
                                            <div class="flex items-center gap-3">
                                                @if($escala_evento->classe->foto)
                                                    <img src="{{ asset('storage/' . $escala_evento->classe->foto) }}" class="w-10 h-10 rounded-lg object-cover shadow-sm">
                                                @else
                                                    <div class="w-10 h-10 bg-sky-100 rounded-lg flex items-center justify-center text-sky-600 font-bold">
                                                        {{ substr($escala_evento->classe->nome, 0, 1) }}
                                                    </div>
                                                @endif
                                                <span class="font-medium text-gray-700">{{ $escala_evento->classe->nome }}</span>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4">
                                            <p class="text-sm font-semibold text-gray-800">{{ $escala_evento->professor->nome }}</p>
                                        </td>
                                        <td class="px-6 py-4 text-center">
                                            <span class="px-3 py-1 text-xs font-bold rounded-full {{ $escala_evento->status == StatusEscala::PRESENTE ? 'bg-green-100 text-green-700' : 'bg-blue-100 text-blue-700' }}">
                                                {{ $escala_evento->status_label }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4">
                                            <div class="flex justify-end items-center gap-3">
                                                <form action="{{ route('perfil.coordenador.igreja.escala.evento.lancar.presenca', ['coordenador' => $coordenador, 'igreja' => $igreja, 'evento' => $evento, 'escala_evento' => $escala_evento, 'professor' => $escala_evento->professor->id ]) }}" method="post" title="Presença">
                                                    @csrf @method('PATCH')
                                                    <button class="text-emerald-600 hover:text-emerald-800 transition"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M5 13l4 4L19 7"></path></svg></button>
                                                </form>

                                                <form action="{{ route('perfil.coordenador.igreja.escala.evento.lancar.falta', ['coordenador' => $coordenador, 'igreja' => $igreja, 'evento' => $evento, 'escala_evento' => $escala_evento, 'professor' => $escala_evento->professor->id]) }}" method="post" title="Falta">
                                                    @csrf @method('PATCH')
                                                    <button class="text-rose-500 hover:text-rose-700 transition"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M6 18L18 6M6 6l12 12"></path></svg></button>
                                                </form>

                                                <div class="h-4 w-px bg-gray-200 mx-1"></div>

                                                @if($escala_evento->status != StatusEscala::AUSENTE)
                                                    <a href="{{ route('perfil.coordenador.igreja.escala.evento.edit', ['coordenador' => $coordenador, 
                                                            'igreja' => $igreja, 
                                                            'evento' => $evento, 
                                                            'escala_evento' => $escala_evento, 
                                                            'professor' => $escala_evento->professor
                                                        ]) }}" class="text-amber-500 hover:underline text-sm font-medium">
                                                        Editar
                                                    </a>
                                                @else
                                                    <a href="{{ route('perfil.coordenador.igreja.escala.evento.form.substituir', ['coordenador' => $coordenador, 'igreja' => $igreja, 'evento' => $evento, 'escala_evento' => $escala_evento]) }}" class="text-sky-600 hover:underline text-sm font-medium">Substituir</a>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="p-12 text-center text-gray-500">
                        <p>Nenhuma escala cadastrada para este evento.</p>
                    </div>
                @endif
            </div>
        </section>
    </div>
</main>

@endsection


@section('scripts')
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
@endsection