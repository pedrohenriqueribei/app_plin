<div>
    <!-- It is not the man who has too little, but the man who craves more, that is poor. - Seneca -->
</div>

@extends('perfil.layouts.base')

@section('titulo', 'Login de professor')

@section('conteudo')

<div class="max-w-4xl mx-auto p-6 bg-white rounded-xl shadow-md mt-24 mb-3">

    <h1 class="text-2xl font-bold mb-4 text-center">Login de professor</h1>

    <!-- CADASTRAR PROFESSOR  -->
    <div class="mb-4 text-right">
            <a href="{{ route('perfil.professor.registrar') }}"
        class="inline-block px-4 py-2 botao_alegre">
        <ion-icon name="add-circle-outline"></ion-icon>
            Registrar
        </a>
    </div>

    
    <div class="min-h-screen flex items-center justify-center bg-white">
        <div class="bg-white shadow-md rounded px-8 pt-6 pb-8 m-4 w-full max-w-md">
            <form method="POST" action="{{ route('perfil.professor.login.submit') }}" class="m-4">
                @csrf
                <!-- Email -->
                <div class="mb-8">
                    <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
                    <input type="email" name="email" id="email" value="{{ old('email') }}" autofocus
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500"/>              
                </div>

                <!-- Senha -->
                <div class="mb-8">
                    <label for="password" class="block text-sm font-medium text-gray-700">Senha</label>
                    <input type="password" name="password" id="password"
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500"/>              
                </div>
                @if ($errors->any())
                    <div class="mb-4 text-red-600">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li class="text-1xl">{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <!--BOTÃO LOGAR -->
                <div class="mt-6 text-center">
                    <button type="submit"
                            class="px-4 py-2 botao_alegre">
                        Entrar
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection