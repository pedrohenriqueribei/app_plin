<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CriancaVincularPaisRequest extends FormRequest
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
            //tem que ter nome válido
             'nome' => 'required|string|min:10|max:250',
        ];
    }

    //mensagens de validação
    public function messages()
    {
        return [
            'required' => 'Informar o nome da criança é necessário para vincular',
            'string'   => 'Informe um nome válido',
            'min'      => 'O nome precisa ter mais que 15 caracteres',
            'max'      => 'O nome precisa ter menos que 250 caracteres',
        ];
    }
}
