@php
    $palette = [
        'indigo'  => ['bg' => 'bg-indigo-500',  'soft' => 'bg-indigo-50 dark:bg-indigo-900/30',  'text' => 'text-indigo-600 dark:text-indigo-300'],
        'emerald' => ['bg' => 'bg-emerald-500', 'soft' => 'bg-emerald-50 dark:bg-emerald-900/30','text' => 'text-emerald-600 dark:text-emerald-300'],
        'amber'   => ['bg' => 'bg-amber-500',   'soft' => 'bg-amber-50 dark:bg-amber-900/30',   'text' => 'text-amber-600 dark:text-amber-300'],
        'rose'    => ['bg' => 'bg-rose-500',    'soft' => 'bg-rose-50 dark:bg-rose-900/30',     'text' => 'text-rose-600 dark:text-rose-300'],
        'pink'    => ['bg' => 'bg-pink-500',    'soft' => 'bg-pink-50 dark:bg-pink-900/30',     'text' => 'text-pink-600 dark:text-pink-300'],
        'sky'     => ['bg' => 'bg-sky-500',     'soft' => 'bg-sky-50 dark:bg-sky-900/30',       'text' => 'text-sky-600 dark:text-sky-300'],
        'violet'  => ['bg' => 'bg-violet-500',  'soft' => 'bg-violet-50 dark:bg-violet-900/30', 'text' => 'text-violet-600 dark:text-violet-300'],
    ];
    $c = $palette[$color] ?? $palette['indigo'];
@endphp

<div class="bg-white dark:bg-slate-800 rounded-2xl p-5 shadow-sm border border-slate-200 dark:border-slate-700 hover:shadow-md transition">
    <div class="flex items-start justify-between">
        <div class="w-12 h-12 rounded-xl {{ $c['soft'] }} flex items-center justify-center">
            <ion-icon name="{{ $icon }}" class="text-2xl {{ $c['text'] }}"></ion-icon>
        </div>
    </div>
    <div class="mt-4">
        <div class="text-2xl font-bold text-slate-800 dark:text-white">{{ $value }}</div>
        <div class="text-sm text-slate-500 dark:text-slate-400 mt-1">{{ $label }}</div>
        @if(!empty($hint))
            <div class="text-xs {{ $c['text'] }} mt-2 font-medium">{{ $hint }}</div>
        @endif
    </div>
</div>
