@extends('layouts.simples')

@section('titulo', 'Cadastrar Criança')

@section('conteudo')

<div class="max-w-4xl mx-auto p-6 bg-white rounded-xl shadow-md mb-2">
    <h2 class="text-2xl font-semibold mb-4 text-center">Cadastrar Criança</h2>

    <form action="{{ route('crianca.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <!-- Nome -->
            <div class="mb-8">
                <label for="nome" class="block text-sm font-medium text-gray-700">Nome</label>
                <input type="text" name="nome" id="nome" value="{{ old('nome') }}" 
                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500"/>
                <span class="text-yellow-600">{{ $errors->has('nome') ? $errors->first('nome') : '' }}</span>                
            </div>

            <!-- Foto -->
            <div class="mb-4">
                <label for="foto" class="block text-sm font-medium text-gray-700">Foto</label>
                <input type="file" name="foto" id="foto" accept="image/*" value="{{ old('foto') }}"
                       class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                <span class="text-yellow-600">{{ $errors->has('foto') ? $errors->first('foto') : '' }}</span> 
            </div>

            <!-- Data de Nascimento -->
            <div>
                <label for="data_nasc" class="block text-sm font-medium text-gray-700">Data de Nascimento</label>
                <input type="date" name="data_nasc" id="data_nasc" value="{{ old('data_nasc') }}" 
                       class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                <span class="text-yellow-600">{{ $errors->has('data_nasc') ? $errors->first('data_nasc') : '' }}</span>
            </div>

            <!-- Sexo -->
            <div>
                <label for="sexo" class="block text-sm font-medium text-gray-700">Sexo</label>
                <select name="sexo" id="sexo" 
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                    <option value="">Selecione</option>
                    <option value="F" {{ old('sexo') == 'F' ? 'selected' : '' }}>Feminino</option>
                    <option value="M" {{ old('sexo') == 'M' ? 'selected' : '' }}>Masculino</option>
                </select>
                <span class="text-yellow-600 decoration-solid">{{ $errors->has('sexo') ? $errors->first('sexo') : '' }}</span>
            </div>

            <!-- Membro -->
            <div>
                <label for="membro" class="block text-sm font-medium text-gray-700">É Membro?</label>
                <select name="membro" id="membro"
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                    <option value="">Selecione</option>
                    <option value="1" {{ old('membro') == '1' ? 'selected' : '' }}>Sim, sou membro da igreja</option>
                    <option value="0" {{ old('membro') == '0' ? 'selected' : '' }}>Não, sou um(a) visitante</option>
                </select>
            </div>

            <!-- Alergias -->
            <div class="md:col-span-2">
                <label for="alergias" class="block text-sm font-medium text-gray-700">Alergias</label>
                <textarea name="alergias" id="alergias" rows="2"
                          class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500">{{ old('alergias') }}</textarea>
            </div>

            <!-- Restrição Alimentar -->
            <div class="md:col-span-2">
                <label for="restricao_alimentar" class="block text-sm font-medium text-gray-700">Restrição Alimentar</label>
                <textarea name="restricao_alimentar" id="restricao_alimentar" rows="2"
                          class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500">{{ old('restricao_alimentar') }}</textarea>
            </div>

            <!-- PNE -->
            <div>
                <label for="pne" class="block text-sm font-medium text-gray-700">Possui Necessidades Especiais (PNE)?</label>
                <select name="pne" id="pne"
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                    <option value="">Selecione</option>
                    <option value="0" {{ old('pne') == '0' ? 'selected' : '' }}>Não</option>
                    <option value="1" {{ old('pne') == '1' ? 'selected' : '' }}>Sim</option>
                    
                </select>
                <span class="text-yellow-600 decoration-solid">{{ $errors->has('pne') ? $errors->first('pne') : '' }}</span>
            </div>

            <!-- Medicamentos -->
            <div class="md:col-span-2">
                <label for="medicamentos" class="block text-sm font-medium text-gray-700">Medicamentos</label>
                <textarea name="medicamentos" id="medicamentos" rows="2"
                          class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500">{{ old('medicamentos') }}</textarea>
            </div>
        </div>

        <div class="mt-6 text-center">
            <button type="submit"
                    class="px-4 py-2 bg-cyan-400 text-white rounded-md hover:bg-cyan-700 duration-500">
                Cadastrar
            </button>
        </div>
    </form>
</div>

@endsection