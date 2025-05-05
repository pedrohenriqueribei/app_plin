<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <!-- Nome -->
    <div class="mb-8">
        <label for="nome" class="block text-sm font-medium text-gray-700">Nome</label>
        <input type="text" name="nome" id="nome" value="{{ $crianca->nome ?? old('nome') }}" {{ isset($crianca) ? 'readonly' : '' }}
            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500 {{ isset($crianca) ? 'bg-gray-300' : '' }}"/>
        <span class="text-yellow-600">{{ $errors->has('nome') ? $errors->first('nome') : '' }}</span>                
    </div>

    <!-- Foto -->
    <div class="mb-4">
        <label for="foto" class="block text-sm font-medium text-gray-700">Foto</label>

        @if(isset($crianca) && $crianca->foto)
            <img src="{{ asset('storage/' . $crianca->foto) }}" alt="Foto da criança atual" class="w-32 h-32 object-cover rounded-md mt-2">
        @endif
        
        <div class="mt-2 rounded-md shadow-sm border border-gray-300 overflow-hidden">
            <input type="file" name="foto" id="foto" accept="image/*"  value="{{ old('foto') }}"
            class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
        </div>
        <span class="text-yellow-600">{{ $errors->has('foto') ? $errors->first('foto') : '' }}</span> 
    </div>

    <!-- Data de Nascimento -->
    <div>
        <label for="data_nasc" class="block text-sm font-medium text-gray-700">Data de Nascimento</label>
        <input type="date" name="data_nasc" id="data_nasc" value="{{ $crianca->data_nasc ?? old('data_nasc') }}" 
               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
        <span class="text-yellow-600">{{ $errors->has('data_nasc') ? $errors->first('data_nasc') : '' }}</span>
    </div>

    <!-- Sexo -->
    <div>
        <label for="sexo" class="block text-sm font-medium text-gray-700">Sexo</label>
        <select name="sexo" id="sexo" 
                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
            
            @php
                use App\Enums\Sexo;
                $sexoSelecionado = old('sexo', $crianca->sexo ?? '');
            @endphp

            <option value="">Selecione</option>
            @foreach (Sexo::cases() as $sexo)
                <option value="{{ $sexo->value }}" {{ $sexoSelecionado == $sexo->value ? 'selected' : '' }}>
                    {{ $sexo->label() }}
                </option>
            @endforeach
        </select>
        <span class="text-yellow-600 decoration-solid">{{ $errors->has('sexo') ? $errors->first('sexo') : '' }}</span>
    </div>

    <!-- Membro -->
    <div>
        <label for="membro" class="block text-sm font-medium text-gray-700">É Membro?</label>
        <select name="membro" id="membro"
                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
            <option value="" selected disabled>Selecione</option>
            <option value="1" {{ ($crianca->membro ?? old('membro')) == '1' ? 'selected' : '' }}>Sim, sou membro da igreja</option>
            <option value="0" {{ ($crianca->membro ?? old('membro')) == '0' ? 'selected' : '' }}>Não, sou um(a) visitante</option>
        </select>
    </div>

    <!-- Alergias -->
    <div class="md:col-span-2">
        <label for="alergias" class="block text-sm font-medium text-gray-700">Alergias</label>
        <textarea name="alergias" id="alergias" rows="2" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500">{{ $crianca->alergias ?? old('alergias') }}</textarea>
    </div>

    <!-- Restrição Alimentar -->
    <div class="md:col-span-2">
        <label for="restricao_alimentar" class="block text-sm font-medium text-gray-700">Restrição Alimentar</label>
        <textarea name="restricao_alimentar" id="restricao_alimentar" rows="2"
                  class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500">{{ $crianca->restricao_alimentar ?? old('restricao_alimentar') }}</textarea>
    </div>

    <!-- PNE -->
    <div>
        <label for="pne" class="block text-sm font-medium text-gray-700">Possui Necessidades Especiais (PNE)?</label>
        <select name="pne" id="pne"
                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
            <option value="">Selecione</option>
            <option value="0" {{ ($crianca->pne ?? old('pne')) == '0' ? 'selected' : '' }}>Não</option>
            <option value="1" {{ ($crianca->pne ?? old('pne')) == '1' ? 'selected' : '' }}>Sim</option>
            
        </select>
        <span class="text-yellow-600 decoration-solid">{{ $errors->has('pne') ? $errors->first('pne') : '' }}</span>
    </div>

    <!-- Medicamentos -->
    <div class="md:col-span-2">
        <label for="medicamentos" class="block text-sm font-medium text-gray-700">Medicamentos</label>
        <textarea name="medicamentos" id="medicamentos" rows="2"
                  class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500">{{ $crianca->medicamentos ?? old('medicamentos') }}</textarea>
    </div>
</div>