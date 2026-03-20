
@extends('layouts.app')

@section('content')
<div class="p-6">
    <h1 class="text-2xl font-bold mb-4">Reuniões</h1>

    <a href="{{ route('perfil.coordenador.reunioes.create') }}"
       class="bg-blue-600 text-white px-4 py-2 rounded">
        Nova Reunião
    </a>

    <div class="mt-6 bg-white shadow rounded">
        <table class="w-full">
            <thead class="bg-gray-100">
                <tr>
                    <th class="p-3 text-left">Título</th>
                    <th>Data</th>
                    <th>Status</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @foreach($reunioes as $reuniao)
                <tr class="border-t">
                    <td class="p-3">{{ $reuniao->titulo }}</td>
                    <td>{{ $reuniao->data_formatada }}</td>
                    <td>
                        @include('perfil.coordenador.igreja.reuniao._componentes.reuniao-status-badge', ['status' => $reuniao->status])
                    </td>
                    <td>
                        <a href="{{ route('perfil.coordenador.reunioes.show', $reuniao) }}"
                           class="text-blue-600">Ver</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection