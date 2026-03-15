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
        return [
            //regras
            'descricao' => 'nullable|string',
            'evento_id' => 'required|exists:eventos,id',
            'crianca_id' => 'required|exists:criancas,id',
            'status_pagamento' => ['required', 'integer', Rule::in(array_column(StatusPagamento::cases(), 'value'))],
            'comprovante' => [
                'nullable',
                'file',
                'mimes:jpeg,png,jpg,gif,pdf,webp',
                'max:5120',
                'dimensions:min_width=100,min_height=100'
            ],
            'data_inicio' => 'required|date',
            'data_limite' => 'required|date|after_or_equal:data_inicio',
            'mae_id' => 'nullable|exists:maes,id',
            'pai_id' => 'nullable|exists:pais,id',
            'igreja_id' => 'required|exists:igrejas,id',
        ];
    }
}
