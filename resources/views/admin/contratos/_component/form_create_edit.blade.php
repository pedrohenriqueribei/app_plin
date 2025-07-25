<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <div>
        <label for="nome_contrato" class="block font-medium text-sm text-gray-700">Nome do Contrato</label>
        <input type="text" name="nome_contrato" maxlength="100" class="w-full p-2 border rounded-md form-input mt-1 block border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
        <span class="text-yellow-600">{{ $errors->has('nome_contrato') ? $errors->first('nome_contrato') : '' }}</span>
    </div>

    <div>
        <label for="descricao" class="block font-medium text-sm text-gray-700">Descrição</label>
        <textarea name="descricao" class="w-full p-2 border rounded-md form-input mt-1 block border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500"></textarea>
        <span class="text-yellow-600">{{ $errors->has('descricao') ? $errors->first('descricao') : '' }}</span>
    </div>

    <div>
        <label for="tipo_contrato" class="block font-medium text-sm text-gray-700">Tipo do Contrato</label>
        <input type="text" name="tipo_contrato" class="w-full p-2 border rounded-md form-input mt-1 block border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
        <span class="text-yellow-600">{{ $errors->has('tipo_contrato') ? $errors->first('tipo_contrato') : '' }}</span>
    </div>

    <div>
        <label for="data_contrato" class="block font-medium text-sm text-gray-700">Data do Contrato</label>
        <input type="date" name="data_contrato"  class="w-full p-2 border rounded-md form-input mt-1 block border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
        <span class="text-yellow-600">{{ $errors->has('data_contrato') ? $errors->first('data_contrato') : '' }}</span>
    </div>

    <div>
        <label for="inicio_contrato" class="block font-medium text-sm text-gray-700">Data Início do Contrato</label>
        <input type="date" name="inicio_contrato"  class="w-full p-2 border rounded-md form-input mt-1 block border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
        <span class="text-yellow-600">{{ $errors->has('inicio_contrato') ? $errors->first('inicio_contrato') : '' }}</span>
    </div>

    <div>
        <label for="termino_contrato" class="block font-medium text-sm text-gray-700">Data Término do Contrato</label>
        <input type="date" name="termino_contrato" class="w-full p-2 border rounded-md form-input mt-1 block border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
        <span class="text-yellow-600">{{ $errors->has('termino_contrato') ? $errors->first('termino_contrato') : '' }}</span>
    </div>

    <div>
        <label for="status_contrato" class="block font-medium text-sm text-gray-700">Status do Contrato</label>
        <select name="status_contrato" class="form-select w-full p-2 border rounded-md form-input mt-1 block border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
            <option value="ativo">Ativo</option>
            <option value="expirado">Expirado</option>
            <option value="finalizado">Finalizado</option>
            <option value="cancelado">Cancelado</option>
        </select>
        <span class="text-yellow-600">{{ $errors->has('status_contrato') ? $errors->first('status_contrato') : '' }}</span>
    </div>

    <div>
        <label for="dt_pagamento" class="block font-medium text-sm text-gray-700">Data de Pagamento</label>
        <input type="date" name="dt_pagamento" class="w-full p-2 border rounded-md form-input mt-1 block border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
        <span class="text-yellow-600">{{ $errors->has('dt_pagamento') ? $errors->first('dt_pagamento') : '' }}</span>
    </div>

    <div>
        <label for="vl_contrato" class="block font-medium text-sm text-gray-700">Valor do Contrato</label>
        <input type="number" step="0.01" name="vl_contrato" class="w-full p-2 border rounded-md form-input mt-1 block border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
        <span class="text-yellow-600">{{ $errors->has('vl_contrato') ? $errors->first('vl_contrato') : '' }}</span>
    </div>

    <div>
        <label for="condicao_pagamento" class="block font-medium text-sm text-gray-700">Condição de Pagamento</label>
        <select name="condicao_pagamento" class="form-select w-full p-2 border rounded-md form-input mt-1 block border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
            <option value="avista">À vista</option>
            <option value="parcelado">Parcelado</option>
        </select>
        <span class="text-yellow-600">{{ $errors->has('condicao_pagamento') ? $errors->first('condicao_pagamento') : '' }}</span>
    </div>

    <div>
        <label for="quantidade_parcelas" class="block font-medium text-sm text-gray-700">Quantidade de Parcelas</label>
        <input type="number" name="quantidade_parcelas" value="1" min="1" class="w-full p-2 border rounded-md form-input mt-1 block border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
        <span class="text-yellow-600">{{ $errors->has('quantidade_parcelas') ? $errors->first('quantidade_parcelas') : '' }}</span>
    </div>

    <div>
        <label for="vl_parcela" class="block font-medium text-sm text-gray-700">Valor da Parcela</label>
        <input type="number" step="0.01" name="vl_parcela" class="w-full p-2 border rounded-md form-input mt-1 block border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
        <span class="text-yellow-600">{{ $errors->has('vl_parcela') ? $errors->first('vl_parcela') : '' }}</span>
    </div>

    <div>
        <label for="status_pagamento" class="block font-medium text-sm text-gray-700">Status de Pagamento</label>
        <select name="status_pagamento"  class="form-select w-full p-2 border rounded-md form-input mt-1 block border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
            <option value="pago">Pago</option>
            <option value="nao_pago">Não Pago</option>
        </select>
        <span class="text-yellow-600">{{ $errors->has('status_pagamento') ? $errors->first('status_pagamento') : '' }}</span>
    </div>

    <div>
        <label for="nome_responsavel" class="block font-medium text-sm text-gray-700">Nome do Contratante</label>
        <input type="text" name="nome_responsavel" class="w-full p-2 border rounded-md form-input mt-1 block border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
        <span class="text-yellow-600">{{ $errors->has('nome_responsavel') ? $errors->first('nome_responsavel') : '' }}</span>
    </div>

    <div>
        <label for="telefone" class="block font-medium text-sm text-gray-700">Telefone do Contratante </label>
        <input type="text" name="telefone" class="w-full p-2 border rounded-md form-input mt-1 block border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
        <span class="text-yellow-600">{{ $errors->has('telefone') ? $errors->first('telefone') : '' }}</span>
    </div>

    <div>
        <label for="informacoes_adicionais" class="block font-medium text-sm text-gray-700">Informações Adicionais</label>
        <textarea name="informacoes_adicionais" class="w-full p-2 border rounded-md form-input mt-1 block border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500"></textarea>
        <span class="text-yellow-600">{{ $errors->has('informacoes_adicionais') ? $errors->first('informacoes_adicionais') : '' }}</span>
    </div>

    <div>
        <label for="clausulas" class="block font-medium text-sm text-gray-700">Cláusulas</label>
        <textarea name="clausulas" class="w-full p-2 border rounded-md form-input mt-1 block border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500"></textarea>
        <span class="text-yellow-600">{{ $errors->has('clausulas') ? $errors->first('clausulas') : '' }}</span>
    </div>

    <div>
        <label for="observacoes" class="block font-medium text-sm text-gray-700">Observações</label>
        <textarea name="observacoes" class="w-full p-2 border rounded-md form-input mt-1 block border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500"></textarea>
        <span class="text-yellow-600">{{ $errors->has('observacoes') ? $errors->first('observacoes') : '' }}</span>
    </div>

    <div>
        <label for="igreja_id" class="block font-medium text-sm text-gray-700">Igreja</label>
        <select name="igreja_id"  class="form-select w-full p-2 border rounded-md form-input mt-1 block border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
            <option>Selecione uma igreja</option>
            @foreach($igrejas as $igreja)
                <option value="{{ $igreja->id }}">{{ $igreja->nome }}</option>
            @endforeach
        </select>
        <span class="text-yellow-600">{{ $errors->has('igreja_id') ? $errors->first('igreja_id') : '' }}</span>
    </div>

    <div>
        <label for="coordenador_id" class="block font-medium text-sm text-gray-700">Coordenador</label>
        <select name="coordenador_id" class="form-select w-full p-2 border rounded-md form-input mt-1 block border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
            <option>Selecione um coordenador</option>
            @foreach($coordenadores as $coordenador)
                <option value="{{ $coordenador->id }}">{{ $coordenador->nome }}</option>
            @endforeach
        </select>
        <span class="text-yellow-600">{{ $errors->has('coordenador_id') ? $errors->first('coordenador_id') : '' }}</span>
    </div>
</div>