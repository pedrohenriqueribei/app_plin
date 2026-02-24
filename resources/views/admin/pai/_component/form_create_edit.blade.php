<fieldset class="w-full col-span-2 md:col-span-3 p-4 border rounded-md">
    <legend class="text-lg font-semibold mb-2">Dados Pessoais</legend>

    @if($errors->any())
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
            <ul class="list-disc pl-5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

        <!-- Nome -->
        <div class="mb-8 md:col-span-2">
            <label for="nome" class="block font-medium text-sm text-gray-700">Nome</label>
            <input type="text" name="nome" id="nome" value="{{ $pai->nome ?? old('nome') }}" class="w-full p-2 border rounded-md form-input mt-1 block border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500" >
            <span class="text-yellow-600 text-1xl">{{ $errors->has('nome') ? $errors->first('nome') : '' }}</span>
        </div>

        <!-- Foto -->
        <div class="mb-4">
            <label for="foto" class="block text-sm font-medium text-gray-700">Foto</label>

            @if(isset($pai) && $pai->foto)
                <img src="{{ asset('storage/' . $pai->foto) }}" alt="Foto do Pai atual" class="w-32 h-32 object-cover rounded-md mt-2">
            @endif

            <div class="mt-2 rounded-md shadow-sm border border-gray-300 overflow-hidden">
                <input type="file" name="foto" id="foto" accept="image/*"  value="{{ old('foto') }}"
                class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
            </div>
            <span class="text-yellow-600">{{ $errors->has('foto') ? $errors->first('foto') : '' }}</span>
        </div>

        <!-- CPF 
        <div>
            <label for="cpf" class="block font-medium text-sm text-gray-700">CPF</label>
            <input type="text" name="cpf" id="cpf" value="{{ $pai->cpf ?? old('cpf') }}" class="mt-1 block w-full rounded-md border-gray-400 shadow-sm focus:ring-indigo-500 focus:border-indigo-500 {{ isset($pai) ? 'bg-gray-200' : ''}}" {{ isset($pai) ? 'readonly' : '' }}>
            <span class="text-yellow-600">{{ $errors->has('cpf') ? $errors->first('cpf') : '' }}</span>
        </div>
        -->

        <!-- Telefone -->
        <div>
            <label for="telefone" class="block font-medium text-sm text-gray-700">Telefone</label>
            <input type="text" name="telefone" id="telefone" value="{{ $pai->telefone ?? old('telefone') }}" class="w-full p-2 border rounded-md form-input mt-1 block border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500" >
            <span class="text-yellow-600">{{ $errors->has('telefone') ? $errors->first('telefone') : '' }}</span>
        </div>

        <!-- Email -->
        <div>
            <label for="email" class="block font-medium text-sm text-gray-700">Email</label>
            <input type="email" name="email" id="email" value="{{ $pai->email ?? old('email') }}" class="w-full p-2 border rounded-md form-input mt-1 block border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
            <span class="text-yellow-600">{{ $errors->has('email') ? $errors->first('email') : '' }}</span>
        </div>

        <!-- Data de Nascimento -->
        <div>
            <label for="data_nasc" class="block font-medium text-sm text-gray-700">Data de Nascimento</label>
            <input type="date" name="data_nasc" id="data_nasc"  value="{{ $pai->data_nasc ?? old('data_nasc') }}" class="w-full p-2 border rounded-md form-input mt-1 block border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
            <span class="text-yellow-600">{{ $errors->has('data_nasc') ? $errors->first('data_nasc') : '' }}</span>
        </div>

        <!-- Estado Civil -->
        <div>
            <label for="estado_civil" class="block font-medium text-sm text-gray-700">Estado Civil</label>
            <select name="estado_civil" id="estado_civil" class="form-select w-full p-2 border rounded-md form-input mt-1 block border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                <option value="" disabled>Selecione</option>
        
                @foreach(App\Enums\EstadoCivil::cases() as $estado_civil)
                    <option value="{{ $estado_civil->value }}" {{ old('estado_civil', $pai->estado_civil ?? '') == $estado_civil->value ? 'selected' : '' }}> {{ $estado_civil->label() }} </option>
                @endforeach
            </select>
            <span class="text-yellow-600">{{ $errors->has('estado_civil') ? $errors->first('estado_civil') : '' }}</span>
        </div>
        
        <!-- Membro 
        <div>
            <label class="block font-medium text-sm text-gray-700">É Membro?</label>
            <select name="membro" class="form-select w-full p-2 border rounded-md form-input mt-1 block border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                <option value="0" {{ old('membro', isset($pai) ? $pai->membro : '') == '0' ? 'selected' : '' }}>
                    Não, sou visitante nesta igreja
                </option>
                <option value="1" {{ old('membro', isset($pai) ? $pai->membro : '') == '1' ? 'selected' : '' }}>
                    Sim, sou membro nesta igreja
                </option>
            </select>
            <span class="text-yellow-600">{{ $errors->has('membro') ? $errors->first('membro') : '' }}</span>
        </div>
        -->
        
        <!-- batizado 
        <div>
            <label class="block font-medium text-sm text-gray-700">batizado?</label>
            <select name="batizado" class="form-select w-full p-2 border rounded-md form-input mt-1 block border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                <option value="1" {{ old('batizado', isset($pai) ? $pai->batizado : '') == '1' ? 'selected' : '' }}>
                    Sim, sou batizado nas águas
                </option>
                <option value="0" {{ old('batizado', isset($pai) ? $pai->batizado : '') == '0' ? 'selected' : '' }}>
                    Não sou batizado nas águas
                </option>
            </select>
            <span class="text-yellow-600">{{ $errors->has('batizado') ? $errors->first('batizado') : '' }}</span>
        </div>
        -->

        <!-- obreiro 
        <div>
            <label class="block font-medium text-sm text-gray-700">É obreiro?</label>
            <select name="obreiro" class="form-select w-full p-2 border rounded-md form-input mt-1 block border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                <option value="0" {{ old('obreiro', isset($pai) ? $pai->obreiro : '') == '0' ? 'selected' : '' }}>Não</option>
                <option value="1" {{ old('obreiro', isset($pai) ? $pai->obreiro : '') == '1' ? 'selected' : '' }}>Sim</option>
            </select>
            <span class="text-yellow-600">{{ $errors->has('obreiro') ? $errors->first('obreiro') : '' }}</span>
        </div>
        -->

        <!-- Líder 
        <div>
            <label class="block font-medium text-sm text-gray-700">É Líder?</label>
            <select name="lider" class="form-select w-full p-2 border rounded-md form-input mt-1 block border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                <option value="0" {{ old('lider', isset($pai) ? $pai->lider : null) == '0' ? 'selected' : '' }}>Não</option>
                <option value="1" {{ old('lider', isset($pai) ? $pai->lider : null) == '1' ? 'selected' : '' }}>Sim</option>
            </select>
            <span class="text-yellow-600">{{ $errors->has('lider') ? $errors->first('lider') : '' }}</span>
        </div>
        -->

        <!-- Membro Desde 
        <div class="">
            <label for="membro_at" class="block font-medium text-sm text-gray-700">Membro desde</label>
            <input type="date" name="membro_at" id="membro_at" 
            value="{{ old('membro_at', isset($pai) && $pai->membro_at ? \Carbon\Carbon::parse($pai->membro_at)->format('Y-m-d') : '') }}" 
            class="form- w-full p-2 border rounded-md mt-1 block border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500" 
            placeholder="Ex: 2020">
            <span class="text-yellow-600">{{ $errors->has('membro_at') ? $errors->first('membro_at') : '' }}</span>
        </div>
        -->
    </div>
