@props(['status'])

@php
    // Garante que sempre teremos o ENUM
    $statusEnum = $status instanceof \App\Enums\StatusParticipanteReuniao
        ? $status
        : \App\Enums\StatusParticipanteReuniao::from($status);

    $classes = match($statusEnum) {
        \App\Enums\StatusParticipanteReuniao::CONFIRMADO => 'bg-green-100 text-green-700 border-green-200',
        \App\Enums\StatusParticipanteReuniao::PENDENTE => 'bg-yellow-100 text-yellow-700 border-yellow-200',
        \App\Enums\StatusParticipanteReuniao::RECUSADO => 'bg-red-100 text-red-700 border-red-200',
        \App\Enums\StatusParticipanteReuniao::PRESENTE => 'bg-blue-100 text-blue-700 border-blue-200',
        \App\Enums\StatusParticipanteReuniao::AUSENTE => 'bg-gray-200 text-gray-700 border-gray-300',
    };

    $label = $statusEnum->label();
@endphp

<span {{ $attributes->merge([
    'class' => "px-3 py-1 text-xs font-bold rounded-full border $classes"
]) }}>
    {{ $label }}
</span>