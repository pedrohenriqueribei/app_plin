<div>
    <!-- We must ship. - Taylor Otwell -->
</div>


@extends('perfil.layouts.base')

@vite(['resources/css/inicial/styles.css', 'resources/css/inicial/all.css', 'resources/js/main.js'])

@section('titulo', 'Departamento de Mídia')

@section('conteudo')

<main class="bg-white-300 flex-1 p-3 overflow-hidden mt-20">

    @component('msg_feedback_session')
    @endcomponent


    <h1 class="titulo-1">Departamento de Infantil</h1>

    <br>

    <h2 class=" text-center text-5xl text-black font-bold">{{ $chamada->checkin->mae->nome ?? $chamada->checkin->pai->nome }}, favor comparecer a sala das Crianças: {{ $chamada->checkin->classe->nome }} </h2>



</main>


@endsection