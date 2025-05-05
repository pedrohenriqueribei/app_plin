
<div class="grid grid-cols-1 md:grid-cols-2 gap-4">

    
    <div class="mb-3">
        <label for="nome" class="block font-medium text-sm text-gray-700">Nome</label>
        <input type="text" name="nome" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500" value="{{ old('nome', isset($classeAluno) ? $classeAluno->nome : '') }}">
        @error('nome') <small class="text-red-500">{{ $message }}</small> @enderror
    </div>

    <!-- Foto -->
    <div class="mb-4">
        <label for="foto" class="block text-sm font-medium text-gray-700">Foto</label>

        @if(isset($classeAluno) && $classeAluno->foto)
            <img src="{{ asset('storage/' . $classeAluno->foto) }}" alt="Foto do classe de Aluno atual" class="w-32 h-32 object-cover rounded-md mt-2">
        @endif

        <div class="mt-2 rounded-md shadow-sm border border-gray-300 overflow-hidden">
            <input type="file" name="foto" id="foto" accept="image/*"  value="{{ old('foto') }}"
            class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
        </div>
        <span class="text-yellow-600">{{ $errors->has('foto') ? $errors->first('foto') : '' }}</span>
    </div>
    
    <div class="mb-3">
        <label for="descricao" class="block font-medium text-sm text-gray-700">Descrição</label>
        <input type="text" name="descricao" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500" value="{{ old('descricao', isset($classeAluno) ? $classeAluno->descricao : '') }}">
        @error('descricao') <small class="text-red-500">{{ $message }}</small> @enderror
    </div>
    
    <div class="mb-3">
        <label for="idade_min" class="block font-medium text-sm text-gray-700">Idade Mínima</label>
        <input type="number" name="idade_min" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500" value="{{ old('idade_min', isset($classeAluno) ? $classeAluno->idade_min : '') }}">
        @error('idade_min') <small class="text-red-500">{{ $message }}</small> @enderror
    </div>
    
    <div class="mb-3">
        <label for="idade_max" class="block font-medium text-sm text-gray-700">Idade Máxima</label>
        <input type="number" name="idade_max" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500" value="{{ old('idade_max', isset($classeAluno) ? $classeAluno->idade_max : '') }}">
        @error('idade_max') <small class="text-red-500">{{ $message }}</small> @enderror
    </div>
    
    <div class="mb-3">
        <label for="capacidade_min" class="block font-medium text-sm text-gray-700">Capacidade Mínima</label>
        <input type="number" name="capacidade_min" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500" value="{{ old('capacidade_min', isset($classeAluno) ? $classeAluno->capacidade_min : '') }}">
        @error('capacidade_min') <small class="text-red-500">{{ $message }}</small> @enderror
    </div>
    
    <div class="mb-3">
        <label for="capacidade_max" class="block font-medium text-sm text-gray-700">Capacidade Máxima</label>
        <input type="number" name="capacidade_max" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500" value="{{ old('capacidade_max', isset($classeAluno) ? $classeAluno->capacidade_max : '') }}">
        @error('capacidade_max') <small class="text-red-500">{{ $message }}</small> @enderror
    </div>
    
    <div class="mb-3">
        <label for="igreja_id" class="block font-medium text-sm text-gray-700">Igreja</label>
        <select name="igreja_id" id="igreja_id" class="form-select mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
            <option value="">Selecione uma Igreja</option> 
            
            @foreach ($igrejas as $igreja)
                <option value="{{ $igreja->id }}" {{ old('igreja_id', isset($classeAluno) ? $classeAluno->igreja_id : '') == $igreja->id ? 'selected' : '' }}>
                    {{ $igreja->nome }} 
                </option>
            @endforeach
        </select>
    
        @error('igreja_id')
            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>
</div>


