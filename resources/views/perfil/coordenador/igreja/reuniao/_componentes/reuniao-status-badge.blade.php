@props(['status'])

@php
    $classes = match($status) {
        'confirmado' => 'bg-green-100 text-green-700 border-green-200',
        'pendente' => 'bg-yellow-100 text-yellow-700 border-yellow-200',
        'recusado' => 'bg-red-100 text-red-700 border-red-200',
        default => 'bg-gray-100 text-gray-600 border-gray-200',
    };

    $label = match($status) {
        'confirmado' => 'Confirmado',
        'pendente' => 'Pendente',
        'recusado' => 'Recusado',
        default => ucfirst($status),
    };
@endphp

<span {{ $attributes->merge([
    'class' => "px-3 py-1 text-xs font-bold rounded-full border $classes"
]) }}>
    {{ $label }}
</span>
