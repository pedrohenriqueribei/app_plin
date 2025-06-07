<div class="grid grid-cols-1 md:grid-cols-2 gap-6">

    <!-- Nome -->
    <div class="mb-4 w-full">
        <label for="nome" class="block font-medium text-sm text-gray-700">Nome</label>
        <input type="text" name="nome" id="nome" placeholder="{{ $igreja->nome }}" value="{{ old('nome', $evento->nome ?? '') }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
        <span class="text-yellow-600 text-1xl">{{ $errors->first('nome') }}</span>
    </div>

    <br>
    <!-- Descrição -->
    <div class="mb-4 w-full">
        <label for="descricao" class="block font-medium text-sm text-gray-700">Descrição</label>
        <input type="text" name="descricao" id="descricao" value="{{ old('descricao', $evento->descricao ?? '') }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
        <span class="text-yellow-600 text-1xl">{{ $errors->first('descricao') }}</span>
    </div>

    <!-- Tipo do evento -->
    <div class="mb-4 w-full">
        <label for="tipo_evento" class="block font-medium text-sm text-gray-700">Tipo do Evento</label>
        <select name="tipo_evento" id="tipo_evento" class="form-select mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
            <option value="" disabled>Selecione</option>
            @foreach(App\Enums\TipoEvento::cases() as $tipo_evento)
                <option value="{{ $tipo_evento->value }}" {{ old('tipo_evento', $evento->tipo_evento ?? '') == $tipo_evento->value ? 'selected' : '' }}>
                    {{ $tipo_evento->label() }}
                </option>
            @endforeach
        </select>
        <span class="text-yellow-600">{{ $errors->first('tipo_evento') }}</span>
    </div>

    <!-- Data Início -->
    <div class="mb-4 w-full">
        <label for="dt_inicio" class="block font-medium text-sm text-gray-700">Data de Início</label>
        <input type="date" name="dt_inicio" id="dt_inicio"
            value="{{ old('dt_inicio', isset($evento) && $evento->dt_inicio ? $evento->dt_inicio->format('Y-m-d') : '') }}"
            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500">

        <span class="text-yellow-600">{{ $errors->first('dt_inicio') }}</span>
    </div>

    <!-- Hora do Início -->
    <div class="mb-4 w-full">
        <label for="hr_inicio" class="block font-medium text-sm text-gray-700">Hora de Início</label>
        <input type="time" name="hr_inicio" id="hr_inicio" value="{{ old('hr_inicio', $evento->hr_inicio ?? '') }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
        <span class="text-yellow-600">{{ $errors->first('hr_inicio') }}</span>
    </div>

    <!-- Data do término -->
    <div class="mb-4 w-full">
        <label for="dt_fim" class="block font-medium text-sm text-gray-700">Data de Término</label>
        <input type="date" name="dt_fim" id="dt_fim"
            value="{{ old('dt_fim', isset($evento) && $evento->dt_fim ? $evento->dt_fim->format('Y-m-d') : '') }}"
            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500">

        <span class="text-yellow-600">{{ $errors->first('dt_fim') }}</span>
    </div>

    <!-- Hora do término -->
    <div class="mb-4 w-full">
        <label for="hr_fim" class="block font-medium text-sm text-gray-700">Hora de Início</label>
        <input type="time" name="hr_fim" id="hr_fim" value="{{ old('hr_fim', $evento->hr_fim ?? '') }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
        <span class="text-yellow-600">{{ $errors->first('hr_fim') }}</span>
    </div>

    <!-- Banner -->
    <div class="mb-4 w-full">
        <label for="banner" class="block text-sm font-medium text-gray-700">Banner</label>

        @if(isset($evento) && $evento->banner)
            <img src="{{ asset('storage/' . $evento->banner) }}" alt="Banner" class="w-32 h-32 object-cover rounded-md mt-2">
        @endif

        <div class="mt-2 rounded-md shadow-sm border border-gray-300 overflow-hidden">
            <input type="file" name="banner" id="banner" accept="image/*" 
            class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
        </div>
        <span class="text-yellow-600">{{ $errors->first('banner') }}</span>
    </div>

    <!-- Valor da Inscrição -->
    <div class="mb-4 w-full">
        <label for="valor_inscricao" class="block font-medium text-sm text-gray-700">Valor da Inscrição (R$)</label>
        <input 
            type="text" 
            step="0.01" 
            name="valor_inscricao" 
            id="valor_inscricao" 
            value="{{ old('valor_inscricao', $evento->valor_inscricao ?? '') }}" 
            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500 valor-monetario"
        >
        <span class="text-yellow-600">{{ $errors->first('valor_inscricao') }}</span>
    </div>





</div>