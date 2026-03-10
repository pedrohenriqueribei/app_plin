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

        <div class="mt-2 rounded-md shadow-sm border border-gray-300 overflow-hidden">
            <input type="file" name="foto" id="foto" accept="image/*"  value="{{ old('foto') }}"
            class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
        </div>
        <span class="text-yellow-600">{{ $errors->has('foto') ? $errors->first('foto') : '' }}</span>
    </div>

    <!-- CPF 
    <div>
        <label for="cpf" class="block font-medium text-sm text-gray-700">CPF</label>
        <input type="text" name="cpf" id="cpf" value="{{ $coordenador->cpf ?? old('cpf') }}" class="mt-1 block w-full rounded-md border-gray-400 shadow-sm focus:ring-indigo-500 focus:border-indigo-500 {{ isset($coordenador) ? 'bg-gray-200' : ''}}" {{ isset($coordenador) ? 'readonly' : '' }}>
        <span class="text-yellow-600">{{ $errors->has('cpf') ? $errors->first('cpf') : '' }}</span>
    </div>
    -->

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

    <!-- Função -->
    <div class="mb-8">
        <label for="funcao" class="block font-medium text-sm text-gray-700">Função de coordenação</label>
        <input type="text" name="funcao" id="funcao" value="{{ $coordenador->funcao ?? old('funcao') }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500" >
        <span class="text-yellow-600 text-1xl">{{ $errors->has('funcao') ? $errors->first('funcao') : '' }}</span>
    </div>

    <!-- Data de Nascimento -->
    <div>
        <label for="dt_nasc" class="block font-medium text-sm text-gray-700">Data de Nascimento</label>
        <input type="date" name="dt_nasc" id="dt_nasc"  value="{{ $coordenador->dt_nasc ?? old('dt_nasc') }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
        <span class="text-yellow-600">{{ $errors->has('dt_nasc') ? $errors->first('dt_nasc') : '' }}</span>
    </div>

    <!-- Estado Civil -->
    <div>
        <label for="estado_civil" class="block font-medium text-sm text-gray-700">Estado Civil</label>
        <select name="estado_civil" id="estado_civil" class="form-select mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
            <option value="" disabled>Selecione</option>
    
            @foreach(App\Enums\EstadoCivil::cases() as $estado_civil)
                <option value="{{ $estado_civil->value }}" {{ old('estado_civil', $coordenador->estado_civil ?? '') == $estado_civil->value ? 'selected' : '' }}> {{ $estado_civil->label() }} </option>
            @endforeach
        </select>
        <span class="text-yellow-600">{{ $errors->has('estado_civil') ? $errors->first('estado_civil') : '' }}</span>
    </div>

    <!-- Igreja -->
     <!-- Igreja -->
     <div>
        <label for="igreja_id" class="block font-medium text-sm text-gray-700">Igreja</label>
        <select name="igreja_id" id="igreja_id" class="form-select mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
            <option value="">Selecione uma Igreja</option> 
            
            @foreach ($igrejas as $igreja)
                <option value="{{ $igreja->id }}" {{ old('igreja_id', isset($coordenador) ? $coordenador->igreja_id : '') == $igreja->id ? 'selected' : '' }}>
                    {{ $igreja->nome }} 
                </option>
            @endforeach
        </select>
    
        @error('igreja_id')
            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
        @enderror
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
    
    <br>
    <!-- Senha -->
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