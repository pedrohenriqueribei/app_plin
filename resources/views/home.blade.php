@extends('perfil.layouts.base')

@vite(['resources/css/inicial/styles.css', 'resources/css/inicial/all.css', 'resources/js/main.js'])

@section('titulo', 'Inicial')

@section('conteudo')

@if(session()->has('success'))
    <div class="bg-green-100 text-green-800 border border-green-400 p-4 rounded-md">
        {{ session('success') }}
    </div>
@endif

<div class="max-w-4xl mx-auto p-6 bg-white rounded-xl shadow-md mt-24 mb-3">

    <h1 class="text-2xl font-bold mb-4 text-center">Página Inicial</h1>

    <div class="text-right">
        <button class="bg-cyan-400 text-white font-[Poppins] duration-500 px-6 py-2 mx-4 hover:bg-cyan-500 rounded">
            <a href="{{ route('tipoLogin') }}">
                Login
            </a>
        </button>
        <button class="bg-cyan-400 text-white font-[Poppins] duration-500 px-6 py-2 mx-4 hover:bg-cyan-500 rounded">
            <a href="{{ route('registrar') }}">
                Registrar
            </a>
        </button>
    </div>
</div>

<main class="bg-white-300 flex-1 p-3 overflow-hidden">

    <div class="flex flex-col">

        <div class="flex flex-1 flex-col md:flex-row lg:flex-row mx-2">
            <div class="shadow-lg bg-red-vibrant border-l-8 hover:bg-red-vibrant-dark border-red-vibrant-dark mb-2 p-2 md:w-1/4 mx-2">
                <div class="p-4 flex flex-col">
                    <a href="#" class="no-underline text-white text-2xl">
                        {{ $igrejas_count }}
                    </a>
                    <a href="#" class="no-underline text-white text-lg">
                        Total Igrejas
                    </a>
                </div>
            </div>

            <div class="shadow bg-info border-l-8 hover:bg-info-dark border-info-dark mb-2 p-2 md:w-1/4 mx-2">
                <div class="p-4 flex flex-col">
                    <a href="#" class="no-underline text-white text-2xl">
                        {{ $criancas_count }}
                    </a>
                    <a href="#" class="no-underline text-white text-lg">
                        Total Crianças
                    </a>
                </div>
            </div>

            <div class="shadow bg-warning border-l-8 hover:bg-warning-dark border-warning-dark mb-2 p-2 md:w-1/4 mx-2">
                <div class="p-4 flex flex-col">
                    <a href="#" class="no-underline text-white text-2xl">
                        {{ $maes_count }}
                    </a>
                    <a href="#" class="no-underline text-white text-lg">
                        Total Mães
                    </a>
                </div>
            </div>

            <div class="shadow bg-success border-l-8 hover:bg-success-dark border-success-dark mb-2 p-2 md:w-1/4 mx-2">
                <div class="p-4 flex flex-col">
                    <a href="#" class="no-underline text-white text-2xl">
                        {{ $pais_count }}
                    </a>
                    <a href="#" class="no-underline text-white text-lg">
                        Total Pais
                    </a>
                </div>
            </div>
        </div>
    </div>
</main>


@endsection