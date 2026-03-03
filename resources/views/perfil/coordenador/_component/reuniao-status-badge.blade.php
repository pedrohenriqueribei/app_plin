@php
$cores = [
    'agendada' => 'bg-yellow-100 text-yellow-800',
    'confirmado' => 'bg-blue-100 text-blue-800',
    'presente' => 'bg-green-100 text-green-800',
    'ausente' => 'bg-red-100 text-red-800',
    'cancelada' => 'bg-gray-200 text-gray-800',
];
@endphp

<span class="px-2 py-1 rounded text-sm font-semibold {{ $cores[$status] ?? 'bg-gray-100' }}">
    {{ ucfirst($status) }}
</span>