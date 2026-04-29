@extends('layouts.admin')

@section('titulo', 'Dashboard - Yeled Admin')

@php
    use Illuminate\Support\Carbon;
    $serieLabels = $checkinsSerie->pluck('mes')->map(fn($m) => Carbon::createFromFormat('Y-m', $m)->translatedFormat('M/y'))->values();
    $serieValues = $checkinsSerie->pluck('total')->values();
    $classeLabels = $criancasPorClasse->pluck('nome');
    $classeValues = $criancasPorClasse->pluck('total');
@endphp

<div x-data="{ dark: localStorage.getItem('yeled-dark') === '1' }"
     x-init="$watch('dark', v => { localStorage.setItem('yeled-dark', v ? '1' : '0'); document.documentElement.classList.toggle('dark', v); }); document.documentElement.classList.toggle('dark', dark)"
     class="min-h-screen bg-slate-50 dark:bg-slate-900 transition-colors">

    {{-- TopBar do dashboard --}}
    <div class="px-6 pt-24 pb-6">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h1 class="text-2xl font-bold text-slate-800 dark:text-white">Painel Analítico</h1>
                <p class="text-sm text-slate-500 dark:text-slate-400">Visão geral do departamento infantil</p>
            </div>
            <button @click="dark = !dark"
                class="flex items-center gap-2 px-4 py-2 rounded-xl bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-200 shadow-sm hover:shadow-md transition border border-slate-200 dark:border-slate-700">
                <ion-icon x-show="!dark" name="moon-outline" class="text-lg"></ion-icon>
                <ion-icon x-show="dark" name="sunny-outline" class="text-lg"></ion-icon>
                <span class="text-sm font-medium" x-text="dark ? 'Modo Claro' : 'Modo Escuro'"></span>
            </button>
        </div>

        {{-- KPIs --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5">
            @include('admin.dashboard.partials.kpi', ['icon' => 'happy-outline', 'label' => 'Crianças cadastradas', 'value' => $totalCriancas, 'color' => 'indigo', 'hint' => $cadastrosRecentes.' nos últimos 30 dias'])
            @include('admin.dashboard.partials.kpi', ['icon' => 'log-in-outline', 'label' => 'Check-ins do mês', 'value' => $checkinsMes, 'color' => 'emerald', 'hint' => $checkinsHoje.' hoje'])
            @include('admin.dashboard.partials.kpi', ['icon' => 'calendar-outline', 'label' => 'Eventos ativos', 'value' => $eventosAtivos, 'color' => 'amber', 'hint' => $totalInscricoes.' inscrições totais'])
            @include('admin.dashboard.partials.kpi', ['icon' => 'cash-outline', 'label' => 'Receita estimada', 'value' => 'R$ '.number_format((float)$receitaEstimada, 2, ',', '.'), 'color' => 'rose', 'hint' => $inscricoesMes.' inscrições no mês'])
        </div>

        {{-- Linha 2: Gráficos --}}
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-5 mt-6">
            <div class="lg:col-span-2 bg-white dark:bg-slate-800 rounded-2xl p-6 shadow-sm border border-slate-200 dark:border-slate-700">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="font-semibold text-slate-800 dark:text-white">Check-ins (últimos 6 meses)</h2>
                    <span class="text-xs text-slate-500 dark:text-slate-400">Tendência mensal</span>
                </div>
                <div id="chart-checkins"></div>
            </div>
            <div class="bg-white dark:bg-slate-800 rounded-2xl p-6 shadow-sm border border-slate-200 dark:border-slate-700">
                <h2 class="font-semibold text-slate-800 dark:text-white mb-4">Distribuição por sexo</h2>
                <div id="chart-sexo"></div>
                <div class="grid grid-cols-2 gap-3 mt-4 text-sm">
                    <div class="text-center p-3 rounded-xl bg-blue-50 dark:bg-blue-900/30">
                        <div class="font-bold text-blue-600 dark:text-blue-300">{{ $criancasPorSexo['M'] ?? 0 }}</div>
                        <div class="text-slate-500 dark:text-slate-400 text-xs">Meninos</div>
                    </div>
                    <div class="text-center p-3 rounded-xl bg-pink-50 dark:bg-pink-900/30">
                        <div class="font-bold text-pink-600 dark:text-pink-300">{{ $criancasPorSexo['F'] ?? 0 }}</div>
                        <div class="text-slate-500 dark:text-slate-400 text-xs">Meninas</div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Linha 3: Classes + Escalas --}}
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-5 mt-6">
            <div class="bg-white dark:bg-slate-800 rounded-2xl p-6 shadow-sm border border-slate-200 dark:border-slate-700">
                <h2 class="font-semibold text-slate-800 dark:text-white mb-4">Crianças por classe</h2>
                <div id="chart-classes"></div>
            </div>

            <div class="bg-white dark:bg-slate-800 rounded-2xl p-6 shadow-sm border border-slate-200 dark:border-slate-700">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="font-semibold text-slate-800 dark:text-white">Equipe</h2>
                    <span class="text-xs text-slate-500 dark:text-slate-400">{{ $escalasMes }} escalas no mês</span>
                </div>
                <div class="grid grid-cols-3 gap-3 mb-4">
                    <div class="p-4 rounded-xl bg-violet-50 dark:bg-violet-900/30 text-center">
                        <div class="text-2xl font-bold text-violet-600 dark:text-violet-300">{{ $totalProfessores }}</div>
                        <div class="text-xs text-slate-500 dark:text-slate-400 mt-1">Professores</div>
                    </div>
                    <div class="p-4 rounded-xl bg-amber-50 dark:bg-amber-900/30 text-center">
                        <div class="text-2xl font-bold text-amber-600 dark:text-amber-300">{{ $totalCoordenadores }}</div>
                        <div class="text-xs text-slate-500 dark:text-slate-400 mt-1">Coordenadores</div>
                    </div>
                    <div class="p-4 rounded-xl bg-emerald-50 dark:bg-emerald-900/30 text-center">
                        <div class="text-2xl font-bold text-emerald-600 dark:text-emerald-300">{{ $totalIgrejas }}</div>
                        <div class="text-xs text-slate-500 dark:text-slate-400 mt-1">Igrejas ativas</div>
                    </div>
                </div>
                <h3 class="text-xs font-bold uppercase text-slate-500 dark:text-slate-400 mb-2">Status das escalas</h3>
                <div class="space-y-2">
                    @forelse($escalasPorStatus as $status => $total)
                        <div class="flex items-center justify-between p-2 rounded-lg bg-slate-50 dark:bg-slate-700/50">
                            <span class="text-sm text-slate-700 dark:text-slate-200 capitalize">{{ $status ?: 'sem status' }}</span>
                            <span class="font-bold text-slate-800 dark:text-white">{{ $total }}</span>
                        </div>
                    @empty
                        <p class="text-sm text-slate-400">Nenhuma escala neste mês.</p>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- Linha 4: Tabelas --}}
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-5 mt-6">
            @include('admin.dashboard.partials.proximos_eventos', ['eventos' => $proximosEventos])
            @include('admin.dashboard.partials.proximas_escalas', ['escalas' => $proximasEscalas])
            @include('admin.dashboard.partials.contatos_recentes', ['contatos' => $ultimosContatos, 'naoLidos' => $contatosNaoLidos])
        </div>

        {{-- Linha 5: Resumo de famílias --}}
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-5 mt-6">
            @include('admin.dashboard.partials.kpi', ['icon' => 'woman-outline', 'label' => 'Mães cadastradas', 'value' => $totalMaes, 'color' => 'pink', 'hint' => ''])
            @include('admin.dashboard.partials.kpi', ['icon' => 'man-outline', 'label' => 'Pais cadastrados', 'value' => $totalPais, 'color' => 'sky', 'hint' => ''])
            @include('admin.dashboard.partials.kpi', ['icon' => 'school-outline', 'label' => 'Classes ativas', 'value' => $totalClasses, 'color' => 'violet', 'hint' => ''])
        </div>
    </div>
