@extends('perfil.layouts.base')

@section('titulo', 'Login - Professor')

@section('conteudo')

<div class="min-h-screen flex items-center justify-center px-4 py-12 bg-purple-50">
    <div class="max-w-md w-full space-y-8 bg-white p-10 rounded-2xl shadow-xl border border-purple-100">
        
        <div class="text-center">
            <div class="mx-auto  bg-white rounded-full flex items-center justify-center mb-4">
                <img class="h-14 md:h-24 w-auto transition-transform group-hover:scale-105" src="{{ asset('images/logo_Yeled.png') }}" alt="Logo Yeled">
            </div>
            <h2 class="text-3xl font-extrabold text-purple-900 font-[Poppins]">
                Bem-vindo, professor
            </h2>
            <p class="mt-2 text-sm text-gray-500">
                Acesse sua conta para cuidar do check-in
            </p>
        </div>

        <form method="POST" action="{{ route('perfil.professor.login.submit') }}" class="mt-8 space-y-6">
            @csrf
            
            <div class="rounded-md shadow-sm space-y-4">
                <div>
                    <label for="email" class="block text-sm font-semibold text-gray-700 ml-1">Email</label>
                    <div class="relative mt-1">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <ion-icon name="mail" class="text-gray-400"></ion-icon>
                        </div>
                        <input type="email" name="email" id="email" value="{{ old('email') }}" required autofocus
                            class="appearance-none relative block w-full px-10 py-3 border border-gray-300 placeholder-gray-500 text-gray-900 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-purple-500 focus:z-10 sm:text-sm transition-all"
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
                            class="appearance-none relative block w-full px-10 py-3 border border-gray-300 placeholder-gray-500 text-gray-900 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-purple-500 focus:z-10 sm:text-sm transition-all"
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
                    class="group relative w-full flex justify-center py-3 px-4 border border-transparent text-sm font-bold rounded-lg text-white bg-purple-400 hover:bg-purple-400 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-purple-500 transition-all shadow-lg shadow-purple-200">
                    <span class="absolute left-0 inset-y-0 flex items-center pl-3">
                        <ion-icon name="log-in" class="text-7xl text-purple-300 group-hover:text-purple-200 transition-colors"></ion-icon>
                    </span>
                    ENTRAR NA PLATAFORMA
                </button>
            </div>
        </form>

        <div class="mt-6">
            <div class="relative">
                <div class="absolute inset-0 flex items-center"><div class="w-full border-t border-gray-200"></div></div>
                <div class="relative flex justify-center text-sm"><span class="px-2 bg-white text-gray-400 font-medium tracking-tight">Ainda não tem conta?</span></div>
            </div>
            
            {{--
            <div class="mt-6">
                <a href="{{ route('perfil.professor.registrar') }}"
                    class="w-full flex justify-center py-3 px-4 border-2 border-purple-400 rounded-lg text-sm font-bold text-purple-400 bg-white hover:bg-purple-50 transition-colors">
                    CRIAR NOVA CONTA
                </a>
            </div>
            --}}
        </div>
    </div>
</div>

@endsection