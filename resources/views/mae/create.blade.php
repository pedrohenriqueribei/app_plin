@extends('layouts.simples')

@section('titulo', 'Cadastrar Mãe')

@section('conteudo')

<div class="max-w-3xl mx-auto mt-8 bg-white p-6 rounded shadow">
    <h2 class="text-3xl font-bold mb-4 text-center text-cyan-700 font-[Poppins]">Cadastro de Nova Mãe</h2>

    <form action="{{ route('mae.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

            <!-- Nome -->
            <div class="mb-8">
                <label for="nome" class="block font-medium text-sm text-gray-700">Nome</label>
                <input type="text" name="nome" id="nome" value="{{ old('nome') }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500" >
                <span class="text-yellow-600 text-1xl">{{ $errors->has('nome') ? $errors->first('nome') : '' }}</span>
            </div>

            <!-- Foto -->
            <div class="mb-4">
                <label for="foto" class="block text-sm font-medium text-gray-700">Foto</label>
                <input type="file" name="foto" id="foto" accept="image/*" 
                       class="mt-1 block w-full text-sm text-gray-700 border border-gray-300 rounded-md shadow-sm focus:ring focus:ring-indigo-500">
            </div>

            <!-- CPF -->
            <div>
                <label for="cpf" class="block font-medium text-sm text-gray-700">CPF</label>
                <input type="text" name="cpf" id="cpf" value="{{ old('cpf') }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500" >
                <span class="text-yellow-600">{{ $errors->has('cpf') ? $errors->first('cpf') : '' }}</span>
            </div>

            <!-- Telefone -->
            <div>
                <label for="telefone" class="block font-medium text-sm text-gray-700">Telefone</label>
                <input type="text" name="telefone" id="telefone" value="{{ old('telefone') }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500" >
                <span class="text-yellow-600">{{ $errors->has('telefone') ? $errors->first('telefone') : '' }}</span>
            </div>

            <!-- Email -->
            <div>
                <label for="email" class="block font-medium text-sm text-gray-700">Email</label>
                <input type="email" name="email" id="email" value="{{ old('email') }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                <span class="text-yellow-600">{{ $errors->has('email') ? $errors->first('email') : '' }}</span>
            </div>

            <!-- Data de Nascimento -->
            <div>
                <label for="data_nasc" class="block font-medium text-sm text-gray-700">Data de Nascimento</label>
                <input type="date" name="data_nasc" id="data_nasc"  value="{{ old('data_nasc') }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                <span class="text-yellow-600">{{ $errors->has('data_nasc') ? $errors->first('cpf') : '' }}</span>
            </div>

            <!-- Estado Civil -->
            <div>
                <label for="estado_civil" class="block font-medium text-sm text-gray-700">Estado Civil</label>
                <select name="estado_civil" id="estado_civil" value="{{ old('estado_civil') }}" class="form-select  mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                    <option value="" disabled>Selecione</option>
                    <option value="solteira">Solteira</option>
                    <option value="casada">Casada</option>
                    <option value="divorciada">Divorciada</option>
                    <option value="viuva">Viúva</option>
                    <option value="uniao_estavel">União Estavel</option>
                </select>
                <span class="text-yellow-600">{{ $errors->has('estado_civil') ? $errors->first('estado_civil') : '' }}</span>
            </div>

            <!-- Membro -->
            <div>
                <label class="block font-medium text-sm text-gray-700">É Membro?</label>
                <select name="membro" class="form-select mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500" value="{{ old('membro') }}">
                    <option value="0">Não, sou visitante nesta igreja</option>
                    <option value="1">Sim, sou membro nesta igreja</option>
                </select>
                <span class="text-yellow-600">{{ $errors->has('membro') ? $errors->first('membro') : '' }}</span>
            </div>

            <!-- Batizada -->
            <div>
                <label class="block font-medium text-sm text-gray-700">Batizada?</label>
                <select name="batizada" class="form-select mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500" value="{{ old('batizada') }}">
                    <option value="1">Sim, sou batizada nas águas</option>
                    <option value="0">Não sou batizada nas águas</option>
                </select>
                <span class="text-yellow-600">{{ $errors->has('batizada') ? $errors->first('batizada') : '' }}</span>
            </div>

            <!-- Obreira -->
            <div>
                <label class="block font-medium text-sm text-gray-700">É Obreira?</label>
                <select name="obreira" class="form-select mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500"  value="{{ old('obreira') }}">
                    <option selected value="0">Não</option>
                    <option value="1">Sim</option>
                </select>
                <span class="text-yellow-600">{{ $errors->has('obreira') ? $errors->first('obreira') : '' }}</span>
            </div>

            <!-- Líder -->
            <div>
                <label class="block font-medium text-sm text-gray-700">É Líder?</label>
                <select name="lider" class="form-select mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500" value="{{ old('lider') }}">
                    <option selected value="0">Não</option>
                    <option value="1">Sim</option>
                </select>
                <span class="text-yellow-600">{{ $errors->has('lider') ? $errors->first('lider') : '' }}</span>
            </div>

            <!-- Membro Desde -->
            <div class="">
                <label for="membro_at" class="block font-medium text-sm text-gray-700">Membro desde</label>
                <input type="date" name="membro_at" id="membro_at" value="{{ old('membro_at') }}" class="form-input mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500" placeholder="Ex: 2020">
                <span class="text-yellow-600">{{ $errors->has('membro_at') ? $errors->first('membro_at') : '' }}</span>
            </div>
        </div>

        <div class="mt-6 flex justify-center">
            <button type="submit" class="bg-yellow-300 text-white text-sm font-medium font-[Poppins] hover:bg-red-500 duration-200 px-4 py-2 rounded">
                Cadastrar
            </button>
        </div>
    </form>
</div>
@endsection


