@extends('perfil.layouts.base')

@section('titulo', 'Detalhes do Check-in')

@section('conteudo')

<main class="max-w-4xl mx-auto mt-24 bg-white p-6 rounded-xl shadow-md">
    @component('msg_feedback_session') @endcomponent

    <h1 class="text-2xl font-bold mb-6 text-gray-800">📋 Check-in da Criança</h1>

    <div class="grid md:grid-cols-3 gap-6 mb-8 items-start">
        {{-- Foto da criança --}}
        <div class="text-center md:col-span-1">
            @if($checkin->crianca->foto)
                <img src="{{ asset('storage/' . $checkin->crianca->foto) }}"
                    alt="Foto de {{ $checkin->crianca->nome }}"
                    class="w-40 h-40 object-cover mx-auto shadow">
            @else
                <div class="w-40 h-40 bg-gray-200 flex items-center justify-center text-gray-500 mx-auto">
                    Sem foto
                </div>
            @endif
            <p class="mt-4 font-semibold text-lg text-gray-700">{{ $checkin->crianca->nome }}</p>
        </div>

        {{-- Informações principais --}}
        <div class="md:col-span-2 grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm text-gray-700">
            <div><strong>Idade:</strong> {{ $checkin->crianca->idade }} anos</div>
            <div><strong>Sexo:</strong> {{ $checkin->crianca->sexo_enum }}</div>
            <div><strong>Alergia:</strong> {{ $checkin->crianca->alergia }}</div>
            <div><strong>Restrição Alimentar:</strong> {{ $checkin->crianca->restricao_alimentar }}</div>
            <div><strong>Medicamentos:</strong> {{ $checkin->crianca->medicamentos }}</div>
            <div><strong>PNE:</strong> {{ $checkin->crianca->pne ? 'Sim' : 'Não' }}</div>
            <div><strong>Classe:</strong> {{ $checkin->classe->nome ?? '-' }}</div>
            
            @if(!empty($checkin->culto))
                <div><strong>Culto:</strong> {{ $checkin->culto->nome ?? '-' }}</div>
            @endif
            
            @if(!empty($checkin->evento))
                <div><strong>Evento:</strong> {{ $checkin->evento->nome ?? '-' }}</div>
            @endif
            <div><strong>Check-in feito por:</strong>
                {{ $checkin->mae->nome ?? $checkin->pai->nome ?? '-' }}
            </div>

            <div><strong>Data do check-in:</strong> {{ $checkin->created_at->format('d/m/Y H:i') }}</div>
        </div>
    </div>

    {{-- Observações --}}
    <div class="space-y-6 text-sm text-gray-800">
        <div>
            <h2 class="font-semibold text-gray-900">📝 Observação do Responsável</h2>
            <p class="mt-1 bg-gray-50 p-3 rounded-md border">{{ $checkin->observacao_responsavel ?: 'Nenhuma observação.' }}</p>
        </div>
        <div>
            <h2 class="font-semibold text-gray-900">📚 Observação do Professor</h2>
            <p class="mt-1 bg-gray-50 p-3 rounded-md border">{{ $checkin->observacao_professor ?: 'Nenhuma observação.' }}</p>
        </div>
    </div>

    <br>
    <form action="{{ route('perfil.coordenador.checkin.crianca.atualizar.turma', ['coordenador' => $coordenador, 'checkin' => $checkin]) }}" method="POST" class="mt-4">
        @csrf
        @method('PATCH')
        <button type="submit" class="botao_amarelo">Atualizar turma</button>
    </form>


    <!-- Botão voltar -->
    <div class="flex justify-center">
        
        <a href="{{ route('perfil.coordenador.igreja.show', ['coordenador' => $coordenador, 'igreja' => $coordenador->igreja]) }}" class="botao_verde">Voltar</a>
        
    </div>
</main>

@endsection

