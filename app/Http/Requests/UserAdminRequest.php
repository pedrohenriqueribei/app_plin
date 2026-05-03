<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UserAdminRequest extends FormRequest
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
            'nome' => 'required|string|max:255',
            'cpf' => [
                'nullable',
                'string',
                'size:14',
                Rule::unique('user_admins', 'cpf'), // Garante que o CPF seja único na tabela user_admins
            ],
            'funcao' => 'nullable|string|max:200',
            'email' => 'nullable|string|email|max:255|unique:user_admins,email',
            'estado_civil' => 'nullable|string',
            'telefone' => 'required|string|max:15',
            'dt_nasc' => 'required|date|before:today', // Garante que a data de nascimento seja anterior a hoje
            'dt_ativacao' => 'required|date',
            'dt_desativacao' => 'nullable|date|after:dt_ativacao', // Se preenchida, deve ser posterior à data de ativação
            'foto' => [
                'nullable',
                'image',
                'mimes:jpeg,png,jpg,gif,webp',
                'max:10240',
                'dimensions:min_width=100,min_height=100'
            ],
            'password' => 'required|string|min:8|confirmed', // Mínimo de 8 caracteres e confirmação do campo password_confirmation
            'password_confirmation' => 'required|string|min:8',
        ];
    }

    /**
     * Get the error messages for the defined validation rules.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'nome.required' => 'O campo nome é obrigatório.',
            'nome.string' => 'O campo nome deve ser uma string.',
            'nome.max' => 'O campo nome não pode ter mais de :max caracteres.',

            'cpf.required' => 'O campo CPF é obrigatório.',
            'cpf.string' => 'O campo CPF deve ser uma string.',
            'cpf.size' => 'O campo CPF deve ter :size caracteres.',
            'cpf.unique' => 'Este CPF já está cadastrado.',

            'funcao.string' => 'O campo função deve ser uma string.',
            'funcao.max' => 'O campo função não pode ter mais de :max caracteres.',

            'email.string' => 'O campo email deve ser uma string.',
            'email.email' => 'O campo email deve ser um endereço de email válido.',
            'email.max' => 'O campo email não pode ter mais de :max caracteres.',
            'email.unique' => 'Este email já está cadastrado.',

            'estado_civil.string' => 'O campo estado civil deve ser uma string.',

            'telefone.required' => 'O campo telefone é obrigatório.',
            'telefone.string' => 'O campo telefone deve ser uma string.',
            'telefone.max' => 'O campo telefone não pode ter mais de :max caracteres.',

            'dt_nasc.required' => 'O campo data de nascimento é obrigatório.',
            'dt_nasc.date' => 'O campo data de nascimento deve ser uma data válida.',
            'dt_nasc.before' => 'A data de nascimento deve ser anterior à data atual.',

            'dt_ativacao.required' => 'O campo data de ativação é obrigatório.',
            'dt_ativacao.date' => 'O campo data de ativação deve ser uma data válida.',

            'dt_desativacao.date' => 'O campo data de desativação deve ser uma data válida.',
            'dt_desativacao.after' => 'A data de desativação deve ser posterior à data de ativação.',

            'foto.image' => 'O arquivo enviado deve ser uma imagem.',
            'foto.mimes' => 'Os formatos de imagem permitidos são: :values.',
            'foto.max' => 'O tamanho máximo da imagem é de :max kilobytes.',

            'password.required' => 'O campo senha é obrigatório.',
            'password.string' => 'O campo senha deve ser uma string.',
            'password.min' => 'O campo senha deve ter no mínimo :min caracteres.',
            'password.confirmed' => 'A confirmação da senha não corresponde.',

            'password_confirmation.required' => 'O campo confirmação da senha é obrigatório.',
            'password_confirmation.string' => 'O campo confirmação da senha deve ser uma string.',
            'password_confirmation.min' => 'O campo confirmação da senha deve ter no mínimo :min caracteres.',
        ];
    }
}
