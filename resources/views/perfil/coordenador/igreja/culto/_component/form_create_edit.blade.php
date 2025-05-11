<div class="grid grid-cols-1 md:grid-cols-2 gap-6">

    <!-- Nome -->
    <div class="mb-4 w-full">
        <label for="nome" class="block font-medium text-sm text-gray-700">Nome</label>
        <input type="text" name="nome" id="nome" placeholder="{{ $igreja->nome }}" value="{{ old('nome', $culto->nome ?? '') }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
        <span class="text-yellow-600 text-1xl">{{ $errors->first('nome') }}</span>
    </div>

    <br>
    <!-- Descrição -->
    <div class="mb-4 w-full">
        <label for="descricao" class="block font-medium text-sm text-gray-700">Descrição</label>
        <input type="text" name="descricao" id="descricao" value="{{ old('descricao', $culto->descricao ?? '') }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
        <span class="text-yellow-600 text-1xl">{{ $errors->first('descricao') }}</span>
    </div>

    <!-- Dia da Semana -->
    <div class="mb-4 w-full">
        <label for="dia_da_semana" class="block font-medium text-sm text-gray-700">Dia da Semana</label>
        <select name="dia_da_semana" id="dia_da_semana" class="form-select mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
            <option value="" disabled>Selecione</option>
            @foreach(App\Enums\DiaSemana::cases() as $dia_da_semana)
                <option value="{{ $dia_da_semana->value }}" {{ old('dia_da_semana', $culto->dia_da_semana ?? '') == $dia_da_semana->value ? 'selected' : '' }}>
                    {{ $dia_da_semana->label() }}
                </option>
            @endforeach
        </select>
        <span class="text-yellow-600">{{ $errors->first('dia_da_semana') }}</span>
    </div>

    <!-- Hora do Início -->
    <div class="mb-4 w-full">
        <label for="hr_inicio" class="block font-medium text-sm text-gray-700">Hora de Início</label>
        <input type="time" name="hr_inicio" id="hr_inicio" value="{{ old('hr_inicio', $culto->hr_inicio ?? '') }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
        <span class="text-yellow-600">{{ $errors->first('hr_inicio') }}</span>
    </div>

    <!-- Hora do término -->
    <div class="mb-4 w-full">
        <label for="hr_fim" class="block font-medium text-sm text-gray-700">Hora de Término</label>
        <input type="time" name="hr_fim" id="hr_fim" value="{{ old('hr_fim', $culto->hr_fim ?? '') }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
        <span class="text-yellow-600">{{ $errors->first('hr_fim') }}</span>
    </div>

    <!-- Banner -->
    <div class="mb-4 w-full">
        <label for="banner" class="block text-sm font-medium text-gray-700">Banner</label>

        @if(isset($culto) && $culto->banner)
            <img src="{{ asset('storage/' . $culto->banner) }}" alt="Banner" class="w-32 h-32 object-cover rounded-md mt-2">
        @endif

        <div class="mt-2 rounded-md shadow-sm border border-gray-300 overflow-hidden">
            <input type="file" name="banner" id="banner" accept="image/*" 
            class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
        </div>
        <span class="text-yellow-600">{{ $errors->first('banner') }}</span>
    </div>


    <!-- IGREJA -->
    <input type="hidden" name="igreja_id" value="{{ $igreja->id }}">


</div>