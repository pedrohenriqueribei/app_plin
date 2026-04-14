<?php

namespace App\Http\Requests;

use App\Enums\StatusPagamento;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class InscricaoRequest extends FormRequest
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
        $evento = $this->route('evento'); 

        return [
            //regras
            'descricao' => 'nullable|string',
            'evento_id' => 'required|exists:eventos,id',
            'crianca_id' => 'required|exists:criancas,id',
            'status_pagamento' => ['required', 'integer', Rule::in(array_column(StatusPagamento::cases(), 'value'))],
            'parcelamento' => [
                'nullable',
                'integer',
                'min:1',
                Rule::when($evento, function () use ($evento) {
                    return 'max:' . $evento->parcelamento;
                }),
            ],
            'data_inicio' => 'required|date',
            'data_limite' => 'required|date|after_or_equal:data_inicio',
            'mae_id' => 'nullable|exists:maes,id',
            'pai_id' => 'nullable|exists:pais,id',
            'igreja_id' => 'required|exists:igrejas,id',
        ];
    }

    public function messages()
    {
        return [
            // Parcelamento
            'parcelamento.integer' => 'O parcelamento deve ser um número inteiro.',
            'parcelamento.min'     => 'O parcelamento deve ter pelo menos 1 parcela.',
            'parcelamento.max'     => 'O parcelamento não pode ser maior que o permitido pelo evento.',

            // Evento
            'evento_id.required'   => 'É necessário informar o evento.',
            'evento_id.exists'     => 'O evento selecionado não foi encontrado.',

            // Criança
            'crianca_id.required'  => 'É necessário informar a criança.',
            'crianca_id.exists'    => 'A criança selecionada não foi encontrada.',

            // Status pagamento
            'status_pagamento.required' => 'Informe o status do pagamento.',
            'status_pagamento.integer'  => 'O status do pagamento deve ser um número válido.',
            'status_pagamento.in'       => 'O status do pagamento informado não é válido.',

            // Datas
            'data_inicio.required' => 'Informe a data de início da inscrição.',
            'data_inicio.date'     => 'A data de início deve estar em um formato válido.',
            'data_limite.required' => 'Informe a data limite da inscrição.',
            'data_limite.date'     => 'A data limite deve estar em um formato válido.',
            'data_limite.after_or_equal' => 'A data limite deve ser igual ou posterior à data de início.',

            // Relacionamentos
            'mae_id.exists'        => 'A mãe informada não foi encontrada.',
            'pai_id.exists'        => 'O pai informado não foi encontrado.',
            'igreja_id.required'   => 'Informe a igreja da inscrição.',
            'igreja_id.exists'     => 'A igreja informada não foi encontrada.',

        ];
    }
}
