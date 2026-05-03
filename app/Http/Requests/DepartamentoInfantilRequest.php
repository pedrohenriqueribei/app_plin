<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class DepartamentoInfantilRequest extends FormRequest
{
    /**
     * Determina se o usuário está autorizado a fazer esta requisição.
     */
    public function authorize(): bool
    {
        return true; // Ajuste se quiser regras de autorização
    }

    /**
     * Regras de validação.
     */
    public function rules(): array
    {
        return [
            'nome'          => 'required|string|max:255',
            'nome_completo' => 'nullable|string|max:255',
            'logo'          => [
                'nullable',
                'image',
                'mimes:jpeg,png,jpg,gif,webp',
                'max:10240',
                'dimensions:min_width=100,min_height=100',
            ],
            'igreja_id'     => 'required|exists:igrejas,id',
        ];
    }

    /**
     * Mensagens personalizadas (opcional).
     */
    public function messages(): array
    {
        return [
            'nome.required'      => 'O nome é obrigatório.',
            'nome.string'        => 'O nome deve ser um texto.',
            'igreja_id.required' => 'É necessário informar a igreja.',
            'igreja_id.exists'   => 'A igreja informada não existe.',
        ];
    }
}