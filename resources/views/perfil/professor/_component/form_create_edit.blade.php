<div class="grid grid-cols-1 md:grid-cols-2 gap-6">

    <!-- Nome -->
    <div class="mb-4 w-full">
        <label for="nome" class="block font-medium text-sm text-gray-700">Nome</label>
        <input type="text" name="nome" id="nome" value="{{ old('nome', $professor->nome ?? '') }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
        <span class="text-yellow-600 text-1xl">{{ $errors->first('nome') }}</span>
    </div>

    <!-- Foto -->
    <div class="mb-4 w-full">
        <label for="foto" class="block text-sm font-medium text-gray-700">Foto</label>

        @if(isset($professor) && $professor->foto)
            <img src="{{ asset('storage/' . $professor->foto) }}" alt="Foto do professor atual" class="w-32 h-32 object-cover rounded-md mt-2">
        @endif

        <div class="mt-2 rounded-md shadow-sm border border-gray-300 overflow-hidden">
            <input type="file" name="foto" id="foto" accept="image/*" 
            class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
        </div>
        <span class="text-yellow-600">{{ $errors->first('foto') }}</span>
    </div>

    <!-- CPF 
    <div class="mb-4 w-full">
        <label for="cpf" class="block font-medium text-sm text-gray-700">CPF</label>
        <input type="text" name="cpf" id="cpf" value="{{ old('cpf', $professor->cpf ?? '') }}" class="mt-1 block w-full rounded-md border-gray-400 shadow-sm focus:ring-indigo-500 focus:border-indigo-500 {{ isset($professor->id) ? 'bg-gray-200' : '' }}" {{ isset($professor->id) ? 'readonly' : '' }}>
        <span class="text-yellow-600">{{ $errors->first('cpf') }}</span>
    </div>
    -->

    <!-- Telefone -->
    <div class="mb-4 w-full">
        <label for="telefone" class="block font-medium text-sm text-gray-700">Telefone</label>
        <input type="text" name="telefone" id="telefone" value="{{ old('telefone', $professor->telefone ?? '') }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
        <span class="text-yellow-600">{{ $errors->first('telefone') }}</span>
    </div>

    <!-- Email -->
    <div class="mb-4 w-full">
        <label for="email" class="block font-medium text-sm text-gray-700">Email</label>
        <input type="email" name="email" id="email" value="{{ old('email', $professor->email ?? '') }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
        <span class="text-yellow-600">{{ $errors->first('email') }}</span>
    </div>

    <!-- Data de Nascimento -->
    <div class="mb-4 w-full">
        <label for="dt_nasc" class="block font-medium text-sm text-gray-700">Data de Nascimento</label>
        <input type="date" name="dt_nasc" id="dt_nasc" value="{{ old('dt_nasc', $professor->dt_nasc ?? '') }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
        <span class="text-yellow-600">{{ $errors->first('dt_nasc') }}</span>
    </div>

    <!-- Estado Civil -->
     {{--  
    <div class="mb-4 w-full">
        <label for="estado_civil" class="block font-medium text-sm text-gray-700">Estado Civil</label>
        <select name="estado_civil" id="estado_civil" class="form-select mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
            <option value="" disabled>Selecione</option>
            @foreach(App\Enums\EstadoCivil::cases() as $estado_civil)
                <option value="{{ $estado_civil->value }}" {{ old('estado_civil', $professor->estado_civil ?? '') == $estado_civil->value ? 'selected' : '' }}>
                    {{ $estado_civil->label() }}
                </option>
            @endforeach
        </select>
        <span class="text-yellow-600">{{ $errors->first('estado_civil') }}</span>
    </div>
    --}}

    {{-- SEXO --}}
    <div class="space-y-1">
        <label for="sexo" class="block text-sm font-bold text-slate-700 uppercase tracking-wide">Sexo</label>
        <select name="sexo" id="sexo" class="block w-full px-4 py-3 bg-white border border-slate-200 rounded-xl focus:ring-4 focus:ring-green-500/10 focus:border-green-500 outline-none text-slate-600 font-medium cursor-pointer">
            <option value="">Selecione</option>
            @foreach (Sexo::cases() as $sexo)
                <option value="{{ $sexo->value }}" {{ $sexoSelecionado == $sexo->value ? 'selected' : '' }}>
                    {{ $sexo->label() }}
                </option>
            @endforeach
        </select>
        @error('sexo') <span class="text-xs text-red-500 mt-1 font-medium">{{ $message }}</span> @enderror
    </div>
    
    <!-- Igreja -->
    <div class="mb-4 w-full">
        <label for="igreja_id" class="block font-medium text-sm text-gray-700">Igreja</label>
        <select name="igreja_id" id="igreja_id" class="bg-gray-200 form-select mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
            <option value="" selected>Selecione uma Igreja</option>
            @foreach ($igrejas as $igreja)
                <option value="{{ $igreja->id }}" {{ old('igreja_id', $professor->igreja_id ?? '') == $igreja->id ? 'selected' : '' }}>
                    {{ $igreja->nome }}
                </option>
            @endforeach
        </select>
        
        <span class="text-yellow-600">{{ $errors->first('igreja_id') }}</span>
        
    </div>

    <!-- Período no Ministério -->
    <fieldset class="col-span-full p-4 border border-gray-300 rounded-md shadow-sm mb-4">
        <legend class="text-lg font-semibold text-gray-700 mb-4">Período Ativo no Ministério</legend>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Entrada -->
            <div class="w-full">
                <label for="dt_entrada" class="block font-medium text-sm text-gray-700">Data de Entrada</label>
                <input type="date" name="dt_entrada" id="dt_entrada" value="{{ old('dt_entrada', $professor->dt_entrada ?? '') }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                @error('dt_entrada')
                    <span class="text-red-500 text-sm">{{ $message }}</span>
                @enderror
            </div>

            <!-- Saída -->
            <div class="w-full">
                <label for="dt_saida" class="block font-medium text-sm text-gray-700">Data de Saída</label>
                <input type="date" name="dt_saida" id="dt_saida" value="{{ old('dt_saida', $professor->dt_saida ?? '') }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                @error('dt_saida')
                    <span class="text-red-500 text-sm">{{ $message }}</span>
                @enderror
            </div>
        </div>
    </fieldset>

    {{-- 
    <!-- Classes Aluno 
    <fieldset class="col-span-full p-4 border border-gray-300 rounded-md shadow-sm mb-4">
        <legend class="text-lg font-semibold text-gray-700 mb-4">Classes disponíveis</legend>
        <select name="classe_alunos[]" id="classe_alunos" multiple class="block w-full rounded-md border-gray-300 shadow focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 min-h-[10rem] bg-white p-2">
            @foreach($classeAlunos as $classe)
                <option value="{{ $classe->id }}" {{ collect(old('classe_alunos', optional($professor)->classeAlunos->pluck('id') ?? []))->contains($classe->id) ? 'selected' : '' }}>
                    {{ $classe->nome }}
                </option>
            @endforeach
        </select>
        <p class="text-gray-500 text-xs mt-1">Segure <kbd class="px-1 bg-gray-100 border text-sm rounded">Ctrl</kbd> (Windows) ou <kbd class="px-1 bg-gray-100 border text-sm rounded">Cmd</kbd> (Mac) para selecionar múltiplas opções.</p>
        @error('classe_alunos')
            <span class="text-red-500 text-sm">{{ $message }}</span>
        @enderror
    </fieldset>
    --}}

    <!-- Senha -->
    <fieldset class="col-span-full w-full p-4 border rounded-md">
        <legend class="text-lg font-semibold mb-2">Definir senha</legend>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="w-full">
                <label for="password" class="block font-medium text-sm text-gray-700">Senha</label>
                <input type="password" name="password" id="password" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500" autocomplete="new-password">
                @error('password')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="w-full">
                <label for="password_confirmation" class="block font-medium text-sm text-gray-700">Confirmar Senha</label>
                <input type="password" name="password_confirmation" id="password_confirmation" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500" autocomplete="new-password">
                @error('password_confirmation')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
        </div>
    </fieldset>

</div>