<?php

namespace App\Http\Requests;

use App\Enums\EstadoCivil;
use App\Enums\Sexo;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Enum;

class CoordenadorStoreRequest extends FormRequest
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
            //
            'nome'         => 'required|string|max:255',

            'foto' => [
                'nullable',
                'image',
                'mimes:jpeg,png,jpg,gif,webp',
                'max:10240',
                'dimensions:min_width=100,min_height=100'
            ],

            'cpf' => [
                'nullable',
                'string',
                'size:14',
                Rule::unique('coordenadores', 'cpf')
            ],

            'telefone'     => 'required|string|max:15',

            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('coordenadores', 'email')
            ],

            'funcao'       => 'nullable|string|max:20',
            'dt_nasc'      => 'nullable|date|before:today',
            'estado_civil' => ['nullable', new Enum(EstadoCivil::class)],
            'sexo' => ['nullable', new Enum(Sexo::class)],

            'dt_entrada'   => 'required|date',
            'dt_saida'     => 'nullable|date|after_or_equal:dt_entrada',

            'igreja_id'    => 'required|exists:igrejas,id',

            'password'     => 'required|string|min:8|confirmed',
        ];
    }

    //mensagens de validação
    public function messages(): array
    {
        return (new CoordenadorUpdateRequest())->messages();
    }
}
