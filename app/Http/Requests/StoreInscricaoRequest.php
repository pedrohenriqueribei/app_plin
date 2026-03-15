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
        return [
            //regras
            'crianca_id' => [
                'required',
                'exists:criancas,id',
                Rule::unique('inscricoes')->where(function ($query) {
                    return $query->where('evento_id', $this->route('evento')->id)
                                 ->where('crianca_id', $this->crianca_id);
                }),
            ],
            'comprovante' => [
                'nullable',
                'image',
                'mimes:jpeg,png,jpg,gif,webp',
                'max:5120',
                'dimensions:min_width=100,min_height=100'
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'crianca_id.unique' => 'Esta criança já está inscrita neste evento.',
        ];
    }
}
