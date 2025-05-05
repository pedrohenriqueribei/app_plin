<div class="grid grid-cols-1 md:grid-cols-2 gap-4">

    <!-- Nome -->
    <div class="mb-8 md:col-span-2">
        <label for="nome" class="block font-medium text-sm text-gray-700">Nome</label>
        <input type="text" name="nome" id="nome" value="{{ $igreja->nome ?? old('nome') }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500" >
        <span class="text-yellow-600 text-1xl">{{ $errors->has('nome') ? $errors->first('nome') : '' }}</span>
    </div>

    <!-- Logo -->
    <div class="mb-4">
        <label for="logo" class="block text-sm font-medium text-gray-700">Logo</label>

        @if(isset($igreja) && $igreja->logo)
            <img src="{{ asset('storage/' . $igreja->logo) }}" alt="Logo da igreja atual" class="w-32 h-32 object-cover rounded-md mt-2">
        @endif

        <div class="mt-2 rounded-md shadow-sm border border-gray-300 overflow-hidden">
            <input type="file" name="logo" id="logo" accept="image/*"  value="{{ old('logo') }}"
            class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
        </div>
        <span class="text-yellow-600">{{ $errors->has('logo') ? $errors->first('logo') : '' }}</span>
    </div>

    <!-- CNPJ -->
    <div>
        <label for="cnpj" class="block font-medium text-sm text-gray-700">CNPJ</label>
        <input type="text" name="cnpj" id="cnpj" value="{{ $igreja->cnpj ?? old('cnpj') }}" class="mt-1 block w-full rounded-md border-gray-400 shadow-sm focus:ring-indigo-500 focus:border-indigo-500 {{ isset($igreja) ? 'bg-gray-200' : ''}}" {{ isset($igreja) ? 'readonly' : '' }}>
        <span class="text-yellow-600">{{ $errors->has('cnpj') ? $errors->first('cnpj') : '' }}</span>
    </div>

    <!-- Razão Social -->
    <div class="mb-8">
        <label for="razao_social" class="block font-medium text-sm text-gray-700">Razão Social</label>
        <input type="text" name="razao_social" id="razao_social" value="{{ $igreja->razao_social ?? old('razao_social') }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500" >
        <span class="text-yellow-600 text-1xl">{{ $errors->has('razao_social') ? $errors->first('razao_social') : '' }}</span>
    </div>

    <!-- Telefone -->
    <div>
        <label for="telefone" class="block font-medium text-sm text-gray-700">Telefone</label>
        <input type="text" name="telefone" id="telefone_fixo" value="{{ $igreja->telefone ?? old('telefone') }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500" >
        <span class="text-yellow-600">{{ $errors->has('telefone') ? $errors->first('telefone') : '' }}</span>
    </div>

    <!-- Tipo -->
    <div>
        <label for="tipo" class="block font-medium text-sm text-gray-700">Tipo</label>
        <select name="tipo" id="tipo" class="form-select mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
            <option value="" disabled>Selecione</option>
    
            @foreach (App\Enums\TipoIgreja::cases() as $tipo)
                <option value="{{ $tipo->value }}" {{ old('tipo', $igreja->tipo ?? '') == $tipo->value ? 'selected' : '' }}>
                    {{ $tipo->label() }}
                </option>
            @endforeach
            
        </select>
        <span class="text-yellow-600">{{ $errors->has('tipo') ? $errors->first('tipo') : '' }}</span>
    </div>

    <!-- Ativo -->
    <div>
        <label for="ativo" class="block font-medium text-sm text-gray-700">Ativo</label>
        <select name="ativo" id="ativo" class="form-select mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
            <option value="" disabled>Selecione</option>
            <option value="1" {{ old('ativo', isset($igreja) ? $igreja->ativo : '') == '1' ? 'selected' : '' }}>Ativo</option>
            <option value="0" {{ old('ativo', isset($igreja) ? $igreja->ativo : '') == '0' ? 'selected' : '' }}>Inativo</option>
        </select>
        <span class="text-yellow-600">{{ $errors->has('ativo') ? $errors->first('ativo') : '' }}</span>
    </div>
</div>

<!-- ENDEREÇO -->

