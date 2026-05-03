<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ClasseAlunoRequest extends FormRequest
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
            'nome' => 'required|string|max:255',
            'descricao' => 'nullable|string|max:255',
            'foto' => [
                'nullable',
                'image',
                'mimes:jpeg,png,jpg,gif,webp',
                'max:10240',
                'dimensions:min_width=100,min_height=100'
            ],
            
            'idade_min' => 'required|integer|min:0',
            'idade_max' => 'required|integer|min:0|gte:idade_min',
            
            'capacidade_min' => 'nullable|integer|min:0',
            'capacidade_max' => 'nullable|integer|min:0|gte:capacidade_min',
            
            'igreja_id' => 'required|exists:igrejas,id',
        ];
    }
    /**
     * 
     */
    public function messages()
    {
        return [
            'nome.required' => 'O campo Nome é obrigatório.',
            'nome.string' => 'O campo Nome deve ser um texto.',
            'nome.max' => 'O campo Nome não pode ter mais que 255 caracteres.',

            'descricao.string' => 'O campo Descrição deve ser um texto.',
            'descricao.max' => 'O campo Descrição não pode ter mais que 255 caracteres.',

            'foto.image'             => 'A foto deve ser uma imagem válida (jpeg, png, jpg, gif).',
            'foto.mimes'             => 'A foto deve ser do tipo: jpeg, png, jpg, webp ou gif.',
            'foto.max'               => 'A foto não pode ter mais de 10MB.',

            'idade_min.required' => 'O campo Idade Mínima é obrigatório.',
            'idade_min.integer' => 'O campo Idade Mínima deve ser um número inteiro.',
            'idade_min.min' => 'O valor da Idade Mínima deve ser no mínimo 0.',

            'idade_max.required' => 'O campo Idade Máxima é obrigatório.',
            'idade_max.integer' => 'O campo Idade Máxima deve ser um número inteiro.',
            'idade_max.min' => 'O valor da Idade Máxima deve ser no mínimo 0.',
            'idade_max.gte' => 'A Idade Máxima deve ser maior ou igual à Idade Mínima.',

            'capacidade_min.integer' => 'O campo Capacidade Mínima deve ser um número inteiro.',
            'capacidade_min.min' => 'O valor da Capacidade Mínima deve ser no mínimo 0.',

            'capacidade_max.integer' => 'O campo Capacidade Máxima deve ser um número inteiro.',
            'capacidade_max.min' => 'O valor da Capacidade Máxima deve ser no mínimo 0.',
            'capacidade_max.gte' => 'A Capacidade Máxima deve ser maior ou igual à Capacidade Mínima.',

            'igreja_id.exists' => 'A Igreja selecionada é inválida.',
            'igreja_id.required' => 'É necessário informar uma igreja',
        ];
    }
}
