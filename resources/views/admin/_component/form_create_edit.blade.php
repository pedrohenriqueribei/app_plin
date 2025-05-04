<div class="grid grid-cols-1 md:grid-cols-2 gap-4">

    <!-- Nome -->
    <div class="mb-8 md:col-span-2">
        <label for="nome" class="block font-medium text-sm text-gray-700">Nome</label>
        <input type="text" name="nome" id="nome" value="{{ $user_admin->nome ?? old('nome') }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500" >
        <span class="text-yellow-600 text-1xl">{{ $errors->has('nome') ? $errors->first('nome') : '' }}</span>
    </div>

    <!-- Foto -->
    <div class="mb-4">
        <label for="foto" class="block text-sm font-medium text-gray-700">Foto</label>

        @if(isset($user_admin) && $user_admin->foto)
            <img src="{{ asset('storage/' . $user_admin->foto) }}" alt="Foto do user_admin atual" class="w-32 h-32 object-cover rounded-md mt-2">
        @endif

        <input type="file" name="foto" id="foto" accept="image/*"  value="{{ old('foto') }}"
               class="mt-1 block w-full text-sm text-gray-700 border border-gray-300 rounded-md shadow-sm focus:ring focus:ring-indigo-500">
        <span class="text-yellow-600">{{ $errors->has('foto') ? $errors->first('foto') : '' }}</span>
    </div>

    <!-- CPF -->
    <div>
        <label for="cpf" class="block font-medium text-sm text-gray-700">CPF</label>
        <input type="text" name="cpf" id="cpf" value="{{ $user_admin->cpf ?? old('cpf') }}" class="mt-1 block w-full rounded-md border-gray-400 shadow-sm focus:ring-indigo-500 focus:border-indigo-500 {{ isset($user_admin) ? 'bg-gray-200' : ''}}" {{ isset($user_admin) ? 'readonly' : '' }}>
        <span class="text-yellow-600">{{ $errors->has('cpf') ? $errors->first('cpf') : '' }}</span>
    </div>

    <!-- Telefone -->
    <div>
        <label for="telefone" class="block font-medium text-sm text-gray-700">Telefone</label>
        <input type="text" name="telefone" id="telefone" value="{{ $user_admin->telefone ?? old('telefone') }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500" >
        <span class="text-yellow-600">{{ $errors->has('telefone') ? $errors->first('telefone') : '' }}</span>
    </div>

    <!-- Email -->
    <div>
        <label for="email" class="block font-medium text-sm text-gray-700">Email</label>
        <input type="email" name="email" id="email" value="{{ $user_admin->email ?? old('email') }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
        <span class="text-yellow-600">{{ $errors->has('email') ? $errors->first('email') : '' }}</span>
    </div>

    <!-- Data de Nascimento -->
    <div>
        <label for="dt_nasc" class="block font-medium text-sm text-gray-700">Data de Nascimento</label>
        <input type="date" name="dt_nasc" id="dt_nasc"  value="{{ $user_admin->dt_nasc ?? old('dt_nasc') }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
        <span class="text-yellow-600">{{ $errors->has('dt_nasc') ? $errors->first('dt_nasc') : '' }}</span>
    </div>

    <!-- Estado Civil -->
    <div>
        <label for="estado_civil" class="block font-medium text-sm text-gray-700">Estado Civil</label>
        <select name="estado_civil" id="estado_civil" class="form-select mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
            <option value="" disabled>Selecione</option>

            @foreach(App\Enums\EstadoCivil::cases() as $estado_civil)
                <option value="{{ $estado_civil->value }}" {{ old('estado_civil', $user_admin->estado_civil ?? '') == $estado_civil->value ? 'selected' : '' }}> {{ $estado_civil->label() }} </option>
            @endforeach
        </select>
        <span class="text-yellow-600">{{ $errors->has('estado_civil') ? $errors->first('estado_civil') : '' }}</span>
    </div>

    <!-- Função como admin -->
    <div>
        <label for="funcao" class="block font-medium text-sm text-gray-700">Função</label>
        <select name="funcao" id="funcao" class="form-select mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
            <option value="" readonly >Selecione sua função</option>
            @foreach(App\Enums\Funcao::cases() as $funcao)
                <option value="{{ $funcao->value }}" {{ old('funcao', $user_admin->funcao ?? '') == $funcao->value ? 'selected' : '' }}> {{ $funcao->label() }} </option>
            @endforeach
        </select>
    </div>

    <!-- Data de Ativação -->
    <div>
        <label for="dt_ativacao" class="block font-medium text-sm text-gray-700">Data de Ativação</label>
        <input type="date" name="dt_ativacao" id="dt_ativacao"  value="{{ $user_admin->dt_ativacao ?? old('dt_ativacao') }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
        <span class="text-yellow-600">{{ $errors->has('dt_ativacao') ? $errors->first('dt_ativacao') : '' }}</span>
    </div>

    <!-- Data de Desativação -->
    <div>
        <label for="dt_desativacao" class="block font-medium text-sm text-gray-700">Data de Desativação</label>
        <input type="date" name="dt_desativacao" id="dt_desativacao"  value="{{ $user_admin->dt_desativacao ?? old('dt_desativacao') }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
        <span class="text-yellow-600">{{ $errors->has('dt_desativacao') ? $errors->first('dt_desativacao') : '' }}</span>
    </div>

    <br>
    <!-- SENHA -->
    <fieldset class="w-full col-span-2 md:col-span-3 p-4 border rounded-md">
        <legend class="text-lg font-semibold mb-2">Definir senha</legend>
    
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

</div>
