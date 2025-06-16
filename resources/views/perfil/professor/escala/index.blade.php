@extends('perfil.layouts.base')

@section('titulo', 'Minhas escalas')

@php
    use App\Enums\StatusEscala;
@endphp

@section('conteudo')

<div class="max-w-3xl mx-auto mt-24 bg-white p-6 rounded shadow ">

    @component('msg_feedback_session')
    @endcomponent
    
    <h2 class="titulo-1">Minhas escalas</h2>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

        <!-- Foto -->
        @if($professor->foto)
            <div class="mb-4 md:col-span-2 text-center">
                <img src="{{ asset('storage/' . $professor->foto) }}" alt="Foto do professor" class="w-20 h-20 object-cover  mx-auto shadow">
            </div>
        @endif
        <div><strong>Nome:</strong> {{ $professor->nome }}</div>
    </div>

    <h3 class="titulo-3 text-center">
        {{ $inicioSemana->format('d/m') }} - {{ $fimSemana->format('d/m/Y') }}
    </h3>
    {{-- Tabela --}}
    <table class="min-w-full border border-gray-300 text-sm text-center">
        <thead>
            <tr>
                @foreach ($dias as $i => $diaEnum)
                    @php
                        $data = $inicioSemana->copy()->addDays($i);
                    @endphp
                    <th class="border px-4 py-2 bg-gray-100 text-gray-700">
                        {{ $data->format('d/M') }}
                        <small class="text-gray-900 font-normal">{{ $diaEnum->label() }}</small>
                    </th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            <tr>
                @foreach ($dias as $diaEnum)
                    @php
                        $data = $inicioSemana->copy()->addDays($loop->index)->format('Y-m-d');
                        
                        $cultosDoDia = $escalasCulto->filter(function ($escala) use ($data) {
                            return $escala->dt_escala->format('Y-m-d') === $data;
                        });
                        
                        $eventosDoDia = $escalasEvento->filter(function($escala) use ($data) {
                            return $escala->dt_escala->format('Y-m-d') === $data;
                        });
                    @endphp

                    <td class="border px-2 py-2 align-top">
                        {{-- Escalas de Cultos --}}
                        @forelse ($cultosDoDia as $escala)
                            <div class="mb-2">
                                <a href="{{ route('perfil.professor.escala.store', ['professor' => $professor, 'escala' => $escala]) }}"
                                class="link-blue">
                                {{ $escala->classe->nome ?? '-' }}
                                </a><br>
                                <small class="text-gray-600">
                                    <b>{{ $escala->culto->nome }}</b> {{ $escala->culto->hr_inicio }}
                                </small>
                                
                                {{-- Confirmar se for escalado --}}
                                @if ($escala->status === StatusEscala::ESCALADO &&
                                    (\Carbon\Carbon::parse($escala->dt_escala)->isToday() ||
                                    (\Carbon\Carbon::parse($escala->dt_escala)->isFuture() &&
                                    $escala->status != StatusEscala::CONFIRMADO->value)))
                                    <form action="{{ route('perfil.professor.escala.confirmar', ['professor' => $professor, 'escala' => $escala]) }}" method="POST" class="mt-2">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="text-blue-600 hover:underline">Confirmar</button>
                                    </form>
                                @endif
                                <hr>
                            </div>
                        @empty
                            {{-- Nada aqui, vamos deixar a mensagem final caso ambos estejam vazios --}}
                        @endforelse

                        {{-- Escalas de Eventos --}}
                        @forelse ($eventosDoDia as $escalaEvento)
                            <div class="border-gray-200">
                                <a href="{{ route('perfil.professor.escala.evento.show', ['professor' => $professor, 'escala_evento' => $escalaEvento]) }}"
                                    class="link-yellow">
                                {{ $escalaEvento->classe->nome ?? '-' }}
                                </a>
                                <br>
                                <small class="text-gray-600">
                                    <b>{{ $escalaEvento->evento->nome }}</b> {{ $escalaEvento->evento->hora_inicio_formatado }}
                                </small>
                                
                                {{-- Confirmar se for escalado --}}
                                @if ($escala->status === StatusEscala::ESCALADO &&
                                    (\Carbon\Carbon::parse($escala->dt_escala)->isToday() ||
                                    (\Carbon\Carbon::parse($escala->dt_escala)->isFuture() &&
                                    $escala->status != StatusEscala::CONFIRMADO->value)))
                                    <form action="{{ route('perfil.professor.escala.confirmar', ['professor' => $professor, 'escala' => $escala]) }}" method="POST" class="mt-2">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="text-blue-600 hover:underline">Confirmar</button>
                                    </form>
                                @endif
                                <hr>
                                {{-- Confirmar se for escalado --}}
                                @if ($escalaEvento->status === StatusEscala::ESCALADO &&
                                    (\Carbon\Carbon::parse($escalaEvento->dt_escala)->isToday() ||
                                    (\Carbon\Carbon::parse($escalaEvento->dt_escala)->isFuture() &&
                                    $escalaEvento->status != StatusEscala::CONFIRMADO->value)))
                                    <form action="{{ route('perfil.professor.evento.confirmar', ['professor' => $professor, 'escala' => $escalaEvento]) }}" method="POST" class="mt-2">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="text-green-600 hover:underline">Confirmar</button>
                                    </form>
                                @endif
                            </div>
                        @empty
                            @if ($cultosDoDia->isEmpty())
                                <span class="text-gray-400 italic">Sem escala</span>
                            @endif
                        @endforelse
                    </td>

                @endforeach
            </tr>
        </tbody>
    </table>

    {{-- Navegação entre semanas --}}
    <div class="flex justify-between items-center mb-6">
        <a href="{{ route('perfil.professor.escala.index', ['professor' => $professor, 'data' => $inicioSemana->copy()->subWeek()->toDateString()]) }}"
        class="text-blue-600 hover:underline">&larr; Semana Anterior</a>

        <a href="{{ route('perfil.professor.escala.index', ['professor' => $professor]) }}"
        class="text-blue-600 hover:underline font-semibold">Semana Atual</a>

        <a href="{{ route('perfil.professor.escala.index', ['professor' => $professor, 'data' => $inicioSemana->copy()->addWeek()->toDateString()]) }}"
        class="text-blue-600 hover:underline">Próxima Semana &rarr;</a>
    </div>

    

    <br><br>
    <!-- Botão voltar -->
    <div class="flex justify-center">
        
        <a href="{{ route('perfil.professor.show', ['professor' => $professor]) }}" class="botao_verde">Voltar</a>
        
    </div>
</div>


@endsection