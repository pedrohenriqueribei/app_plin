<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreInscricaoRequest extends FormRequest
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
            'crianca_id' => [
                'required',
                'exists:criancas,id',
                Rule::unique('inscricoes')->where(function ($query) {
                    return $query
                        ->where('evento_id', $this->route('evento')->id)
                        ->where('crianca_id', $this->crianca_id);
                }),
            ],

            'parcelamento' => [
                'required',
                'integer',

                Rule::when(
                    $evento && (float) $evento->taxa_inscricao === 0.0,
                    'min:0',
                    'min:1'
                ),

                Rule::when($evento, function () use ($evento) {
                    return 'max:' . $evento->parcelamento;
                }),
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'crianca_id.unique' => 'Esta criança já está inscrita neste evento.',
            'crianca_id.required' => 'É necessário informar a criança.',
            'crianca_id.exists' => 'A criança selecionada não foi encontrada.',

            // Parcelamento
            'parcelamento.integer' => 'O parcelamento deve ser um número inteiro.',
            'parcelamento.required' => 'É necessário escolher a quantidade de parcelas.',
            'parcelamento.min' => 'O parcelamento deve ter pelo menos 1 parcela.',
            'parcelamento.max' => 'O parcelamento não pode ser maior que o permitido pelo evento.',
        ];
    }
}