</fieldset>
<br>

<fieldset class="w-full col-span-2 md:col-span-3 p-4 border rounded-md">
    <legend class="text-lg font-semibold mb-2">Definir senha</legend>

    <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
        <!-- SENHA -->
        <div>
            <label for="password" class="block font-medium text-sm text-gray-700">Senha</label>
            <input type="password" name="password" id="password" class="w-full p-2 border rounded-md form-input mt-1 block border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500"
            autocomplete="new-password">

            @error('password')
                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <!-- CONFIRMAÇÃO DE SENHA-->
        <div>
            <label for="password_confirmation" class="block font-medium text-sm text-gray-700">Confirmar Senha</label>
            <input type="password" name="password_confirmation" id="password_confirmation" class="w-full p-2 border rounded-md form-input mt-1 block border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500"
            autocomplete="new-password">

            @error('password_confirmation')
                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>
    </div>
</fieldset>

<br>
<br>
<!-- ENDEREÇO -->
<fieldset class="w-full col-span-2 md:col-span-3 p-4 border rounded-md">
    <legend class="text-lg font-semibold mb-2">Endereço</legend>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
            <label for="cep" class="block font-medium text-sm text-gray-700">CEP</label>
            <input type="text" name="endereco[cep]" id="cep" value="{{ old('endereco.cep', $pai->endereco->cep ?? '') }}"
                class="w-full p-2 border rounded-md form-input mt-1 block border-gray-300 shadow-sm focus:ring-indigo-500 
                focus:border-indigo-500">
                
            <span class="text-yellow-600">{{ $errors->has('endereco.cep') ? $errors->first('endereco.cep') : '' }}</span>
        </div>

        <div>
            <label for="logradouro" class="block font-medium text-sm text-gray-700">Logradouro</label>
            <input type="text" name="endereco[logradouro]" id="logradouro" value="{{ old('endereco.logradouro', $pai->endereco->logradouro ?? '') }}"
                class="w-full p-2 border rounded-md form-input mt-1 block border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500"/>
            <span class="text-yellow-600">{{ $errors->has('endereco.logradouro') ? $errors->first('endereco.logradouro') : '' }}</span>
        </div>

        <div>
            <label for="numero" class="block font-medium text-sm text-gray-700">Número</label>
            <input type="text" name="endereco[numero]" id="numero" value="{{ old('endereco.numero', $pai->endereco->numero ?? '') }}"
                class="w-full p-2 border rounded-md form-input mt-1 block border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
            <span class="text-yellow-600">{{ $errors->has('endereco.numero') ? $errors->first('endereco.numero') : '' }}</span>
        </div>

        <div>
            <label for="complemento" class="block font-medium text-sm text-gray-700">Complemento</label>
            <input type="text" name="endereco[complemento]" id="complemento" value="{{ old('endereco.complemento', $pai->endereco->complemento ?? '') }}"
                class="w-full p-2 border rounded-md form-input mt-1 block border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
            <span class="text-yellow-600">{{ $errors->has('endereco.complemento') ? $errors->first('endereco.complemento') : '' }}</span>
        </div>

        <div>
            <label for="bairro" class="block font-medium text-sm text-gray-700">Bairro</label>
            <input type="text" name="endereco[bairro]" id="bairro" value="{{ old('endereco.bairro', $pai->endereco->bairro ?? '') }}"
                class="w-full p-2 border rounded-md form-input mt-1 block border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
            <span class="text-yellow-600">{{ $errors->has('endereco.bairro') ? $errors->first('endereco.bairro') : '' }}</span>
        </div>

        <div>
            <label for="cidade" class="block font-medium text-sm text-gray-700">Cidade</label>
            <input type="text" name="endereco[cidade]" id="cidade" value="{{ old('endereco.cidade', $pai->endereco->cidade ?? '') }}"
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
                        {{ old('endereco.estado', $pai->endereco->estado ?? '') == $estado->value ? 'selected' : '' }}>
                        {{ $estado->label() }}
                    </option>
                @endforeach
            </select>

            <span class="text-yellow-600">{{ $errors->has('endereco.estado') ? $errors->first('endereco.estado') : '' }}</span>
        </div>

        <div>
            <label for="pais" class="block font-medium text-sm text-gray-700">País</label>
            <input type="text" name="endereco[pais]" id="pais" value="{{ old('endereco.pais', $pai->endereco->pais ?? 'Brasil') }}"
                class="w-full p-2 border rounded-md form-input mt-1 block border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
            <span class="text-yellow-600">{{ $errors->has('endereco.pais') ? $errors->first('endereco->pais') : '' }}</span>
        </div>

        
    </div>
</fieldset>
