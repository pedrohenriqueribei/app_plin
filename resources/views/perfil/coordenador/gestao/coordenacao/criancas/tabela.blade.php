@extends('perfil.layouts.base')

@section('conteudo')
<div class="container">
    <h2 class="mb-4">Lista de Crianças</h2>

    <p>{{ $coordenador->nome }}</p>
    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>Nome</th>
            </tr>
        </thead>
        <tbody>
            @foreach($criancas as $crianca)
                <tr>
                    <td>{{ $crianca->nome }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection