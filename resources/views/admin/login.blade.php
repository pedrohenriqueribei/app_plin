<div>
    <!-- The whole future lies in uncertainty: live immediately. - Seneca -->
</div>

@extends('layouts.simples')

@section('titulo', 'Login de admin')


@section('conteudo')

<div class="min-h-screen flex items-center justify-center px-4 py-12 bg-blue-50">
    <div class="max-w-md w-full space-y-8 bg-white p-10 rounded-2xl shadow-xl border border-blue-100">
        
        <div class="text-center">
            <div class="mx-auto  bg-white rounded-full flex items-center justify-center mb-4">
                <img class="h-14 md:h-24 w-auto transition-transform group-hover:scale-105" src="{{ asset('images/logo_Yeled.png') }}" alt="Logo Yeled">
            </div>
            <h2 class="text-3xl font-extrabold text-blue-900 font-[Poppins]">
                Bem-vindo
            </h2>
            <p class="mt-2 text-sm text-gray-500">
                Acesse sua conta para configurações globais do sistema.
            </p>
        </div>

        <form method="POST" action="{{ route('admin.login.submit') }}" class="mt-8 space-y-6">
            @csrf
            
            <div class="rounded-md shadow-sm space-y-4">
                <div>
                    <label for="email" class="block text-sm font-semibold text-gray-700 ml-1">Email</label>
                    <div class="relative mt-1">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <ion-icon name="mail" class="text-gray-400"></ion-icon>
                        </div>
                        <input type="email" name="email" id="email" value="{{ old('email') }}" required autofocus
                            class="appearance-none relative block w-full px-10 py-3 border border-gray-300 placeholder-gray-500 text-gray-900 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 focus:z-10 sm:text-sm transition-all"
                            placeholder="seu@email.com">
                    </div>
                </div>

                <div>
                    <label for="password" class="block text-sm font-semibold text-gray-700 ml-1">Senha</label>
                    <div class="relative mt-1">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <ion-icon name="lock" class="text-gray-400"></ion-icon>
                        </div>
                        <input type="password" name="password" id="password" required
                            class="appearance-none relative block w-full px-10 py-3 border border-gray-300 placeholder-gray-500 text-gray-900 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 focus:z-10 sm:text-sm transition-all"
                            placeholder="••••••••">
                    </div>
                </div>
            </div>

            @if ($errors->any())
                <div class="p-3 rounded-lg bg-red-50 border border-red-100">
                    @foreach ($errors->all() as $error)
                        <div class="flex items-center gap-2 text-red-600 text-sm">
                            <ion-icon name="alert-circle"></ion-icon>
                            <span>{{ $error }}</span>
                        </div>
                    @endforeach
                </div>
            @endif

            <div>
                <button type="submit"
                    class="group relative w-full flex justify-center py-3 px-4 border border-transparent text-sm font-bold rounded-lg text-white bg-blue-400 hover:bg-blue-400 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-all shadow-lg shadow-blue-200">
                    <span class="absolute left-0 inset-y-0 flex items-center pl-3">
                        <ion-icon name="log-in-outline" class="text-blue-300 group-hover:text-blue-200 transition-colors"></ion-icon>
                    </span>
                    ENTRAR NA PLATAFORMA
                </button>
            </div>
        </form>
    </div>
</div>

@endsection