{{--
    Cabeçalho padrão de páginas internas (lista/cadastro/edição).
    Uso:
        @include('_components.page-header', [
            'titulo' => 'Crianças',
            'subtitulo' => 'Gerencie cadastros do departamento infantil',
            'breadcrumbs' => [['Admin', url('/admin')], ['Crianças', null]],
            'acao' => ['label' => 'Nova criança', 'url' => url('/admin/criancas/create'), 'icon' => 'add-outline'],
        ])
--}}
@php
    $breadcrumbs = $breadcrumbs ?? [];
    $acao = $acao ?? null;
@endphp

<div class="mb-6 flex flex-col sm:flex-row sm:items-end sm:justify-between gap-3">
    <div>
        @if(count($breadcrumbs))
            <nav class="text-xs text-slate-500 dark:text-slate-400 mb-1 flex items-center gap-1">
                @foreach($breadcrumbs as $i => [$label, $url])
                    @if($url)
                        <a href="{{ $url }}" class="hover:text-indigo-500">{{ $label }}</a>
                    @else
                        <span class="text-slate-700 dark:text-slate-200 font-medium">{{ $label }}</span>
                    @endif
                    @if($i < count($breadcrumbs) - 1)
                        <ion-icon name="chevron-forward-outline"></ion-icon>
                    @endif
                @endforeach
            </nav>
        @endif
        <h2 class="text-2xl font-bold text-slate-800 dark:text-white">{{ $titulo }}</h2>
        @if(!empty($subtitulo))
            <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">{{ $subtitulo }}</p>
        @endif
    </div>

    @if($acao)
        <a href="{{ $acao['url'] }}"
           class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium shadow-sm transition">
            <ion-icon name="{{ $acao['icon'] ?? 'add-outline' }}" class="text-lg"></ion-icon>
            {{ $acao['label'] }}
        </a>
    @endif
</div>
