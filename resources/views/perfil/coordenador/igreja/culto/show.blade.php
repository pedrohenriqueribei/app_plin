@extends('perfil.layouts.base')

@section('titulo', 'Culto')

@section('conteudo')

<!--Main-->
<main class="max-w-3xl mx-auto mt-24 bg-white p-6 rounded shadow ">

    @component('msg_feedback_session')
    @endcomponent

    <h2 class="text-3xl font-bold mb-4 text-center text-cyan-700 font-[Poppins]">Culto {{ $culto->nome }} </h2>

</main>

@endsection
