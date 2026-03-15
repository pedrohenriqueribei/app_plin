<?php

namespace App\Http\Requests;

use App\Enums\StatusContrato;
use App\Models\Coordenador;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Enum;

class ContratoRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            //regras
            'nome_contrato' => 'nullable|string|max:100',
            'descricao' => 'required|string',
            'tipo_contrato' => 'required|string',
            'data_contrato' => 'required|date',
            'inicio_contrato' => 'required|date|after_or_equal:data_contrato',
            'termino_contrato' => 'nullable|date|after_or_equal:inicio_contrato',
            'status_contrato' => ['required', new Enum(StatusContrato::class)],
            'dt_pagamento' => 'nullable|date',
            'vl_contrato' => 'nullable|numeric|min:0',
            'condicao_pagamento' => 'nullable|in:avista,parcelado',
            'quantidade_parcelas' => 'nullable|integer|min:1',
            'vl_parcela' => 'nullable|numeric|min:0',
            'status_pagamento' => 'required|in:pago,nao_pago',
            'nome_responsavel' => 'nullable|string|max:255',
            'telefone' => 'nullable|string|max:20',
            'informacoes_adicionais' => 'nullable|string',
            'clausulas' => 'nullable|string',
            'observacoes' => 'nullable|string',
            'igreja_id' => 'required|exists:igrejas,id',
            'coordenador_id' => 'nullable|exists:coordenadores,id',
        ];
    }

    //validar se o coordenador selecionado pertence a igreja selecionada
    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            $igrejaId = $this->input('igreja_id');
            $coordenadorId = $this->input('coordenador_id');

            if ($coordenadorId && $igrejaId) {
                $coordenador = Coordenador::find($coordenadorId);

                if (!$coordenador || $coordenador->igreja_id !== (int) $igrejaId) {
                    $validator->errors()->add('coordenador_id', 'O coordenador selecionado não pertence à igreja informada.');
                }
            }
        });
    }

    //mensagens
    public function messages()
    {
        return [
            'descricao.required' => 'A descrição do contrato é obrigatória.',
            'tipo_contrato.required' => 'O tipo de contrato deve ser informado.',
            'data_contrato.required' => 'Informe a data do contrato.',
            'data_contrato.date' => 'A data do contrato deve estar no formato correto.',
            'inicio_contrato.required' => 'Informe a data de início do contrato.',
            'inicio_contrato.after_or_equal' => 'A data de início deve ser igual ou posterior à data do contrato.',
            'termino_contrato.after_or_equal' => 'A data de término deve ser igual ou posterior ao início do contrato.',
            'status_contrato.required' => 'Informe o status do contrato.',
            'status_contrato.in' => 'O status do contrato deve ser: ativo, expirado, finalizado ou cancelado.',
            'vl_contrato.numeric' => 'O valor do contrato deve ser numérico.',
            'condicao_pagamento.in' => 'A condição de pagamento deve ser "avista" ou "parcelado".',
            'quantidade_parcelas.integer' => 'A quantidade de parcelas deve ser um número inteiro.',
            'quantidade_parcelas.min' => 'O contrato deve ter pelo menos uma parcela.',
            'vl_parcela.numeric' => 'O valor da parcela deve ser numérico.',
            'status_pagamento.required' => 'Informe o status de pagamento.',
            'status_pagamento.in' => 'O status de pagamento deve ser "pago" ou "nao_pago".',
            'igreja_id.required' => 'Selecione uma igreja.',
            'igreja_id.exists' => 'A igreja selecionada não é válida.',
            'coordenador_id.exists' => 'O coordenador selecionado não é válido.'

        ];
    }
}
