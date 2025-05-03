@extends('layouts.simples')

@section('titulo', 'Vincular')

@section('conteudo')

@if(session()->has('success'))
    <div class="bg-green-100 text-green-800 border border-green-400 p-4 rounded-md">
        {{ session('success') }}
    </div>
@endif

<div class="max-w-4xl mx-auto p-6 bg-white rounded-xl shadow-md mt-24 mb-3">

    <h1 class="text-2xl font-bold mb-4 text-center">Vincular {{ $crianca->nome }} </h1>

    <form action="{{ route('vincular-filhos.update', $crianca->id) }}" method="POST" class="space-y-6">
        @csrf
        @method('PATCH')
        <!-- Campo para selecionar a mãe -->
        <div>
            <label for="mae_id" class="block text-sm font-medium text-gray-700">Mãe</label>
            <select name="mae_id" id="mae_id" 
                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                <option value="">Selecione a mãe</option>

                @foreach($maes as $mae)
                    <option value="{{ $mae->id }}" {{ old('mae_id', $crianca->mae_id) == $mae->id ? 'selected' : '' }}>
                        {{ $mae->nome }}
                    </option>
                @endforeach
            </select>

            @error('mae_id')
                <span class="text-red-500 text-sm">{{ $message }}</span>
            @enderror
        </div>

        <!-- Campo para selecionar o pai -->
        <div>
            <label for="pai_id" class="block text-sm font-medium text-gray-700">Pai</label>
            <select name="pai_id" id="pai_id" 
                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                <option value="">Selecione o pai</option>

                @foreach($pais as $pai)
                    <option value="{{ $pai->id }}" {{ old('pai_id', $crianca->pai_id) == $pai->id ? 'selected' : '' }}>
                        {{ $pai->nome }}
                    </option>
                @endforeach
            </select>

            @error('mae_id')
                <span class="text-red-500 text-sm">{{ $message }}</span>
            @enderror
        </div>

        <!-- Botão de submit -->
        <div>
            <button type="submit"
                    class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 botao_alegre">
                Vincular
            </button>
        </div>
    </form>

</div>

@endsection