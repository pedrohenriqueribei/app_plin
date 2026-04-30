{{--
    EXEMPLO de view migrada para o padrão TailAdmin.
    Copie esta estrutura para suas views existentes:
        - admin/criancas/index.blade.php
        - admin/eventos/index.blade.php
        - admin/escalas/index.blade.php
        - admin/professores/index.blade.php
        - admin/maes/index.blade.php  ...etc.

    O segredo é:
        1) @extends('layouts.admin')   ← traz a sidebar via _components.menu automaticamente
        2) @section('content') ... @endsection
        3) Use as classes Tailwind dark: para acompanhar o tema
--}}
@extends('layouts.admin')

@section('titulo', 'Crianças - Yeled Admin')
@section('page-title', 'Crianças')
@section('page-subtitle', 'Cadastros do departamento infantil')

@section('content')
    @include('_components.page-header', [
        'titulo'    => 'Lista de crianças',
        'subtitulo' => 'Gerencie todos os cadastros',
        'breadcrumbs' => [
            ['Admin',    url('/admin')],
            ['Crianças', null],
        ],
        'acao' => [
            'label' => 'Nova criança',
            'url'   => url('/admin/criancas/create'),
            'icon'  => 'add-outline',
        ],
    ])

    {{-- Filtros --}}
    <div class="bg-white dark:bg-slate-800 rounded-2xl p-4 shadow-sm border border-slate-200 dark:border-slate-700 mb-5">
        <form method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-3">
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Buscar nome..."
                   class="px-3 py-2 rounded-lg bg-slate-50 dark:bg-slate-700 border border-slate-200 dark:border-slate-600 text-sm text-slate-700 dark:text-slate-100 focus:ring-2 focus:ring-indigo-500 focus:outline-none">
            <select name="classe_id" class="px-3 py-2 rounded-lg bg-slate-50 dark:bg-slate-700 border border-slate-200 dark:border-slate-600 text-sm">
                <option value="">Todas as classes</option>
                {{-- @foreach($classes as $c) <option ...>{{ $c->nome }}</option> @endforeach --}}
            </select>
            <select name="sexo" class="px-3 py-2 rounded-lg bg-slate-50 dark:bg-slate-700 border border-slate-200 dark:border-slate-600 text-sm">
                <option value="">Sexo (todos)</option>
                <option value="M" @selected(request('sexo')==='M')>Masculino</option>
                <option value="F" @selected(request('sexo')==='F')>Feminino</option>
            </select>
            <button type="submit" class="px-4 py-2 rounded-lg bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium">
                <ion-icon name="search-outline" class="align-middle"></ion-icon> Filtrar
            </button>
        </form>
    </div>

    {{-- Tabela --}}
    <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-sm border border-slate-200 dark:border-slate-700 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-slate-50 dark:bg-slate-700/50 text-slate-600 dark:text-slate-300 text-xs uppercase tracking-wider">
                    <tr>
                        <th class="px-4 py-3 text-left">Nome</th>
                        <th class="px-4 py-3 text-left">Classe</th>
                        <th class="px-4 py-3 text-left">Idade</th>
                        <th class="px-4 py-3 text-left">Responsável</th>
                        <th class="px-4 py-3 text-right">Ações</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 dark:divide-slate-700">
                    {{-- @forelse($criancas as $c) --}}
                    <tr class="hover:bg-slate-50 dark:hover:bg-slate-700/30">
                        <td class="px-4 py-3 font-medium text-slate-800 dark:text-white">Exemplo Criança</td>
                        <td class="px-4 py-3"><span class="inline-flex px-2 py-0.5 rounded-full text-xs bg-indigo-100 dark:bg-indigo-900/40 text-indigo-700 dark:text-indigo-300">Infantil</span></td>
                        <td class="px-4 py-3">5 anos</td>
                        <td class="px-4 py-3 text-slate-500 dark:text-slate-400">Maria Silva</td>
                        <td class="px-4 py-3 text-right">
                            <a href="#" class="text-indigo-600 dark:text-indigo-400 hover:underline">Editar</a>
                        </td>
                    </tr>
                    {{-- @empty
                        <tr><td colspan="5" class="px-4 py-12 text-center text-slate-400">Nenhum registro encontrado.</td></tr>
                    @endforelse --}}
                </tbody>
            </table>
        </div>

        {{-- Paginação --}}
        {{-- <div class="px-4 py-3 border-t border-slate-200 dark:border-slate-700">{{ $criancas->links() }}</div> --}}
    </div>
@endsection
