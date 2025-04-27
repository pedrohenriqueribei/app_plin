<div class="grid grid-cols-1 md:grid-cols-2 gap-4">

    <!-- Nome -->
    <div class="mb-8">
        <label for="nome" class="block font-medium text-sm text-gray-700">Nome</label>
        <input type="text" name="nome" id="nome" value="{{ $coordenador->nome ?? old('nome') }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500" >
        <span class="text-yellow-600 text-1xl">{{ $errors->has('nome') ? $errors->first('nome') : '' }}</span>
    </div>

    <!-- Foto -->
    <div class="mb-4">
        <label for="foto" class="block text-sm font-medium text-gray-700">Foto</label>

        @if(isset($coordenador) && $coordenador->foto)
            <img src="{{ asset('storage/' . $coordenador->foto) }}" alt="Foto do coordenador atual" class="w-32 h-32 object-cover rounded-md mt-2">
        @endif

        <input type="file" name="foto" id="foto" accept="image/*"  value="{{ old('foto') }}"
               class="mt-1 block w-full text-sm text-gray-700 border border-gray-300 rounded-md shadow-sm focus:ring focus:ring-indigo-500">
        <span class="text-yellow-600">{{ $errors->has('foto') ? $errors->first('foto') : '' }}</span>
    </div>

    <!-- CPF -->
    <div>
        <label for="cpf" class="block font-medium text-sm text-gray-700">CPF</label>
        <input type="text" name="cpf" id="cpf" value="{{ $coordenador->cpf ?? old('cpf') }}" class="mt-1 block w-full rounded-md border-gray-400 shadow-sm focus:ring-indigo-500 focus:border-indigo-500 {{ isset($coordenador) ? 'bg-gray-200' : ''}}" {{ isset($coordenador) ? 'readonly' : '' }}>
        <span class="text-yellow-600">{{ $errors->has('cpf') ? $errors->first('cpf') : '' }}</span>
    </div>

    <!-- Telefone -->
    <div>
        <label for="telefone" class="block font-medium text-sm text-gray-700">Telefone</label>
        <input type="text" name="telefone" id="telefone" value="{{ $coordenador->telefone ?? old('telefone') }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500" >
        <span class="text-yellow-600">{{ $errors->has('telefone') ? $errors->first('telefone') : '' }}</span>
    </div>

    <!-- Email -->
    <div>
        <label for="email" class="block font-medium text-sm text-gray-700">Email</label>
        <input type="email" name="email" id="email" value="{{ $coordenador->email ?? old('email') }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
        <span class="text-yellow-600">{{ $errors->has('email') ? $errors->first('email') : '' }}</span>
    </div>

    <!-- Data de Nascimento -->
    <div>
        <label for="dt_nasc" class="block font-medium text-sm text-gray-700">Data de Nascimento</label>
        <input type="date" name="dt_nasc" id="dt_nasc"  value="{{ $coordenador->dt_nasc ?? old('dt_nasc') }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
        <span class="text-yellow-600">{{ $errors->has('dt_nasc') ? $errors->first('cpf') : '' }}</span>
    </div>

    <!-- Estado Civil -->
    <div>
        <label for="estado_civil" class="block font-medium text-sm text-gray-700">Estado Civil</label>
        <select name="estado_civil" id="estado_civil" class="form-select mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
            <option value="" disabled>Selecione</option>
    
            <option value="solteiro" {{ old('estado_civil', isset($coordenador) ? $coordenador->estado_civil : '') == 'solteiro' ? 'selected' : '' }}>Solteiro</option>
            <option value="casado" {{ old('estado_civil', isset($coordenador) ? $coordenador->estado_civil : '') == 'casado' ? 'selected' : '' }}>Casado</option>
            <option value="divorciado" {{ old('estado_civil', isset($coordenador) ? $coordenador->estado_civil : '') == 'divorciado' ? 'selected' : '' }}>Divorciado</option>
            <option value="viuvo" {{ old('estado_civil', isset($coordenador) ? $coordenador->estado_civil : '') == 'viuvo' ? 'selected' : '' }}>Viúvo</option>
            <option value="uniao_estavel" {{ old('estado_civil', isset($coordenador) ? $coordenador->estado_civil : '') == 'uniao_estavel' ? 'selected' : '' }}>União Estável</option>
        </select>
        <span class="text-yellow-600">{{ $errors->has('estado_civil') ? $errors->first('estado_civil') : '' }}</span>
    </div>
    
    <fieldset class="col-span-full p-4 border border-gray-300 rounded-md shadow-sm">
        <legend class="text-lg font-semibold text-gray-700 mb-4">Período no Ministério</legend>
    
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Data de Entrada -->
            <div>
                <label for="dt_entrada" class="block font-medium text-sm text-gray-700">Data de Entrada</label>
                <input
                    type="date"
                    name="dt_entrada"
                    id="dt_entrada"
                    value="{{ old('dt_entrada', $coordenador->dt_entrada ?? '') }}"
                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500"
                >
                @error('dt_entrada')
                    <span class="text-red-500 text-sm">{{ $message }}</span>
                @enderror
            </div>
    
            <!-- Data de Saída -->
            <div>
                <label for="dt_saida" class="block font-medium text-sm text-gray-700">Data de Saída</label>
                <input
                    type="date"
                    name="dt_saida"
                    id="dt_saida"
                    value="{{ old('dt_saida', $coordenador->dt_saida ?? '') }}"
                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500"
                >
                @error('dt_saida')
                    <span class="text-red-500 text-sm">{{ $message }}</span>
                @enderror
            </div>
        </div>
    </fieldset>
    
    
</div>