<fieldset class="w-full col-span-2 md:col-span-3 p-4 border rounded-md">
    <legend class="text-lg font-semibold mb-2">Endereço</legend>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
            <label for="cep" class="block font-medium text-sm text-gray-700">CEP</label>
            <input type="text" name="endereco[cep]" id="cep" value="{{ old('endereco.cep', $igreja->endereco->cep ?? '') }}"
                class="w-full p-2 border rounded-md form-input mt-1 block border-gray-300 shadow-sm focus:ring-indigo-500 
                focus:border-indigo-500">
                
            <span class="text-yellow-600">{{ $errors->has('endereco.cep') ? $errors->first('endereco.cep') : '' }}</span>
        </div>

        <div>
            <label for="logradouro" class="block font-medium text-sm text-gray-700">Logradouro</label>
            <input type="text" name="endereco[logradouro]" id="logradouro" value="{{ old('endereco.logradouro', $igreja->endereco->logradouro ?? '') }}"
                class="w-full p-2 border rounded-md form-input mt-1 block border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500"/>
            <span class="text-yellow-600">{{ $errors->has('endereco.logradouro') ? $errors->first('endereco.logradouro') : '' }}</span>
        </div>

        <div>
            <label for="numero" class="block font-medium text-sm text-gray-700">Número</label>
            <input type="text" name="endereco[numero]" id="numero" value="{{ old('endereco.numero', $igreja->endereco->numero ?? '') }}"
                class="ww-full p-2 border rounded-md form-input mt-1 block border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
            <span class="text-yellow-600">{{ $errors->has('endereco.numero') ? $errors->first('endereco.numero') : '' }}</span>
        </div>

        <div>
            <label for="complemento" class="block font-medium text-sm text-gray-700">Complemento</label>
            <input type="text" name="endereco[complemento]" id="complemento" value="{{ old('endereco.complemento', $igreja->endereco->complemento ?? '') }}"
                class="w-full p-2 border rounded-md form-input mt-1 block border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
            <span class="text-yellow-600">{{ $errors->has('endereco.complemento') ? $errors->first('endereco.complemento') : '' }}</span>
        </div>

        <div>
            <label for="bairro" class="block font-medium text-sm text-gray-700">Bairro</label>
            <input type="text" name="endereco[bairro]" id="bairro" value="{{ old('endereco.bairro', $igreja->endereco->bairro ?? '') }}"
                class="w-full p-2 border rounded-md form-input mt-1 block border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
            <span class="text-yellow-600">{{ $errors->has('endereco.bairro') ? $errors->first('endereco.bairro') : '' }}</span>
        </div>

        <div>
            <label for="cidade" class="block font-medium text-sm text-gray-700">Cidade</label>
            <input type="text" name="endereco[cidade]" id="cidade" value="{{ old('endereco.cidade', $igreja->endereco->cidade ?? '') }}"
                class="w-full p-2 border rounded-md form-input mt-1 block border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
            <span class="text-yellow-600">{{ $errors->has('endereco.cidade') ? $errors->first('endereco.cidade') : '' }}</span>
        </div>

        <div>
            <label for="estado" class="block font-medium text-sm text-gray-700">Estado</label>
            <select name="endereco[estado]" id="estado"
                class="w-full p-2 border rounded-md form-select mt-1 block border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                <option value="">Selecione um estado</option>

                @foreach(\App\Enums\EstadoUf::cases() as $estado)
                    <option value="{{ $estado->value }}"
                        {{ old('endereco.estado', $igreja->endereco->estado ?? '') == $estado->value ? 'selected' : '' }}>
                        {{ $estado->label() }}
                    </option>
                @endforeach
            </select>

            <span class="text-yellow-600">{{ $errors->has('endereco.estado') ? $errors->first('endereco.estado') : '' }}</span>
        </div>

        <div>
            <label for="pais" class="block font-medium text-sm text-gray-700">País</label>
            <input type="text" name="endereco[pais]" id="pais" value="{{ old('endereco.pais', $igreja->endereco->pais ?? 'Brasil') }}"
                class="w-full p-2 border rounded-md form-input mt-1 block border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
            <span class="text-yellow-600">{{ $errors->has('endereco.pais') ? $errors->first('endereco->pais') : '' }}</span>
        </div>

        
    </div>
</fieldset>