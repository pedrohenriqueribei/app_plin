<h2 class="text-xl font-bold mb-4">Participantes</h2>

@foreach($reuniao->participantes as $participante)
<div class="flex justify-between items-center border-b py-2">
    <div>
        {{ $participante->participante->nome }}
    </div>

    <div class="flex gap-2 items-center">
        @include('components.reuniao-status-badge', ['status' => $participante->status])

        @if($participante->status == 'pendente')
        <form method="POST" 
              action="{{ route('perfil.coordenador.reunioes.confirmar', $participante) }}">
            @csrf
            @method('PATCH')
            <button class="bg-blue-500 text-white px-2 py-1 rounded text-sm">
                Confirmar
            </button>
        </form>
        @endif
    </div>
</div>
@endforeach