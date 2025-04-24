<form action="{{ route('endereco.store') }}" method="POST" class="max-w-3xl mx-auto bg-white p-6 rounded shadow space-y-4">
    @csrf

    <h2 class="text-2xl font-semibold text-cyan-700 font-[Poppins] mb-4 text-center">Cadastro de Endereço</h2>

    {{-- Descrição --}}
    <div>
        <label for="descricao" class="block text-sm font-medium text-gray-700">Descrição</label>
        <input type="text" name="descricao" id="descricao" value="{{ old('descricao') }}"
               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-cyan-500 focus:border-cyan-500">
    </div>

    {{-- CEP --}}
    <div>
        <label for="cep" class="block text-sm font-medium text-gray-700">CEP</label>
        <input type="text" name="cep" id="cep" value="{{ old('cep') }}"
               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-cyan-500 focus:border-cyan-500">
    </div>

    {{-- Logradouro --}}
    <div>
        <label for="logradouro" class="block text-sm font-medium text-gray-700">Logradouro</label>
        <input type="text" name="logradouro" id="logradouro" value="{{ old('logradouro') }}"
               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-cyan-500 focus:border-cyan-500">
    </div>

    {{-- Número --}}
    <div>
        <label for="numero" class="block text-sm font-medium text-gray-700">Número</label>
        <input type="text" name="numero" id="numero" value="{{ old('numero') }}"
               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-cyan-500 focus:border-cyan-500">
    </div>

    {{-- Complemento --}}
    <div>
        <label for="complemento" class="block text-sm font-medium text-gray-700">Complemento</label>
        <input type="text" name="complemento" id="complemento" value="{{ old('complemento') }}"
               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-cyan-500 focus:border-cyan-500">
    </div>

    {{-- Bairro --}}
    <div>
        <label for="bairro" class="block text-sm font-medium text-gray-700">Bairro</label>
        <input type="text" name="bairro" id="bairro" value="{{ old('bairro') }}"
               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-cyan-500 focus:border-cyan-500">
    </div>

    {{-- Cidade --}}
    <div>
        <label for="cidade" class="block text-sm font-medium text-gray-700">Cidade</label>
        <input type="text" name="cidade" id="cidade" value="{{ old('cidade') }}"
               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-cyan-500 focus:border-cyan-500">
    </div>

    {{-- UF --}}
    <div>
        <label for="uf" class="block text-sm font-medium text-gray-700">UF</label>
        <input type="text" name="uf" id="uf" maxlength="2" value="{{ old('uf') }}"
               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-cyan-500 focus:border-cyan-500 uppercase">
    </div>

    {{-- País --}}
    <div>
        <label for="pais" class="block text-sm font-medium text-gray-700">País</label>
        <input type="text" name="pais" id="pais" value="{{ old('pais', 'Brasil') }}"
               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-cyan-500 focus:border-cyan-500">
    </div>

    {{-- Botão --}}
    <div class="pt-4 text-center">
        <button type="submit"
                class="botao_alegre font-medium py-2 px-6 rounded-md transition-all duration-200">
            Salvar Endereço
        </button>
    </div>
</form>