</div>

{{-- ApexCharts via CDN --}}
<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
<script>
    (function () {
        const isDark = () => document.documentElement.classList.contains('dark');
        const palette = ['#6366F1', '#10B981', '#F59E0B', '#EF4444', '#8B5CF6', '#06B6D4'];

        function commonOpts() {
            return {
                chart: { toolbar: { show: false }, foreColor: isDark() ? '#cbd5e1' : '#475569' },
                grid: { borderColor: isDark() ? '#334155' : '#e2e8f0', strokeDashArray: 4 },
                tooltip: { theme: isDark() ? 'dark' : 'light' },
            };
        }

        // Linha — check-ins
        new ApexCharts(document.querySelector('#chart-checkins'), {
            ...commonOpts(),
            chart: { ...commonOpts().chart, type: 'area', height: 300 },
            series: [{ name: 'Check-ins', data: @json($serieValues) }],
            xaxis: { categories: @json($serieLabels) },
            colors: ['#6366F1'],
            stroke: { curve: 'smooth', width: 3 },
            dataLabels: { enabled: false },
            fill: { type: 'gradient', gradient: { shadeIntensity: 1, opacityFrom: 0.4, opacityTo: 0.05 } },
        }).render();

        // Donut — sexo
        new ApexCharts(document.querySelector('#chart-sexo'), {
            ...commonOpts(),
            chart: { ...commonOpts().chart, type: 'donut', height: 220 },
            series: [{{ $criancasPorSexo['M'] ?? 0 }}, {{ $criancasPorSexo['F'] ?? 0 }}],
            labels: ['Meninos', 'Meninas'],
            colors: ['#3B82F6', '#EC4899'],
            legend: { position: 'bottom' },
        }).render();

        // Barras — classes
        new ApexCharts(document.querySelector('#chart-classes'), {
            ...commonOpts(),
            chart: { ...commonOpts().chart, type: 'bar', height: 320 },
            series: [{ name: 'Crianças', data: @json($classeValues) }],
            xaxis: { categories: @json($classeLabels) },
            colors: ['#10B981'],
            plotOptions: { bar: { borderRadius: 6, horizontal: true } },
            dataLabels: { enabled: true },
        }).render();
    })();
</script>
