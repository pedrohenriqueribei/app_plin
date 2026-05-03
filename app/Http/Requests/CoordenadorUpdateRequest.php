<?php

namespace App\Http\Requests;

use App\Enums\EstadoCivil;
use App\Enums\Sexo;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Enum;

class CoordenadorUpdateRequest extends FormRequest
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
        $coordenador = $this->route('coordenador');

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
                Rule::unique('coordenadores', 'cpf')->ignore($coordenador->id ?? null)
            ],

            'telefone'     => 'required|string|max:15',

            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('coordenadores', 'email')->ignore($coordenador->id ?? null)
            ],

            'funcao'       => 'nullable|string|max:20',
            'dt_nasc'      => 'nullable|date|before:today',
            'estado_civil' => ['nullable', new Enum(EstadoCivil::class)],
            'sexo' => ['nullable', new Enum(Sexo::class)],

            'dt_entrada'   => 'required|date',
            'dt_saida'     => 'nullable|date|after_or_equal:dt_entrada',

            'igreja_id'    => 'required|exists:igrejas,id',

            'password'     => 'nullable|string|min:8|confirmed',
        ];
    }

    //mensagens de validação
    public function messages(): array
    {
        return [
            'nome.required'          => 'O nome é obrigatório.',
            'nome.string'            => 'O nome deve ser um texto válido.',
            'nome.max'               => 'O nome não pode ter mais de 255 caracteres.',

            'foto.image'             => 'A foto deve ser uma imagem válida (jpeg, png, jpg, gif).',
            'foto.mimes'             => 'A foto deve ser do tipo: jpeg, png, jpg ou gif.',
            'foto.max'               => 'A foto não pode ter mais de 10MB.',
            'foto.required'          => 'Inclua uma foto',

            'cpf.required'           => 'O CPF é obrigatório.',
            'cpf.string'             => 'O CPF deve ser um texto.',
            'cpf.size'               => 'O CPF deve ter exatamente 14 caracteres.',
            'cpf.unique'             => 'Este CPF já está cadastrado.',

            'telefone.required'      => 'O telefone é obrigatório',
            'telefone.string'        => 'O telefone deve ser um texto válido.',
            'telefone.max'           => 'O telefone não pode ter mais de 20 caracteres.',

            'email.required'         => 'O email é obrigatório.',
            'email.email'            => 'Informe um email válido.',
            'email.max'              => 'O email não pode ter mais de 255 caracteres.',
            'email.unique'           => 'Este email já está cadastrado.',

            'funcao.max'             => 'O campo função de ter no máximo 20 caracteres',

            'dt_nasc.required'       => 'A data de nascimento é obrigatória.',
            'dt_nasc.date'           => 'Informe uma data de nascimento válida.',
            'dt_nasc.before'         => 'A data de nascimento deve ser anterior a hoje.',

            'estado_civil.required'  => 'O estado civil é obrigatório.',
            'estado_civil.in'        => 'Selecione um estado civil válido.',

            'dt_entrada.required'    => 'A data de entrada é obrigatória.',
            'dt_entrada.date'        => 'Informe uma data de entrada válida.',

            'dt_saida.date'          => 'Informe uma data de saída válida.',
            'dt_saida.after_or_equal'=> 'A data de saída não pode ser anterior à data de entrada.',

            'password.required'      => 'A senha é obrigatório',
            'password.min'           => 'A senha deve ter no mínimo 8 caracteres',
            'password.confirmed'     => 'As senhas devem ser iguais',

            'igreja_id.exists'       => 'A Igreja selecionada é inválida.',
            'igreja_id.required'     => 'É necessário informar uma igreja',
        ];
    }
}
