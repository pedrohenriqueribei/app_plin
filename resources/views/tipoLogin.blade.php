@extends('perfil.layouts.base')

@section('titulo', 'Registrar')

@section('conteudo')

<div class="max-w-4xl mx-auto p-6 bg-white rounded-xl shadow-md mt-24 mb-3">

    <h1 class="text-2xl font-bold mb-4 text-center">Escolha um perfil para Logar</h1>

    <div class="flex justify-center items-center h-screen">
        <div class="container mx-auto">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <a href="{{ route('perfil.mae.login') }}">
                        <button class="w-full bg-yellow-400 text-white text-center rounded-lg p-6 md:p-10 hover:bg-yellow-500 hover:scale-105 transition duration-300 font-bold text-2xl font-[Poppins]">
                            Mãe
                        </button>
                    </a>
                </div>
                <div>
                    <a href="{{ route('perfil.pai.login') }}">
                        <button class="w-full bg-blue-500 text-white text-center rounded-lg p-6 md:p-10 hover:bg-blue-600 hover:scale-105 transition duration-300 font-bold text-2xl font-[Poppins]">
                            Pai
                        </button>
                    </a>
                </div>
                <div>
                    <a href="{{ route('perfil.professor.login') }}">
                        <button class="w-full bg-red-500 text-white text-center rounded-lg p-6 md:p-10 hover:bg-red-600 hover:scale-105 transition duration-300 font-bold text-2xl font-[Poppins]">
                            Professores
                        </button>
                    </a>
                </div>
                <div>
                    <a href="{{ route('perfil.coordenador.login') }}">
                        <button class="w-full bg-green-600 text-white text-center rounded-lg p-6 md:p-10 hover:bg-green-700 hover:scale-105 transition duration-300 font-bold text-2xl font-[Poppins]">
                            Coordenadores
                        </button>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection