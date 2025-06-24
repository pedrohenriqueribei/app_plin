@extends('perfil.layouts.base')

@section('titulo', 'Coordenador alterar senha')

@section('conteudo')

<div class="max-w-3xl mx-auto mt-24 bg-white p-6 rounded shadow ">

    @component('msg_feedback_session')
    @endcomponent
    
    <h1 class="titulo-1"> Atualizar senha </h1>


    <form action="{{ route('perfil.coordenador.update.password' , ['coordenador' => $coordenador]) }}" method="POST" enctype="multipart/form-data" class="mt-28">
        @csrf
        @method('PATCH')

        <!-- Senha -->
        <fieldset class="w-full col-span-2 md:col-span-3 p-4 border rounded-md">
            <legend class="text-lg font-semibold mb-2">Definir nova senha</legend>
        
            <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                <!-- SENHA -->
                <div>
                    <label for="password" class="block font-medium text-sm text-gray-700">Senha</label>
                    <input type="password" name="password" id="password" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500"
                    autocomplete="new-password">

                    @error('password')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- CONFIRMAÇÃO DE SENHA-->
                <div>
                    <label for="password_confirmation" class="block font-medium text-sm text-gray-700">Confirmar Senha</label>
                    <input type="password" name="password_confirmation" id="password_confirmation" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500"
                    autocomplete="new-password">

                    @error('password_confirmation')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </fieldset>

        <div class="mt-6 flex justify-center">
            <button type="submit" class="bg-yellow-300 text-white text-sm font-medium font-[Poppins] hover:bg-red-500 duration-200 px-4 py-2 rounded botao_alegre">
                Atualizar
            </button>
            
        </div>
        <div class="mt-6 flex gap-4">
            <a href="{{ route('perfil.coordenador.show', ['coordenador' => $coordenador]) }}" class="bg-green-400 text-black p-3 rounded hover:bg-green-500 duration-200 px-4 py-2  ">Voltar</a>
        </div>
    </form>
</div>

@endsection